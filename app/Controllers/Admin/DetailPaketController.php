<?php

namespace App\Controllers\Admin;

use App\Models\DetailPaketModel;
use App\Models\PaketModel;
use App\Controllers\BaseController;

class DetailPaketController extends BaseController
{
    protected $detailPaketModel;
    protected $paketModel;

    public function __construct()
    {
        $this->detailPaketModel = new DetailPaketModel();
        $this->paketModel = new PaketModel();
    }

    public function index()
    {
        $data = [
            'detail_paket' => $this->detailPaketModel
                ->select('detail_paket.*, paket.nama_paket')
                ->join('paket', 'paket.id = detail_paket.paket_id', 'left')
                ->orderBy('detail_paket.created_at', 'DESC')
                ->findAll(),
            'paket' => $this->paketModel->findAll()
        ];
        return view('admin/detail_paket', $data);
    }

    public function store()
    {
        $file = $this->request->getFile('foto');
        $newName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets/paket', $newName);
        }

        $this->detailPaketModel->insert([
            'paket_id'   => $this->request->getPost('paket_id'),
            'tipe_paket' => $this->request->getPost('tipe_paket'),
            'harga'      => $this->request->getPost('harga'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
            'foto'       => $newName,
        ]);

        session()->setFlashdata('success', 'Detail paket berhasil ditambahkan!');
        return redirect()->to(base_url('detailpaket'));
    }

    public function update($id)
    {
        $detail = $this->detailPaketModel->find($id);
        $file = $this->request->getFile('foto');

        $data = [
            'paket_id'   => $this->request->getPost('paket_id'),
            'tipe_paket' => $this->request->getPost('tipe_paket'),
            'harga'      => $this->request->getPost('harga'),
            'deskripsi'  => $this->request->getPost('deskripsi'),
        ];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('assets/paket', $newName);
            if (!empty($detail['foto']) && file_exists('assets/paket/' . $detail['foto'])) {
                unlink('assets/paket/' . $detail['foto']);
            }
            $data['foto'] = $newName;
        }

        $this->detailPaketModel->update($id, $data);
        session()->setFlashdata('success', 'Detail paket berhasil diperbarui!');
        return redirect()->to(base_url('detailpaket'));
    }

    public function delete($id)
    {
        $detail = $this->detailPaketModel->find($id);
        if (!empty($detail['foto']) && file_exists('assets/paket/' . $detail['foto'])) {
            unlink('assets/paket/' . $detail['foto']);
        }
        $this->detailPaketModel->delete($id);
        session()->setFlashdata('success', 'Detail paket berhasil dihapus!');
        return redirect()->to(base_url('detailpaket'));
    }
}
