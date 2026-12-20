<?php

declare(strict_types=1);

namespace Pushery\ProductionPreflight;

/**
 * A laravel-health check that the status endpoint judges again on every request, in the process that
 * serves it.
 *
 * The stored results come from the process that ran `health:check`, usually the scheduler, and what a
 * check reads can differ between that process and the one that serves the requests: each has an
 * environment of its own, and under PHP-FPM a `php.ini` of its own as well. The endpoint,
 * {@see Http\HealthStateController}, runs a check that implements this again on every request and
 * counts the verdict of the serving process beside the stored one.
 */
interface JudgedWhereRequestsAreServed
{
    /**
     * Whether the process that serves the requests is the whole subject of the check.
     *
     * Then its verdict replaces the stored one, as for a setting that only requests read. Otherwise
     * every PHP process is the subject, the scheduler's as much as the serving one, so a failure the
     * stored run holds stays a failure, and one the serving process finds is added.
     */
    public function onlyTheServingProcessIsItsSubject(): bool;
}
