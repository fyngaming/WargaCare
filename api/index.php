<?php

// Ensure HTTPS is recognized behind Vercel reverse proxy
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['SERVER_PORT'] = 443;
}

// Ensure writable directories in Vercel's ephemeral /tmp
$dirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/cache',
];

foreach ($dirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Ensure SQLite database exists and has seed data
$tmpDb = '/tmp/database.sqlite';
$seedDb = __DIR__.'/../database/database.sqlite';

if (! file_exists($tmpDb) || filesize($tmpDb) < 10000) {
    if (file_exists($seedDb) && filesize($seedDb) >= 10000) {
        @copy($seedDb, $tmpDb);
    }
}

require __DIR__.'/../public/index.php';
