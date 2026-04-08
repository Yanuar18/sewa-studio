<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;
use App\Models\UserModel;

class LoginController extends BaseController
{

    public function login()
{
    return view('auth/login');
}

public function autentikasi()
{
    $session = session();
    $userModel = new UserModel();

    $login = $this->request->getPost('login');
    $password = $this->request->getPost('password');

    // Cek berdasarkan username atau email
    $user = $userModel->where('username', $login)
                      ->orWhere('email', $login)
                      ->first();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            // Simpan session user
            $sessionData = [
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'email'     => $user['email'],
                'role'      => $user['role'],
                'logged_in' => true
            ];
            $session->set($sessionData);

            if ($user['role'] === 'admin') {
                return redirect()->to('/beranda')
                                 ->with('success', 'Berhasil login sebagai Admin, selamat datang ' . $user['username'] . '!');
            } elseif ($user['role'] === 'pelanggan') {
                return redirect()->to('/index')
                                 ->with('success', 'Berhasil login, selamat datang ' . $user['username'] . '!');
            } else {
                // fallback kalau ada role aneh
                return redirect()->to('/')
                                 ->with('warning', 'Role tidak dikenali.');
            }
        } else {
            return redirect()->back()->with('error', 'Password salah!');
        }
    } else {
        return redirect()->back()->with('error', 'Username atau email tidak ditemukan!');
    }
}

public function logoutPelanggan()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Kamu berhasil logout.');
    }
    public function logoutAdmin()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Kamu berhasil logout.');
    }
}
