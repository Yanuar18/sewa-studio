<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UlasanModel;

class UlasanController extends BaseController
{
    public function index()
    {
        $ulasanModel = new UlasanModel();

        $data['ulasan'] = $ulasanModel
            ->select('ulasan.*, users.username')
            ->join('users', 'users.id = ulasan.user_id', 'left')
            ->orderBy('ulasan.created_at', 'DESC')
            ->findAll();

        return view('admin/ulasan', $data);
    }

    public function delete($id)
    {
        $ulasanModel = new UlasanModel();
        $ulasan = $ulasanModel->find($id);

        if ($ulasan) {
            $ulasanModel->delete($id);
            return redirect()->to(base_url('/ulasan'))->with('success', 'Ulasan berhasil dihapus.');
        } else {
            return redirect()->to(base_url('/ulasan'))->with('error', 'Ulasan tidak ditemukan.');
        }
    }
}
