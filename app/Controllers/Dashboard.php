<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $session = session();
        $token = $session->get('jwt_token');

        // Ambil username dari token yang sudah diverifikasi oleh filter
        $decoded = $this->request->decoded ?? null;

        return view('dashboard/index', [
            'username' => $decoded?->username ?? 'Admin',
            'title' => 'Dashboard'
        ]);
    }
}
