<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\PemesananModel;
use App\Models\DetailPemesananModel;
use App\Models\TransaksiModel;

class PemesananController extends BaseController
{
    protected $pemesananModel;
    protected $detailPemesananModel;
    protected $transaksiModel;
    protected $db;

    public function __construct()
    {
        $this->pemesananModel = new PemesananModel();
        $this->detailPemesananModel = new DetailPemesananModel();
        $this->transaksiModel = new TransaksiModel();
        $this->db = \Config\Database::connect();
    }

public function pemesanan()
{
    // Ambil semua pemesanan beserta username dan tanggal
    $pemesanan = $this->pemesananModel
    ->select('pemesanan.id, users.username, pemesanan.tgl_pesan')
    ->join('users', 'users.id = pemesanan.user_id')
    ->orderBy('pemesanan.created_at', 'DESC')
    ->findAll(); // findAll() otomatis skip yang deleted_at != null


    // Tambahkan total harga dan detail tiap pemesanan
    foreach ($pemesanan as &$p) {
    $total = $this->detailPemesananModel
        ->select('COALESCE(SUM(harga_bayar),0) as total_harga')
        ->where('pemesanan_id', $p['id'])
        ->first();
    $p['total_harga'] = $total['total_harga'];

    $p['detail'] = $this->detailPemesananModel
        ->select('detail_pemesanan.id, paket.nama_paket, detail_paket.tipe_paket, detail_pemesanan.status_proses, detail_pemesanan.tgl_pemotretan, jam.dari_jam, jam.sampai_jam')
        ->join('detail_paket', 'detail_paket.id = detail_pemesanan.detail_paket_id')
        ->join('paket', 'paket.id = detail_paket.paket_id')
        ->join('jam', 'jam.id = detail_pemesanan.jam_id')
        ->where('detail_pemesanan.pemesanan_id', $p['id'])
        ->findAll(); // findAll() otomatis skip yang deleted_at != null
}

    $data['pemesanan'] = $pemesanan;
    return view('admin/pemesanan', $data);
}

public function updateStatus($pemesananId)
{
    // Ambil data status_proses yang berupa array
    $statusProses = $this->request->getPost('status_proses');
    
    if (empty($statusProses) || !is_array($statusProses)) {
        session()->setFlashdata('error', 'Data status tidak valid!');
        return redirect()->back();
    }

    $this->db->transBegin();

    try {
        // Loop setiap detail pemesanan dan update statusnya
        foreach ($statusProses as $detailId => $status) {
            // Validasi status
            if (!in_array($status, ['diproses', 'disetujui', 'ditolak', 'selesai'])) {
                throw new \Exception('Status tidak valid untuk detail ID: ' . $detailId);
            }

            // Update status per detail pemesanan
            $dataUpdate = [
                'status_proses' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $updated = $this->detailPemesananModel->update($detailId, $dataUpdate);

            if (!$updated) {
                throw new \Exception('Gagal update detail pemesanan ID: ' . $detailId);
            }

            log_message('info', "Status updated untuk detail_pemesanan ID {$detailId} menjadi {$status}");
        }

        // Commit transaksi
        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            throw new \Exception('Transaksi database gagal');
        }

        $this->db->transCommit();

        session()->setFlashdata('success', 'Status pemesanan berhasil diperbarui!');
        return redirect()->back();

    } catch (\Exception $e) {
        $this->db->transRollback();
        log_message('error', 'Error update status: ' . $e->getMessage());
        
        session()->setFlashdata('error', 'Gagal update status: ' . $e->getMessage());
        return redirect()->back();
    }
}

public function delete($id)
{
    // Ambil semua detail pemesanan
    $details = $this->detailPemesananModel->where('pemesanan_id', $id)->findAll();

    // Soft delete semua detail pemesanan
    foreach ($details as $detail) {
        $this->detailPemesananModel->update($detail['id'], [
            'status_proses' => 'ditolak'
        ]);
        $this->detailPemesananModel->delete($detail['id']); // Soft delete
    }

    // Soft delete transaksi
    $transaksi = $this->transaksiModel->where('pemesanan_id', $id)->findAll();
    foreach ($transaksi as $t) {
        $this->transaksiModel->delete($t['id']); // Soft delete
    }

    // Soft delete pemesanan
    $this->pemesananModel->delete($id);

    session()->setFlashdata('success', 'Data pemesanan dan transaksi yang terkait berhasil dihapus');
    return redirect()->to(base_url('data_pemesanan'));
}


}
