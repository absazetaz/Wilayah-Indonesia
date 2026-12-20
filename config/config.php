<?php

if (!defined('API_BASE')) {
    $apiBase = getenv('WILAYAH_API_BASE');
    define('API_BASE', rtrim(
        is_string($apiBase) && $apiBase !== '' ? $apiBase : 'https://emsifa.github.io/api-wilayah-indonesia/api',
        '/'
    ));
}

if (!defined('CACHE_DIR')) {
    define('CACHE_DIR', dirname(__DIR__) . '/storage/cache');
}

if (!defined('CACHE_TTL')) {
    define('CACHE_TTL', 86400);
}

if (!defined('HTTP_TIMEOUT')) {
    define('HTTP_TIMEOUT', 10);
}

if (!defined('NAMA_SITUS')) {
    define('NAMA_SITUS', 'Jelajah Wilayah');
}
