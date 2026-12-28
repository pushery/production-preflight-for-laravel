<?php

declare(strict_types=1);

namespace Pushery\ProductionPreflight\Checks\Configuration;

use Illuminate\Support\ConfigurationUrlParser;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Override;
use Pushery\ProductionPreflight\Checks\ProductionCheck;
use Pushery\ProductionPreflight\Finding;
use Pushery\ProductionPreflight\Inspection;
use Pushery\ProductionPreflight\Scope;
use Pushery\ProductionPreflight\Verdict;
use ReflectionClass;
use Stringable;

/**
 * A default mailer through which no message leaves the server.
 *
 * Every mail then vanishes without a sound: the registration, the password reset, the invoice. The
 * `log` and `array` transports accept every message and deliver none, and SMTP to a mail catcher,
 * `mailpit` or anything on port 1025, keeps them in a box no customer reads. Those fail.
 *
 * SMTP to the local machine on another port warns. A relay there is a valid setup, Postfix on the
 * same server, and a check that failed every one of them would be switched off; but it is also where
 * a forgotten development setting points, and only the person who set it knows which.
 *
 * A `failover` mailer sends through its first mailer and moves on only when that one fails, which
 * `log` never does, so the first mailer decides. A `roundrobin` mailer spreads the messages over all
 * of its mailers, so any dead end swallows a share of them. Laravel builds every mailer of either
 * list before the first message leaves, so one it has no transport for fails, wherever it stands:
 * one that is not configured, one without a transport or with one Laravel does not know, a list that
 * names no mailer, and a mailer that passes messages on to itself.
 *
 * A mailer is read the way Laravel's mail manager reads it: a `url`, which the shipped configuration
 * fills from `MAIL_URL`, lays its host, port and credentials over the settings beside it, and its
 * scheme becomes the transport. A URL that names no transport, an empty one included, leaves Laravel
 * none to send with, so it fails.
 *
 * A configuration from Laravel 6 or earlier sets `mail.driver`, and Laravel takes it before
 * `mail.default` and every entry of `mail.mailers`: the driver is the transport, and the host and
 * the port stand beside it in `mail`. The check then reads those.
 *
 * This is the one finding the operating mode cannot deliver by itself: laravel-health notifies by
 * mail unless told otherwise. The deploy command is where it is caught, and the
 * `health-notifications` check asks for a second channel for the time after the deploy.
 */
final class MailTransportCheck extends ProductionCheck
{
    /**
     * Host names of mail catchers.
     *
     * @var list<string>
     */
    public const array CATCHERS = ['mailpit', 'mailhog', 'mailcatcher', 'mailtrap', 'smtp.mailtrap.io', 'sandbox.smtp.mailtrap.io'];

    /**
     * Host names of the machine itself.
     *
     * @var list<string>
     */
    public const array LOCAL_HOSTS = ['localhost', '127.0.0.1', '::1', '[::1]'];

    /**
     * The port mail catchers listen on for SMTP.
     */
    public const int CATCHER_PORT = 1025;

    #[Override]
    public function key(): string
    {
        return 'mail-transport';
    }

    #[Override]
    public function scope(): Scope
    {
        return Scope::Configuration;
    }

    #[Override]
    protected function inspectProduction(): Inspection
    {
        $driver = $this->config('mail.driver');
        $default = $driver ?? $this->config('mail.default');

        if (! is_string($default) || $default === '') {
            return Inspection::fail($this->message('mail-transport.fail'), [new Finding($driver === null ? 'MAIL_MAILER' : 'mail.driver', $this->message('mail-transport.unconfigured'))]);
        }

        $fails = $this->deadEnds($default, [], true, Verdict::Fail);
        $warnings = $this->deadEnds($default, [], true, Verdict::Warn);

        if ($fails !== []) {
            return Inspection::fail($this->message('mail-transport.fail'), [...$fails, ...$warnings]);
        }

        return $warnings === []
            ? Inspection::pass($this->message('mail-transport.pass'))
            : Inspection::warn($this->message('mail-transport.warn'), $warnings);
    }

    /**
     * Where a mailer lets mail end without delivery, the findings of one verdict.
     *
     * Under a `mail.driver` every mailer is built from all of `mail`. The default one takes the
     * driver for its transport, and one that another mailer lists takes its own name.
     *
     * @param  list<string>  $path  the `failover` and `roundrobin` mailers that pass messages on to
     *                              this one, from the default mailer on
     * @param  bool  $takes  whether the mailer takes messages while every mailer works. One that a
     *                       `failover` lists behind its first takes none, and only has to be there.
     * @return list<Finding>
     */
    private function deadEnds(string $name, array $path, bool $takes, Verdict $verdict): array
    {
        $driver = $this->config('mail.driver');
        $mailer = $this->config($driver === null ? 'mail.mailers.'.$name : 'mail');
        $subject = match (true) {
            $driver === null => 'mail.mailers.'.$name,
            $path === [] => 'mail.driver',
            default => 'mail.mailers',
        };

        if (! is_array($mailer)) {
            return $this->failure($verdict, $subject, 'unconfigured');
        }

        $mailer = $this->overlaid($mailer);

        if ($mailer === null) {
            return $this->failure($verdict, $subject, 'url');
        }

        // Laravel finds the method that builds a transport by its name, in upper and in lower case, with
        // or without hyphens, underscores and spaces: `LOG` is `log`, and `round-robin` is `roundrobin`.
        $named = $driver !== null && $path !== [] ? $name : ($mailer['transport'] ?? $driver);
        $named = is_string($named) ? $named : '';
        $transport = Str::lower(Str::camel($named));

        if ($transport === '') {
            return $this->failure($verdict, $subject, 'transport');
        }

        if (! $this->isKnown($named)) {
            return $this->failure($verdict, $subject, 'unknown');
        }

        if ($transport !== 'failover' && $transport !== 'roundrobin') {
            return match (true) {
                ! $takes => [],
                $transport === 'log' || $transport === 'array' => $this->failure($verdict, $subject, $transport),
                $transport === 'smtp' => $this->smtp($subject, $mailer, $verdict),
                default => [],
            };
        }

        if (in_array($name, $path, true)) {
            return $this->failure($verdict, $subject, 'loop');
        }

        $listed = $mailer['mailers'] ?? null;
        $listed = is_array($listed) ? array_values($listed) : [];
        $found = $listed === [] ? $this->failure($verdict, $subject, 'empty') : [];

        foreach ($listed as $position => $member) {
            $ends = is_string($member)
                ? $this->deadEnds($member, [...$path, $name], $takes && ($position === 0 || $transport === 'roundrobin'), $verdict)
                : $this->failure($verdict, $driver === null ? $subject.'.mailers' : 'mail.mailers', 'unconfigured');
            $found = [...$found, ...$ends];
        }

        return $found;
    }

    /**
     * Whether Laravel can build a transport by this name: its mail manager has a method for it, or the
     * application registered one with `Mail::extend()`. The name is not judged where no mail manager is
     * bound, or one that builds its transports another way.
     */
    private function isKnown(string $transport): bool
    {
        $manager = $this->app->bound('mail.manager') ? $this->app->make('mail.manager') : null;

        if ($manager === null) {
            return true;
        }

        $class = new ReflectionClass($manager);

        if (! $class->hasMethod('createSymfonyTransport') || $class->hasMethod('create'.ucfirst(Str::camel($transport)).'Transport')) {
            return true;
        }

        $registered = $class->getProperty('customCreators')->getValue($manager);

        return is_array($registered) && array_key_exists($transport, $registered);
    }

    /**
     * A finding that fails the check, for the walk that gathers those, and none for the one that gathers
     * the warnings.
     *
     * @return list<Finding>
     */
    private function failure(Verdict $verdict, string $subject, string $reason): array
    {
        return $verdict === Verdict::Fail ? [new Finding($subject, $this->message('mail-transport.'.$reason))] : [];
    }

    /**
     * A mailer as Laravel's mail manager reads it: the settings its `url` carries lie over the others,
     * and the scheme of the URL is the transport. Null where the mailer has a URL that names no
     * transport: an empty one, one without a scheme, or one that cannot be read. A `driver` beside
     * the URL, as an older configuration has it, stands in for the first two.
     *
     * A URL that is no text is read as Laravel's parser reads it. `false`, `true`, a number and an
     * empty list carry no scheme, so a `driver` beside them stays, and an object with `__toString()`
     * counts by its text. Any other value cannot be read.
     *
     * @param  array<array-key, mixed>  $mailer
     * @return array<array-key, mixed>|null
     */
    private function overlaid(array $mailer): ?array
    {
        $url = $mailer['url'] ?? null;

        if ($url === null) {
            return $mailer;
        }

        $text = $this->urlAsText($url);

        try {
            $parsed = $text === null ? [] : new ConfigurationUrlParser()->parseConfiguration(['driver' => $mailer['driver'] ?? null, 'url' => $text]);
        } catch (InvalidArgumentException) {
            return null;
        }

        $transport = $parsed['driver'] ?? null;

        return is_string($transport) ? [...$mailer, ...$parsed, 'transport' => $transport] : null;
    }

    /**
     * The text Laravel's parser reads in a `url`, or null where it can read none. An empty list is
     * nothing to the parser, as an empty text is.
     *
     * @param  mixed  $url  the value as the configuration holds it, which a host may write as any type
     */
    private function urlAsText(mixed $url): ?string
    {
        return match (true) {
            is_scalar($url), $url instanceof Stringable => (string) $url,
            default => $url === [] ? '' : null,
        };
    }

    /**
     * Where an SMTP mailer sends: a catcher fails, the machine itself warns.
     *
     * @param  array<array-key, mixed>  $mailer
     * @return list<Finding>
     */
    private function smtp(string $subject, array $mailer, Verdict $verdict): array
    {
        $host = $mailer['host'] ?? null;
        $host = is_string($host) ? strtolower(trim($host)) : '';
        $port = $mailer['port'] ?? null;
        $port = is_numeric($port) ? (int) $port : 0;
        $catcher = in_array($host, self::CATCHERS, true) || $port === self::CATCHER_PORT;

        return match (true) {
            $catcher && $verdict === Verdict::Fail => [new Finding($subject, $this->message('mail-transport.catcher'))],
            ! $catcher && $verdict === Verdict::Warn && in_array($host, self::LOCAL_HOSTS, true) => [new Finding($subject, $this->message('mail-transport.local'))],
            default => [],
        };
    }
}
