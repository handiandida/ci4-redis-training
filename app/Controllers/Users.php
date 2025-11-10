<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Users extends Controller
{
    protected $userModel;
    protected $decoded;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $token = session()->get('jwt_token');
        $decoded = JWT::decode($token, new Key(getenv('JWT_SECRET'), 'HS256'));

        $data = [
            'title' => 'User Management',
            'username' => $decoded->username,
            'users' => $this->userModel->findAll()
        ];

        return view('users/index', $data);
    }

    public function create()
    {
        $token = session()->get('jwt_token');
        $decoded = JWT::decode($token, new Key(getenv('JWT_SECRET'), 'HS256'));

        return view('users/form', [
            'title' => 'Tambah User',
            'username' => $decoded->username
        ]);
    }

    public function store()
    {
        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT)
        ]);

        return redirect()->to('/users')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $token = session()->get('jwt_token');
        $decoded = JWT::decode($token, new Key(getenv('JWT_SECRET'), 'HS256'));

        $user = $this->userModel->find($id);

        return view('users/form', [
            'title' => 'Edit User',
            'username' => $decoded->username,
            'user' => $user
        ]);
    }

    public function update($id)
    {
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email')
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/users')->with('success', 'User berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/users')->with('success', 'User berhasil dihapus.');
    }
}
