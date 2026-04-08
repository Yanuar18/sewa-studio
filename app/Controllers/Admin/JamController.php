<?php

namespace App\Controllers\Admin;

use App\Models\JamModel;
use App\Controllers\BaseController;

class JamController extends BaseController
{
    protected $jamModel;

    public function __construct()
    {
        $this->jamModel = new JamModel();
    }

    public function index()
    {
        $data['jam'] = $this->jamModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/jam', $data);
    }

    public function store()
    {
        $data = [
            'dari_jam' => $this->request->getPost('dari_jam'),
            'sampai_jam' => $this->request->getPost('sampai_jam')
        ];

        if ($this->jamModel->insert($data)) {
            return redirect()->back()->with('success', 'Jam berhasil ditambahkan!');
        }
        return redirect()->back()->with('error', 'Gagal menambahkan jam.');
    }

    public function update($id)
    {
        $data = [
            'dari_jam' => $this->request->getPost('dari_jam'),
            'sampai_jam' => $this->request->getPost('sampai_jam')
        ];

        if ($this->jamModel->update($id, $data)) {
            return redirect()->back()->with('success', 'Jam berhasil diupdate!');
        }
        return redirect()->back()->with('error', 'Gagal mengupdate jam.');
    }

    public function delete($id)
    {
        if ($this->jamModel->delete($id)) {
            return redirect()->back()->with('success', 'Jam berhasil dihapus!');
        }
        return redirect()->back()->with('error', 'Gagal menghapus jam.');
    }
}
