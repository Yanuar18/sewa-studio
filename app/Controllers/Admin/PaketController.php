<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaketModel;

class PaketController extends BaseController
{
    protected $paketModel;

    public function __construct()
    {
        $this->paketModel = new PaketModel();
    }

    public function index()
    {
        $data['paket'] = $this->paketModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/paket', $data);
    }

    public function store()
    {
        $file = $this->request->getFile('foto');
        $namaPaket = $this->request->getPost('nama_paket');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets/paket', $newName);
        } else {
            session()->setFlashdata('error', 'Upload foto gagal!');
            return redirect()->back();
        }

        $this->paketModel->insert([
            'nama_paket' => $namaPaket,
            'foto'       => $newName,
        ]);

        session()->setFlashdata('success', 'Paket berhasil ditambahkan!');
        return redirect()->to(base_url('paket'));
    }

    public function update($id)
    {
        $namaPaket = $this->request->getPost('nama_paket');
        $file = $this->request->getFile('foto');
        $paket = $this->paketModel->find($id);

        $data = ['nama_paket' => $namaPaket];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets/paket', $newName);
            if ($paket['foto'] && file_exists('upload/paket/'.$paket['foto'])) {
                unlink('assets/paket/'.$paket['foto']);
            }
            $data['foto'] = $newName;
        }

        $this->paketModel->update($id, $data);
        session()->setFlashdata('success', 'Paket berhasil diperbarui!');
        return redirect()->to(base_url('paket'));
    }

    public function delete($id)
    {
        $paket = $this->paketModel->find($id);
        if ($paket['foto'] && file_exists('assets/paket/'.$paket['foto'])) {
            unlink('assets/paket/'.$paket['foto']);
        }
        $this->paketModel->delete($id);
        session()->setFlashdata('success', 'Paket berhasil dihapus!');
        return redirect()->to(base_url('paket'));
    }

}
