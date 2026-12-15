<?php

declare(strict_types=1);

// Arahkan folder penyimpanan sementara ke /tmp agar writable di lingkungan serverless Vercel
foreach ([
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'VIEW_COMPILED_PATH' => '/tmp/views',
] as $key => $path) {
    if (! getenv($key)) {
        putenv("{$key}={$path}");
        $_ENV[$key] = $path;
        $_SERVER[$key] = $path;
    }
}

if (! is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0777, true);
}

require __DIR__ . '/../public/index.php';
