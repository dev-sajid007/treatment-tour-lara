<?php

/**
 * Runs "php artisan migrate" on a database that has no tables yet:
 *
 *     php database/migrations/support/migrate-empty-database.php
 *
 * Plain "php artisan migrate" cannot do this, because ViewComposerServiceProvider
 * queries categories, countries, settings, etc. as soon as the application boots,
 * before any migration can create them. This script leaves that one provider out,
 * for this process only. Once the tables exist, use artisan as usual.
 *
 * Extra options (for example --force) are passed on to "migrate".
 */

use App\Providers\ViewComposerServiceProvider;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Symfony\Component\Console\Input\ArgvInput;
use Symfony\Component\Console\Output\ConsoleOutput;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__, 3);
chdir($root);

require $root.'/vendor/autoload.php';

$app = require $root.'/bootstrap/app.php';

$app->afterBootstrapping(LoadConfiguration::class, function ($app) {
    $app['config']->set('app.providers', array_values(array_diff(
        $app['config']->get('app.providers'),
        [ViewComposerServiceProvider::class]
    )));
});

$kernel = $app->make(Kernel::class);
$input = new ArgvInput(['artisan', 'migrate', ...array_slice($argv, 1)]);
$status = $kernel->handle($input, new ConsoleOutput);
$kernel->terminate($input, $status);

exit($status);
