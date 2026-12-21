<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

// Siapkan direktori writable di /tmp karena filesystem Vercel bersifat read-only
$storagePath = '/tmp/storage';
foreach ([
    $storagePath.'/app/public',
    $storagePath.'/framework/cache/data',
    $storagePath.'/framework/sessions',
    $storagePath.'/framework/views',
    $storagePath.'/logs',
    '/tmp/bootstrap/cache',
] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Arahkan semua cache Laravel ke /tmp
$cacheEnvs = [
    'VIEW_COMPILED_PATH'  => $storagePath.'/framework/views',
    'APP_SERVICES_CACHE'  => '/tmp/bootstrap/cache/services.php',
    'APP_PACKAGES_CACHE'  => '/tmp/bootstrap/cache/packages.php',
    'APP_CONFIG_CACHE'    => '/tmp/bootstrap/cache/config.php',
    'APP_ROUTES_CACHE'    => '/tmp/bootstrap/cache/routes-v7.php',
    'APP_EVENTS_CACHE'    => '/tmp/bootstrap/cache/events.php',
];
foreach ($cacheEnvs as $key => $val) {
    putenv("{$key}={$val}");
    $_ENV[$key] = $val;
    $_SERVER[$key] = $val;
}

// Tulis sertifikat CA Aiven dari env DB_SSL_CA_PEM ke /tmp jika tersedia
$caPem = $_ENV['DB_SSL_CA_PEM'] ?? getenv('DB_SSL_CA_PEM');
if (!empty($caPem)) {
    $caPath = '/tmp/aiven-ca.pem';
    file_put_contents($caPath, str_replace('\n', "\n", trim($caPem, "\"'")));
    putenv("MYSQL_ATTR_SSL_CA={$caPath}");
    $_ENV['MYSQL_ATTR_SSL_CA'] = $caPath;
    $_SERVER['MYSQL_ATTR_SSL_CA'] = $caPath;
}

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($storagePath);

$app->handleRequest(Request::capture());
