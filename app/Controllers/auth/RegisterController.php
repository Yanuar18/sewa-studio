<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;
use App\Models\UserModel;

class RegisterController extends BaseController
{
    public function register()
    {
        return view('auth/register');
    }

    public function proses()
    {
        $userModel = new UserModel();

        // Ambil data dari form
        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'no_hp'    => $this->request->getPost('no_hp'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'pelanggan', // Set otomatis
        ];

        // Cek apakah email sudah ada
        $existingUser = $userModel->where('email', $data['email'])->first();
        if ($existingUser) {
            return redirect()->back()->with('error', 'Email sudah terdaftar.')->withInput();
        }

        // Simpan data ke database
        $userModel->insert($data);

        // Arahkan ke halaman login dengan pesan sukses
        return redirect()->to(base_url('login'))->with('success', 'Registrasi berhasil! Silakan login.');
    }

}
