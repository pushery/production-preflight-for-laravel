<?php

declare(strict_types=1);

return [

    'verdict' => [
        'pass' => 'Pass',
        'warn' => 'Warning',
        'fail' => 'Fail',
        'undetermined' => 'Not checked',
    ],

    'acknowledged' => 'Acknowledged: :reason Found: :summary',
    'unreadable' => 'Not checked: :path cannot be read.',
    'empty' => '(empty)',
    'line' => ':key (line :line)',

    'stage' => [
        'undetermined' => 'Not checked: the stage the application declares is none this package knows. Name it under production-preflight.stages.',
        'development' => 'Nothing to check: the production rules apply in production and on staging, and the application declares a development stage.',
    ],

    'command' => [
        'crashed' => 'Not checked: the check stopped with :exception.',
        'evidence' => 'value: :evidence',
        'file' => 'File: :path',
        'unreadable' => 'Cannot read: :path',
        'unreadable_note' => 'That is not the same as clean: nothing was checked.',
        'unrecorded' => 'The deploy could not be recorded in :path, so the queue-restart check has nothing to compare with.',
        'values_in_deploy' => 'Values are not printed in a deploy: its output is kept. Run the command without --deploy to see them.',
        'exit' => [
            '0' => 'No check failed.',
            '1' => 'At least one check failed.',
            '2' => 'No check failed, and at least one could not look. That is not a pass.',
        ],
    ],

    'duplicate-env-keys' => [
        'label' => 'Keys set twice',
        'pass' => 'No key is set twice.',
        'fail' => 'Keys set more than once: :count, with DIFFERENT values for at least one. The value set LAST applies, so a setting stands in the file and does not apply. Remove the extra lines instead of adding another.',
        'warn' => 'Keys set more than once: :count, each with equal values. The value set LAST applies. Remove the extra lines instead of adding another.',
        'finding' => 'set on lines :lines, :values',
        'different' => 'DIFFERENT values',
        'equal' => 'equal values',
        'evidence' => ':lines, in effect: :value',
        'line' => 'line :line = :value',
    ],

    'env-example-keys' => [
        'label' => 'Keys of the example file',
        'pass' => 'The .env and its example file name the same keys.',
        'pass_optional' => 'The .env names every key of its example file, apart from :optional, which the application declares optional.',
        'fail' => 'Keys of the example file missing from .env: :missing. Each reads null, and its feature does nothing without a word. Keys of .env missing from the example file: :undocumented.',
        'warn' => 'Keys of .env missing from the example file: :undocumented. The next installation is set up from the example and will miss them.',
        'missing' => 'named in the example file, missing from .env',
        'undocumented' => 'set in .env, missing from the example file',
    ],

    'placeholder-values' => [
        'label' => 'Placeholder values',
        'pass' => 'No value of .env is a placeholder.',
        'fail' => 'Values that were never replaced: :count.',
        'placeholder' => 'the value is a placeholder',
        'from_example' => 'the value is the one the committed example file carries, so everyone who reads the repository knows it',
        'required' => 'required, and missing or empty',
    ],

    'unquoted-hash' => [
        'label' => 'Unquoted #',
        'pass' => 'No unquoted value holds a # that cuts it off.',
        'fail' => 'Values cut off at an unquoted #: :count. The application reads only the part before it.',
        'warn' => 'Values that read like text cut off at an unquoted #: :count.',
        'cut' => 'an unquoted # inside the value starts a comment, so the application reads only the part before it. Quote the value.',
        'ambiguous' => 'the # after the space starts a comment, so the application reads only the part before it. Quote the value, or write a space after the # if it is a comment.',
        'evidence' => 'the application reads :value, the file says :raw',
    ],

    'env-bytes' => [
        'label' => 'Bytes that do not show',
        'pass' => 'No byte order mark, no carriage return, no whitespace after a value.',
        'warn' => 'Laravel reads these bytes correctly. A shell or a tool that reads the file as text does not, and it then sees values other than the ones that stand there.',
        'mark' => 'byte order mark',
        'mark_statement' => 'the file starts with one, and a shell that sources the file reads it as part of the first name',
        'endings' => 'line endings',
        'endings_statement' => '{1} one line ends in a carriage return, which a shell keeps at the end of its value|[2,*] :count lines end in a carriage return, which a shell keeps at the end of each value',
        'whitespace' => 'the value ends in whitespace, which a tool that takes the line literally, such as Docker\'s --env-file, keeps',
    ],

    'development-stage-server' => [
        'label' => 'Development stage on a server',
        'pass' => 'app.url names a host a machine for development is served under.',
        'not_development' => 'Nothing to check: only a development stage is read against its host, and the application declares the :stage stage.',
        'no_host' => 'app.url names no host, so whether a server declares a development stage cannot be judged.',
        'fail' => 'APP_ENV names a development stage and app.url a host no machine for development is served under: a server that declares a development stage, on which every production check passes.',
        'finding' => 'names no host a machine for development is served under, so APP_ENV probably still holds the value of .env.example',
    ],

    'app-debug' => [
        'label' => 'Debug mode',
        'pass' => 'Debug mode is off.',
        'fail' => 'Debug mode is on in production.',
        'finding' => 'an error page shows the stack trace and the environment, the content of .env included, to whoever triggers the error',
    ],

    'app-key' => [
        'label' => 'Application key',
        'pass' => 'The application key is set, and neither it nor a previous key is a placeholder or a key of the example file.',
        'fail' => 'The application key is missing, or a key the application accepts is known to others, so sessions, cookies, encrypted payloads and signed URLs can be forged.',
        'missing' => 'no key is set',
        'placeholder' => 'the key is a placeholder an old Laravel release shipped in its example file',
        'committed' => 'the key is the one the committed example file carries',
        'previous_placeholder' => 'previous key :position is a placeholder an old Laravel release shipped in its example file, and the application still accepts cookies, encrypted payloads and signed URLs made with it',
        'previous_committed' => 'previous key :position is a key the committed example file carries, and the application still accepts cookies, encrypted payloads and signed URLs made with it',
    ],

    'mail-transport' => [
        'label' => 'Mail delivery',
        'pass' => 'The default mailer sends mail off the server.',
        'fail' => 'The default mailer delivers no mail: registrations, password resets and invoices vanish without a sound.',
        'warn' => 'The default mailer sends to this machine. A relay there has to pass the mail on.',
        'unconfigured' => 'the mailer is not configured, so sending raises an error',
        'url' => 'the mailer URL names no transport Laravel can read, so sending raises an error',
        'transport' => 'the mailer names no transport, so sending raises an error',
        'unknown' => 'Laravel knows no transport by the name the mailer or the scheme of its URL gives, so sending raises an error',
        'empty' => 'the mailer lists no mailer to pass messages on to, so sending raises an error',
        'loop' => 'the mailer passes messages on to itself, directly or through another mailer, so Laravel cannot build it and sending fails',
        'log' => 'the log transport writes every message into the log and sends none',
        'array' => 'the array transport keeps every message in memory and sends none',
        'catcher' => 'the SMTP host is a mail catcher, where messages stop and no inbox receives them',
        'local' => 'the SMTP host is the machine itself: a valid relay, or a development setting nobody changed',
    ],

    'health-notifications' => [
        'label' => 'A second road for alerts',
        'pass' => 'A failing check reaches you through a channel besides mail.',
        'pulled' => 'Oh Dear pulls the results, independent of the application\'s mail.',
        'pulled_own' => 'A monitor pulls the results from the endpoint production-preflight.health_endpoint names, independent of the application\'s mail.',
        'warn' => 'A failing check in operation would not reach you if mail broke.',
        'off' => 'notifications are switched off, and nothing pulls the results',
        'mail_only' => 'a failing check is delivered by mail alone, and when mail breaks, the message about it is the one that does not arrive. Add a Slack webhook or the Oh Dear endpoint, or name an endpoint of the application\'s own that a monitor pulls in production-preflight.health_endpoint.',
        'none' => 'no channel delivers a failing check',
        'unserved' => 'Oh Dear is switched on, and laravel-health serves it no endpoint to pull the results from.',
        'unserved_secret' => 'laravel-health serves the Oh Dear endpoint only with a secret, and none is set, so Oh Dear finds nothing to pull. Set OH_DEAR_HEALTH_CHECK_SECRET to the secret Oh Dear shows in its Application Health settings.',
        'unserved_url' => 'laravel-health serves the Oh Dear endpoint only under a url, and none is set, so Oh Dear finds nothing to pull. Set it to the path Oh Dear requests, by default /oh-dear-health-check-results.',
    ],

    'test-mode-keys' => [
        'label' => 'Credentials in test mode',
        'pass' => 'No credential of the configuration is in test mode.',
        'staging' => 'Nothing to check: a staging server takes its payments with test keys, and a live key there would move real money.',
        'fail' => 'Settings in test mode: :count. No real payment moves.',
        'stripe' => 'a Stripe key in test mode',
        'mollie' => 'a Mollie key in test mode',
        'sandbox' => 'sandbox mode is on',
    ],

    'queue-connection' => [
        'label' => 'Queue connection',
        'pass' => 'The default queue connection hands jobs to workers.',
        'fail' => 'The default queue connection runs no job.',
        'warn' => 'The default queue connection runs every job inside the request.',
        'unconfigured' => 'the default connection is not configured, so dispatching a job raises an error',
        'null' => 'the null driver discards every job it is given',
        'sync' => 'jobs run inside the request that dispatches them, so every response waits for them. A choice for a small installation: acknowledge it if it is yours.',
        'unattended' => 'The default queue connection runs every job without a worker.',
        'deferred' => 'the deferred driver runs each job in the PHP process that dispatched it, after the response is sent: a failed job is not tried again, and a job that has not finished is lost when that process ends. A choice for a small installation: acknowledge it if it is yours.',
        'background' => 'the background driver runs each job in a PHP process started for it: a failed job is not tried again, and a job that has not finished is lost when that process ends. A choice for a small installation: acknowledge it if it is yours.',
    ],

    'session-driver' => [
        'label' => 'Session driver',
        'pass' => 'Sessions outlive the request.',
        'fail' => 'Sessions do not outlive the request.',
        'unconfigured' => 'the session driver is not configured, so the first request that starts a session raises an error',
        'array' => 'the array driver forgets every session after the request, so every user is signed out after each page',
    ],

    'cache-store' => [
        'label' => 'Cache store',
        'pass' => 'The default cache store keeps what it is given.',
        'fail' => 'The default cache store keeps nothing past the request.',
        'unconfigured' => 'the default store is not configured, so the first cache access raises an error',
        'transient' => 'the rate limiters, the atomic locks and the restart signal of the queue workers live in the cache and are gone after each request',
        'fail_session' => 'The default cache store keeps the cache in the session of each visitor.',
        'session' => 'a throttle counts per visitor and starts over for a client without a cookie, Cache::lock() and a unique job end in an error because the session store holds no lock, and a command, queue:restart among them, writes into a session nobody saves, so no worker hears the restart signal',
        'warn' => 'The default cache store falls back to one that keeps nothing past the request or keeps it per visitor.',
        'falls_back' => 'once the stores before it fail, the failover store serves from one that keeps nothing past the request or keeps the cache in the session of each visitor, and the rate limiters, the atomic locks and the restart signal of the queue workers are lost while it does',
    ],

    'secure-cookie' => [
        'label' => 'Secure session cookie',
        'pass' => 'The session cookie carries the Secure flag.',
        'fail' => 'The session cookie lacks the Secure flag on a site that runs over HTTPS.',
        'finding' => 'a browser also sends the cookie over plain HTTP, where anyone on the network can read it. Set SESSION_SECURE_COOKIE=true.',
        'http' => 'app.url names http, where a Secure cookie would not be sent at all.',
        'no_scheme' => 'Not checked: app.url names no scheme, so whether the site runs over HTTPS is unknown.',
    ],

    'debug-tools' => [
        'label' => 'Debugging tools',
        'pass' => 'No debugging tool is loaded.',
        'fail' => 'A debugging tool is open in production.',
        'warn' => 'A debugging tool is loaded and dormant.',
        'telescope' => 'Telescope records requests, queries and mail, and its dashboard stands one gate away from the public',
        'debugbar' => 'the debug bar shows every visitor the queries, the session and the request of each page',
        'ignition' => 'dormant while debug mode is off, and an open view into the application the moment it is on',
    ],

    'log-level' => [
        'label' => 'Log level',
        'pass' => 'The default log channel does not log at debug level.',
        'warn' => 'The default log channel logs at debug level.',
        'unconfigured' => 'Not checked: the default log channel is not configured.',
        'debug' => 'every detail lands on the disk, and it fills at a pace one can calculate',
    ],

    'config-cache-fresh' => [
        'label' => 'Cached configuration',
        'pass' => 'The cached configuration is newer than .env.',
        'within_grace' => '.env changed after the configuration was cached, less than :minutes minutes ago. A deploy is given that long to cache it again.',
        'fail' => 'The application runs on a configuration from before the last change to .env.',
        'finding' => '.env changed after the configuration was cached, so its new values do not apply. Run php artisan config:cache.',
        'not_cached' => 'The configuration is not cached, so every request reads .env and a change applies at once.',
        'no_env' => 'The cached configuration is the whole configuration, and no .env stands beside it.',
    ],

    'queue-restart' => [
        'label' => 'Queue workers after the deploy',
        'pass' => 'The queue workers were told to restart after the last deploy.',
        'fail' => 'The queue workers run the code from before the last deploy.',
        'fail_missing' => 'The queue workers may run the code from before the last deploy: no restart signal is in the cache store.',
        'missing' => 'either queue:restart did not run after the deploy, or the cache lost the signal since, cleared by cache:clear or optimize:clear, restarted without persistence or evicted, and the workers restarted when it disappeared. Run php artisan reload, or php artisan queue:restart, at the end of the deploy script, after php artisan preflight --deploy and after any cache:clear or optimize:clear.',
        'stale' => 'the last restart signal is older than the last deploy. Run php artisan reload, or php artisan queue:restart, at the end of the deploy script, after php artisan preflight --deploy.',
        'no_worker' => 'The default queue connection runs no worker to restart.',
        'no_deploy' => 'Not checked: no deploy is on record. Add php artisan preflight --deploy to the deploy script, ahead of php artisan reload or php artisan queue:restart.',
        'within_grace' => 'The last deploy was recorded less than :minutes minutes ago, and a deploy is given that long to restart the queue workers at its end.',
    ],

    'pending-migrations' => [
        'label' => 'Pending migrations',
        'pass' => 'Every migration has run.',
        'pass_skipped' => 'Every migration has run, apart from :migrations, which the application skips.',
        'fail' => 'Migrations that have not run: :count. The code is new, the schema is not.',
        'pending' => 'has not run',
        'no_migrator' => 'Not checked: the application has no migrator.',
    ],

    'writable-directories' => [
        'label' => 'Writable directories',
        'pass' => 'Every directory Laravel writes to is writable.',
        'fail' => 'Paths Laravel cannot write to on :server, asked as :user: :count. The first user action that writes falls over.',
        'fail_unknown_user' => 'Paths Laravel cannot write to on :server: :count. The user this check runs as could not be named. The first user action that writes falls over.',
        'missing' => 'the directory is missing',
        'not_creatable' => 'the directory is missing, and the directory above it is not writable for the user that runs this check, so Laravel cannot create it',
        'read_only' => 'the directory is not writable for the user that runs this check',
        'log_read_only' => 'the newest log file is not writable for the user that runs this check, so a line it logs is lost',
        'log_directory_read_only' => 'the directory of the newest log file is not writable for the user that runs this check, so the file of the next day cannot be created',
    ],

    'storage-link' => [
        'label' => 'Storage link',
        'pass' => 'Every configured storage link points where it should.',
        'fail' => 'Files on the public disk answer 404.',
        'warn' => 'The next file stored on the public disk will answer 404.',
        'elsewhere' => 'the link points somewhere else',
        'directory' => 'a real directory stands where the link belongs, and a file stored later never shows up in it',
        'missing_with_files' => 'the link is missing, and its target already holds files. Run php artisan storage:link.',
        'missing' => 'the link is missing. Run php artisan storage:link.',
    ],

    'env-exposure' => [
        'label' => 'Secrets in the file system',
        'pass' => 'Neither .env nor the cached configuration nor auth.json is open to every user of the server, and the web root holds neither .env nor .git.',
        'fail' => 'Files that hand out secrets: :count.',
        'world_readable' => 'every user of the server can read it. Run chmod o-rwx on it. Where PHP-FPM reads it and is neither its owner nor in its group, change the group first, and run chmod only once that worked.',
        'world_writable' => 'every user of the server can write it. Run chmod o-rwx on it. Where PHP-FPM reads it and is neither its owner nor in its group, change the group first, and run chmod only once that worked.',
        'web_root' => 'it lies in the web root, where the web server may serve it',
    ],

    'env-over-http' => [
        'label' => 'Secrets over HTTP',
        'pass' => 'The site serves neither .env nor .git/config.',
        'fail' => 'The site serves a secret file to anyone who asks.',
        'served' => 'the site answers 200 with the content of the file',
        'off' => 'Not checked: whether the site serves .env takes a request to the site, and the probe is off. Switch it on with PRODUCTION_PREFLIGHT_HTTP_PROBE=true.',
        'no_url' => 'Not checked: app.url is no http or https address to request.',
        'unanswered' => 'Not checked: the site did not answer.',
        'redirected' => 'Not checked: the site redirects the request to another address, and the probe follows no redirect. Set app.url to the address it redirects to.',
        'moved' => 'redirected to :target',
    ],

    'dev-dependencies' => [
        'label' => 'Development dependencies',
        'pass' => 'No development package is installed.',
        'fail' => 'Development packages installed: :count.',
        'finding' => 'test runners, debuggers and code generators are installed. Install with composer install --no-dev.',
        'unreadable' => 'Not checked: :path cannot be read.',
    ],

    'optimized-autoloader' => [
        'label' => 'Optimized autoloader',
        'pass' => 'The autoloader is optimized.',
        'warn' => 'The autoloader looks every class up on the disk.',
        'finding' => 'install with composer install --optimize-autoloader',
        'unreadable' => 'Not checked: composer.json or the class map of the autoloader cannot be read.',
    ],

    'php-version-parity' => [
        'label' => 'PHP version of the web server',
        'pass' => 'The command line and the web server run PHP :cli.',
        'fail' => 'The command line runs PHP :cli and the web server PHP :web.',
        'finding' => 'migrations and scheduled commands run under PHP :cli, the application under PHP :web',
        'unnamed' => 'Not checked: the web server\'s PHP is a binary this check runs, and none is named. Set PRODUCTION_PREFLIGHT_PHP_FPM, for example to /usr/sbin/php-fpm8.4.',
        'no_processes' => 'Not checked: this host does not allow starting a process.',
        'unanswered' => 'Not checked: the named binary did not report a PHP version.',
        'web_request' => 'Not checked: a web request runs the web server\'s PHP, which the check would compare with itself. The check answers on the command line, such as laravel-health\'s scheduled run.',
    ],

    'opcache' => [
        'label' => 'OPcache',
        'pass' => 'OPcache is on and does not check files for changes.',
        'fail' => 'OPcache does not run in the web server.',
        'warn' => 'OPcache checks every file for changes.',
        'not_loaded' => 'the OPcache extension is not loaded',
        'off' => 'OPcache is switched off',
        'timestamps' => 'every request checks the files for changes. Switch it off and reload PHP on each deploy.',
        'command_line' => 'Not checked: the command line has OPcache settings of its own. The check answers in a web request, such as laravel-health\'s endpoint with fresh results.',
    ],

    'exception-arguments' => [
        'label' => 'Arguments in exception traces',
        'pass' => 'The command line\'s traces of exceptions keep no arguments. PHP-FPM reads a php.ini of its own and is judged when the check runs in a web request.',
        'pass_web' => 'The web server\'s traces of exceptions keep no arguments. The command line reads a php.ini of its own and is judged when the check runs on the command line.',
        'fail' => 'The command line\'s traces of exceptions keep the arguments of every call.',
        'fail_web' => 'The web server\'s traces of exceptions keep the arguments of every call.',
        'finding' => 'Laravel logs the trace of every reported exception, and a short secret stands there whole. Set zend.exception_ignore_args = On in the php.ini of the command line and of PHP-FPM, and reload PHP.',
    ],

];
