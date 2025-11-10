<?php

use Config\Services;

/**
 * Ambil dari cache; kalau belum ada, jalankan callback lalu simpan.
 */
function cache_remember(string $key, int $ttl, callable $callback)
{
    $cache = Services::cache();
    $data  = $cache->get($key);

    if ($data === null) {
        $data = $callback();
        $cache->save($key, $data, $ttl);
    }

    return $data;
}

/** Hapus satu key cache */
function cache_forget(string $key): bool
{
    return Services::cache()->delete($key);
}
