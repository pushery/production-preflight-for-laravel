<?php

declare(strict_types=1);

namespace Pushery\ProductionPreflight\Http;

use Illuminate\Contracts\Cache\Factory;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\Facades\Date;
use Pushery\ProductionPreflight\JudgedWhereRequestsAreServed;
use Spatie\Health\Commands\RunHealthChecksCommand;
use Spatie\Health\Enums\Status;
use Spatie\Health\Facades\Health;
use Spatie\Health\ResultStores\ResultStore;
use Spatie\Health\ResultStores\StoredCheckResults\StoredCheckResults;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * The status endpoint a monitor reads: one word while the application is healthy, and a 503 without
 * that word in any other state.
 *
 * The application registers the route itself, outside the `web` group, so that a probe starts no
 * session and sets no cookie:
 *
 *     Route::get('/status', HealthStateController::class)->name('health.state');
 *
 * The answer comes from the results laravel-health stored last:
 *
 *  - 200 with the body `running` while every stored result is ok, and the run is no older than
 *    `production-preflight.status.max_age_seconds`.
 *  - 503 in every other state. The body says what is wrong and never contains the word `running`, so
 *    a monitor matches on the word alone. A check whose name contains it is printed masked.
 *  - 401 with a bearer challenge, where `production-preflight.status.token_hash` is set and the
 *    caller presents no secret with that SHA-256 digest.
 *
 * A failure names the checks that are not ok only to a caller with the token, and otherwise says how
 * many there are: several checks verify a protection, and the name of a failed one tells any visitor
 * which protection is off. The message of a check is never printed, because it can carry a host, a
 * path, a connection string or a driver error.
 */
final readonly class HealthStateController
{
    /** The word a monitor matches on, in the body of the healthy answer and in no other. */
    public const string HEALTHY_WORD = 'running';

    /** What the healthy word becomes in a body that is not the healthy one. */
    private const string MASK = '***';

    /** The lock under which one request runs the checks while the others wait for its results. */
    private const string RUN_LOCK = 'production-preflight:status-run';

    private const int DEFAULT_MAX_AGE_SECONDS = 300;

    private const int DEFAULT_LOCK_WAIT_SECONDS = 10;

    public function __construct(
        private Repository $config,
        private Kernel $artisan,
        private ExceptionHandler $exceptions,
        private Factory $cache,
    ) {}

    public function __invoke(Request $request, ResultStore $store): Response
    {
        if (! $this->authorized($request)) {
            $refusal = $this->plain("unauthorized\n", Response::HTTP_UNAUTHORIZED);

            // RFC 9110 asks every 401 for a challenge. The token is read as a bearer token first,
            // and from the `X-Health-Token` header and `?token=` after it.
            $refusal->headers->set('WWW-Authenticate', 'Bearer');

            return $refusal;
        }

        // A configured token gates every request, so a caller past authorized() holds it.
        $problems = $this->problems($store, namesChecks: $this->expectedTokenHash() !== '');

        if ($problems === []) {
            return $this->plain(self::HEALTHY_WORD."\n", Response::HTTP_OK);
        }

        return $this->plain($this->failureBody($problems), Response::HTTP_SERVICE_UNAVAILABLE);
    }

    /**
     * Everything wrong right now, as lines safe to publish. Empty means healthy.
     *
     * @param  bool  $namesChecks  whether a check that is not ok is named, or only counted
     * @return list<string>
     */
    private function problems(ResultStore $store, bool $namesChecks): array
    {
        try {
            $results = $this->latestResults($store);
        } catch (Throwable $throwable) {
            // Reading the store fails for an ordinary reason right after a deploy, while the table of
            // the results does not exist yet, which is when a deploy monitor asks. The error goes to
            // the exception handler, and the body says only that the results could not be read.
            $this->exceptions->report($throwable);

            return ['health results could not be read'];
        }

        if (! $results instanceof StoredCheckResults) {
            return ['health checks did not produce a result'];
        }

        // No check examined is no pass: the answer says the application was examined and found sound.
        if ($results->storedCheckResults->isEmpty()) {
            return ['no health checks are registered'];
        }

        // The age counts on the clock of the application, which stamped the run when it was stored.
        $age = Date::now()->getTimestamp() - $results->finishedAt->getTimestamp();
        $maxAge = $this->seconds('max_age_seconds', self::DEFAULT_MAX_AGE_SECONDS);

        if ($age > $maxAge) {
            return [sprintf('health results are stale: %ds old, limit %ds', $age, $maxAge)];
        }

        $okStatuses = $this->okStatuses();
        $judgedHere = $this->judgedWhereRequestsAreServed();
        $failing = [];

        foreach ($results->storedCheckResults as $result) {
            $here = $judgedHere[$result->name] ?? null;
            $status = $here === null || (! $here['alone'] && ! in_array($result->status, $okStatuses, true)) ? $result->status : $here['status'];

            if (! in_array($status, $okStatuses, true)) {
                // The name comes from the class of the check and the status from laravel-health. The
                // label is text a check sets freely, so it is not published.
                $failing[] = sprintf('%s: %s', $result->name, $status === '' ? 'unknown' : $status);
            }
        }

        if ($namesChecks || $failing === []) {
            return $failing;
        }

        return [count($failing) === 1 ? '1 check is not ok' : sprintf('%d checks are not ok', count($failing))];
    }

    /**
     * The status of each check judged where requests are served, judged in this process, and whether
     * that verdict stands alone, by the name of the check.
     *
     * @return array<string, array{status: string, alone: bool}>
     */
    private function judgedWhereRequestsAreServed(): array
    {
        $judged = [];

        foreach (Health::registeredChecks() as $check) {
            if (! $check instanceof JudgedWhereRequestsAreServed) {
                continue;
            }

            try {
                $status = (string) $check->run()->status->value;
            } catch (Throwable $throwable) {
                $this->exceptions->report($throwable);

                $status = (string) Status::crashed()->value;
            }

            $judged[$check->getName()] = ['status' => $status, 'alone' => $check->onlyTheServingProcessIsItsSubject()];
        }

        return $judged;
    }

    /**
     * The latest stored run, running the checks once where nothing was ever stored.
     *
     * Nothing stored is a release whose scheduler has not reached its first minute, which is when a
     * deploy monitor asks, so the endpoint runs the checks itself then. With no check registered a run
     * stores nothing, and the next request would run again, so it runs nothing. One request runs while
     * the others wait for its results, because every check touches something real, and several
     * monitors asking at once would multiply the load the endpoint observes. A cache store without
     * locks, such as APC, cannot make the requests take turns, so there each of them runs the checks.
     */
    private function latestResults(ResultStore $store): ?StoredCheckResults
    {
        $results = $store->latestResults();

        if ($results instanceof StoredCheckResults || Health::registeredChecks()->isEmpty()) {
            return $results;
        }

        $runTheChecks = function (): void {
            $this->artisan->call(RunHealthChecksCommand::class);
        };
        $cache = $this->cache->store()->getStore();

        if (! $cache instanceof LockProvider) {
            $runTheChecks();

            return $store->latestResults();
        }

        try {
            $cache->lock(self::RUN_LOCK, 30)->block($this->seconds('lock_wait_seconds', self::DEFAULT_LOCK_WAIT_SECONDS), $runTheChecks);
        } catch (LockTimeoutException) {
            // The wait ran out while another request ran the checks. The answer is what is stored by
            // now, which problems() reports as not ok while it is missing.
        }

        return $store->latestResults();
    }

    /**
     * Which statuses count as ok, read as laravel-health reads them when it builds its results:
     * `health.treat_skipped_as_failure` by its truth, so that this endpoint and the dashboard agree
     * about the same stored result.
     *
     * @return list<string>
     */
    private function okStatuses(): array
    {
        $ok = (string) Status::ok()->value;

        return (bool) $this->config->get('health.treat_skipped_as_failure', true) ? [$ok] : [$ok, (string) Status::skipped()->value];
    }

    /**
     * A number of seconds from `production-preflight.status`, held to at least 1. A published
     * configuration can hand over a string, so any other value keeps the default.
     */
    private function seconds(string $key, int $default): int
    {
        $configured = $this->config->get('production-preflight.status.'.$key);
        $seconds = is_numeric($configured) ? (int) $configured : 0;

        return $seconds > 0 ? $seconds : $default;
    }

    /**
     * @param  list<string>  $problems
     */
    private function failureBody(array $problems): string
    {
        $lines = ['FAILED'];

        foreach ($problems as $problem) {
            $lines[] = '- '.$problem;
        }

        $body = implode("\n", $lines)."\n";
        $masked = $this->mask($body);

        if ($masked !== $body) {
            // So that nobody looks for a check whose real name differs from the one printed here.
            $masked .= "(a name contained the healthy word and was masked)\n";
        }

        return $masked;
    }

    /** The configured digest in lower case, or `''` while the endpoint is open. */
    private function expectedTokenHash(): string
    {
        $configured = $this->config->get('production-preflight.status.token_hash');

        return is_string($configured) ? strtolower(trim($configured)) : '';
    }

    private function authorized(Request $request): bool
    {
        $expected = $this->expectedTokenHash();

        if ($expected === '') {
            return true;
        }

        $provided = $this->providedToken($request);

        // The configuration holds a digest, so a leaked configuration yields nothing a caller can
        // present. hash_equals() takes the same time for every prefix the two have in common.
        return $provided !== '' && hash_equals($expected, hash('sha256', $provided));
    }

    /** The secret a caller presents: a bearer token, then the `X-Health-Token` header, then `?token=`. */
    private function providedToken(Request $request): string
    {
        $authorization = trim((string) $request->headers->get('Authorization'));
        $bearer = strncasecmp($authorization, 'Bearer ', 7) === 0 ? trim(substr($authorization, 7)) : '';

        if ($bearer !== '') {
            return $bearer;
        }

        $header = trim((string) $request->headers->get('X-Health-Token'));

        if ($header !== '') {
            return $header;
        }

        // Read from the whole query, because InputBag::get() throws on a list such as `?token[]=`.
        $query = $request->query->all()['token'] ?? null;

        return is_string($query) ? $query : '';
    }

    private function mask(string $text): string
    {
        return str_ireplace(self::HEALTHY_WORD, self::MASK, $text);
    }

    /**
     * The single exit, so that no answer but the healthy one carries the word, whatever a branch puts
     * in its body.
     */
    private function plain(string $body, int $status): Response
    {
        return new Response($status === Response::HTTP_OK ? $body : $this->mask($body), $status, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }
}
