<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class BerandaController extends BaseController
{
    public function beranda()
    {
        $db = \Config\Database::connect();

        // Ambil semua transaksi untuk ringkasan
        $allTransaksi = $db->table('transaksi t')
            ->select('t.id as transaksi_id, t.total_harga')
            ->where('t.deleted_at', null)
            ->get()
            ->getResultArray();

        // Hitung total pendapatan
        $totalPendapatan = 0;
        foreach ($allTransaksi as $t) {
            $totalPendapatan += $t['total_harga'];
        }

        // Hitung total pemesanan
        $totalPemesanan = $db->table('pemesanan')
            ->where('deleted_at', null)
            ->countAllResults();

        // PAKAI TABLER ICONS (ti ti-*) - SESUAI TEMPLATE KAMU
        $ringkasan = [
            
            [
                'icon' => 'ti ti-shopping-cart',
                'color' => 'primary',
                'title' => 'Total Transaksi',
                'subtitle' => count($allTransaksi) . ' transaksi',
            ],
            [
                'icon' => 'ti ti-wallet',
                'color' => 'success',
                'title' => 'Total Pendapatan',
                'subtitle' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
            ],
            [
                'icon' => 'ti ti-users',
                'color' => 'warning',
                'title' => 'Total Pelanggan',
                'subtitle' => count($db->table('users')->where('role', 'pelanggan')->get()->getResultArray()) . ' orang',
            ]
        ];

        // Transaksi terbaru
        $transaksi = $db->table('transaksi t')
            ->select('t.id as transaksi_id, t.pemesanan_id, u.username, t.tgl_bayar, t.total_harga, t.bukti_pembayaran, t.created_at')
            ->join('pemesanan p', 'p.id = t.pemesanan_id')
            ->join('users u', 'u.id = p.user_id')
            ->where('t.deleted_at', null)
            ->orderBy('t.created_at', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return view('admin/beranda', [
            'ringkasan' => $ringkasan,
            'transaksi' => $transaksi
        ]);
    }
}