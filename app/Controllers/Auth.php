<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth extends Controller
{
    protected $userModel;
    protected $jwtKey;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->jwtKey = getenv('JWT_SECRET');
        helper(['url', 'form']);
    }

    // ========== VIEW REGISTER ==========
    public function registerForm()
    {
        return view('auth/register');
    }

    // ========== VIEW LOGIN ==========
    public function loginForm()
    {
        return view('auth/login');
    }

    // ========== REGISTER ==========
    public function register()
    {
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (!$username || !$email || !$password) {
            return redirect()->back()->with('error', 'Semua field wajib diisi.');
        }

        $data = [
            'username' => $username,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
        ];

        $this->userModel->insert($data);
        return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // ========== LOGIN ==========
    public function login()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user = $this->userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            $payload = [
                'iss' => 'ci4-jwt',
                'sub' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'iat' => time(),
                'exp' => time() + 3600 // 1 jam
            ];

            $jwt = JWT::encode($payload, $this->jwtKey, 'HS256');

            // Simpan token ke session (sementara untuk UI)
            session()->set('jwt_token', $jwt);

            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Email atau password salah.');
    }

    // ========== LOGOUT ==========
    public function logout()
    {
        session()->remove('jwt_token');
        return redirect()->to('/login');
    }

    // ========== DASHBOARD (contoh akses pakai token) ==========
    public function dashboard()
    {
        $token = session()->get('jwt_token');
        if (!$token) {
            return redirect()->to('/login');
        }

        try {
            $decoded = JWT::decode($token, new Key($this->jwtKey, 'HS256'));
            return view('dashboard', ['username' => $decoded->username]);
        } catch (\Exception $e) {
            session()->remove('jwt_token');
            return redirect()->to('/login')->with('error', 'Token expired, silakan login ulang.');
        }
    }
}
