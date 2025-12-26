<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'username' => $user['username'],
                'logged_in' => true,
                'lastActive' => time()
            ]);
            return redirect()->to('/dashboard');
        }

        $session->setFlashdata('error', 'Username/Password salah!');
        return redirect()->to('/auth');
    }

    public function register()
{
    return view('register');
}

public function saveRegister()
{
    $session = session();
    $model = new UserModel();

    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    // Validasi sederhana
    if (empty($username) || empty($password)) {
        $session->setFlashdata('error', 'Username & Password wajib diisi!');
        return redirect()->to('/register');
    }

    // Simpan ke database
    $model->insert([
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    $session->setFlashdata('success', 'Registrasi berhasil, silahkan Login!');
    return redirect()->to('/auth');
}


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}
