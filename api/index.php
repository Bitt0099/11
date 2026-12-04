<?php

if (isset($_ENV['VERCEL']) || getenv('VERCEL')) {
    foreach ([
        '/tmp/storage/app/public/complaints',
        '/tmp/storage/app/public/handlings',
        '/tmp/storage/app/private',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/views',
        '/tmp/storage/logs',
    ] as $dir) {
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}

require __DIR__.'/../public/index.php';
