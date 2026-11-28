<?php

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

// Copy SQLite database to /tmp if it doesn't exist yet
if (! file_exists('/tmp/database.sqlite')) {
    $seedDb = __DIR__.'/../database/database.sqlite';
    if (file_exists($seedDb)) {
        @copy($seedDb, '/tmp/database.sqlite');
    } else {
        @touch('/tmp/database.sqlite');
    }
}

require __DIR__.'/../public/index.php';
