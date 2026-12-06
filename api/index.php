<?php

define('LARAVEL_START', microtime(true));

// Serve static assets safely if routed through the PHP serverless entrypoint
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (preg_match('#^/(css|js|assets|data)/(.+)$#', $requestPath)) {
    $rootDir = realpath(dirname(__DIR__));
    $candidate = $rootDir ? realpath($rootDir . $requestPath) : false;
    if ($rootDir && $candidate && str_starts_with($candidate, $rootDir . DIRECTORY_SEPARATOR) && is_file($candidate)) {
        $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
        $mimes = [
            'css'   => 'text/css; charset=utf-8',
            'js'    => 'application/javascript; charset=utf-8',
            'json'  => 'application/json; charset=utf-8',
            'svg'   => 'image/svg+xml',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'gif'   => 'image/gif',
            'webp'  => 'image/webp',
            'ico'   => 'image/x-icon',
            'woff2' => 'font/woff2',
            'woff'  => 'font/woff',
            'wav'   => 'audio/wav',
            'mp3'   => 'audio/mpeg',
        ];
        if (!headers_sent()) {
            if (isset($mimes[$ext])) {
                header('Content-Type: ' . $mimes[$ext]);
            }
            header('Cache-Control: public, max-age=86400');
        }
        readfile($candidate);
        exit();
    }
}

/** @var \App\Core\Application $app */
$app = require_once dirname(__DIR__) . '/bootstrap/app.php';
$app->handleRequest();
