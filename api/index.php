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
] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Tulis sertifikat CA Aiven dari env DB_SSL_CA_PEM ke /tmp jika tersedia
$caPem = $_ENV['DB_SSL_CA_PEM'] ?? getenv('DB_SSL_CA_PEM');
if (!empty($caPem)) {
    $caPath = '/tmp/aiven-ca.pem';
    file_put_contents($caPath, str_replace('\n', "\n", $caPem));
    putenv("MYSQL_ATTR_SSL_CA={$caPath}");
    $_ENV['MYSQL_ATTR_SSL_CA'] = $caPath;
    $_SERVER['MYSQL_ATTR_SSL_CA'] = $caPath;
}

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($storagePath);

$app->handleRequest(Request::capture());
