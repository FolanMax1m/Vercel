<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);

putenv('SESSION_DRIVER=cookie');
$_ENV['SESSION_DRIVER'] = 'cookie';

putenv('CACHE_STORE=array');
$_ENV['CACHE_STORE'] = 'array';

putenv('LOG_CHANNEL=stderr');
$_ENV['LOG_CHANNEL'] = 'stderr';


$tmpPath = '/tmp/laravel';
$directories = [
    "$tmpPath/storage/app",
    "$tmpPath/storage/framework/cache/data",
    "$tmpPath/storage/framework/sessions",
    "$tmpPath/storage/framework/views",
    "$tmpPath/storage/logs",
    "$tmpPath/bootstrap/cache",
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$_ENV['APP_STORAGE'] = "$tmpPath/storage";
$_SERVER['VIEW_COMPILED_PATH'] = "$tmpPath/storage/framework/views";

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->useStoragePath("$tmpPath/storage");
$app->useBootstrapPath("$tmpPath/bootstrap");

$app->handleRequest(Illuminate\Http\Request::capture());