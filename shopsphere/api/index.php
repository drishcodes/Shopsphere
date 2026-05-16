<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$tmpStorage = '/tmp/shopsphere-storage';
$bundledDatabase = __DIR__.'/../database/database.sqlite';
$runtimeDatabase = "{$tmpStorage}/database.sqlite";

foreach ([
    $tmpStorage,
    "{$tmpStorage}/framework",
    "{$tmpStorage}/framework/cache",
    "{$tmpStorage}/framework/cache/data",
    "{$tmpStorage}/framework/sessions",
    "{$tmpStorage}/framework/testing",
    "{$tmpStorage}/framework/views",
    "{$tmpStorage}/logs",
] as $path) {
    if (! is_dir($path)) {
        mkdir($path, 0777, true);
    }
}

if (! file_exists($runtimeDatabase) && file_exists($bundledDatabase)) {
    copy($bundledDatabase, $runtimeDatabase);
}

$serverlessEnv = [
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'LOG_CHANNEL' => 'stderr',
    'VIEW_COMPILED_PATH' => "{$tmpStorage}/framework/views",
    'APP_PACKAGES_CACHE' => "{$tmpStorage}/framework/cache/packages.php",
    'APP_SERVICES_CACHE' => "{$tmpStorage}/framework/cache/services.php",
    'DB_CONNECTION' => $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? 'sqlite',
    'DB_DATABASE' => $runtimeDatabase,
];

foreach ($serverlessEnv as $key => $value) {
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

$app->handleRequest(Request::capture());
