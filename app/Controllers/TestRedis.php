<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Services;

class TestRedis extends Controller
{
    public function index()
    {
        try {
            $cache = Services::cache();

            // Simpan ke Redis 1 menit
            $cache->save('redis_test_key', 'Hello from CodeIgniter Redis!', 60);

            // Ambil data
            $data = $cache->get('redis_test_key');

            if ($data) {
                return $this->response->setBody('✅ Redis Connected! Data: ' . $data);
            } else {
                return $this->response->setBody('❌ Redis active, but no data found.');
            }
        } catch (\Throwable $e) {
            return $this->response->setBody('❌ Redis connection failed: ' . $e->getMessage());
        }
    }

    public function raw()
    {
        try {
            $redis = new \Redis();
            $redis->connect('127.0.0.1', 6379);
            $redis->set('native_key', 'Hello Redis Native!');
            $value = $redis->get('native_key');
            return '🧠 Native Redis Connected! Value: ' . $value;
        } catch (\Throwable $e) {
            return '❌ Native Redis failed: ' . $e->getMessage();
        }
    }
}
