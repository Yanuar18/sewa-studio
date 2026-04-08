<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\PemesananModel;
use CodeIgniter\Database\Exceptions\DataException;

class TransaksiController extends BaseController
{
    protected $transaksiModel;
    protected $pemesananModel;
    protected $db;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->pemesananModel = new PemesananModel();
        $this->db = \Config\Database::connect();
    }

    public function transaksi()
    {
        // Ambil transaksi beserta username dari users
        $transaksi = $this->db->table('transaksi t')
            ->select('t.id, t.pemesanan_id, u.username, t.tgl_bayar, t.total_harga, t.bukti_pembayaran')
            ->join('pemesanan p', 'p.id = t.pemesanan_id')
            ->join('users u', 'u.id = p.user_id')
            ->where('t.deleted_at', null)
            ->get()
            ->getResultArray();

        $data['transaksi'] = $transaksi;
        return view('admin/transaksi', $data);
    }

    public function update($id)
    {
        $tgl_bayar = $this->request->getPost('tgl_bayar');
        $total_harga = $this->request->getPost('total_harga');

        try {
            $this->transaksiModel->update($id, [
                'tgl_bayar' => $tgl_bayar,
                'total_harga' => $total_harga,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            session()->setFlashdata('success', 'Transaksi berhasil diperbarui!');
            return redirect()->back();
        } catch (DataException $e) {
            session()->setFlashdata('error', 'Gagal update transaksi: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
