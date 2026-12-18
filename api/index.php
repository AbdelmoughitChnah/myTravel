<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Serverless deployments can only write disposable files under /tmp.
$runtimePath = sys_get_temp_dir().'/mytravel';
foreach (['framework/cache/data', 'framework/sessions', 'framework/views', 'bootstrap/cache', 'logs'] as $directory) {
    $path = $runtimePath.'/'.$directory;
    if (! is_dir($path) && ! mkdir($path, 0755, true) && ! is_dir($path)) {
        throw new RuntimeException('Unable to create the application runtime directory.');
    }
}
foreach ([
    'LARAVEL_STORAGE_PATH' => $runtimePath,
    'VIEW_COMPILED_PATH' => $runtimePath.'/framework/views',
    'APP_CONFIG_CACHE' => $runtimePath.'/bootstrap/cache/config.php',
    'APP_EVENTS_CACHE' => $runtimePath.'/bootstrap/cache/events.php',
    'APP_PACKAGES_CACHE' => $runtimePath.'/bootstrap/cache/packages.php',
    'APP_ROUTES_CACHE' => $runtimePath.'/bootstrap/cache/routes.php',
    'APP_SERVICES_CACHE' => $runtimePath.'/bootstrap/cache/services.php',
] as $name => $value) {
    putenv($name.'='.$value);
    $_ENV[$name] = $value;
    $_SERVER[$name] = $value;
}

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
if (PHP_OS_FAMILY === 'Windows') {
    $app->addAbsoluteCachePathPrefix(substr($runtimePath, 0, 3));
}
$app->handleRequest(Request::capture());
