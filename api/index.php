<?php

$root = realpath(__DIR__.'/..');
chdir($root);

$storage = '/tmp/storage';
$cache = '/tmp/bootstrap-cache';

foreach ([
    "$storage/framework/cache/data",
    "$storage/framework/sessions",
    "$storage/framework/views",
    "$storage/logs",
    "$storage/app/public",
    $cache,
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

foreach ([
    'LARAVEL_STORAGE_PATH' => $storage,
    'APP_SERVICES_CACHE' => "$cache/services.php",
    'APP_PACKAGES_CACHE' => "$cache/packages.php",
    'APP_CONFIG_CACHE' => "$cache/config.php",
    'APP_ROUTES_CACHE' => "$cache/routes.php",
    'APP_EVENTS_CACHE' => "$cache/events.php",
] as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $_SERVER[$key] = $value;
}

require $root.'/public/index.php';
