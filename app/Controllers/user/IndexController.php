<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UlasanModel;
use App\Models\PaketModel;
use App\Models\DetailPaketModel;  // TAMBAHKAN INI
use App\Models\JamModel;
use App\Models\PemesananModel;
use App\Models\DetailPemesananModel;
use App\Models\TransaksiModel;
use CodeIgniter\Controller;

class IndexController extends BaseController
{
    protected $ulasanModel;
    protected $paketModel;
    protected $detailPaketModel;  // TAMBAHKAN INI
    protected $jamModel;
    protected $pemesananModel;
    protected $detailPemesananModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->ulasanModel = new UlasanModel();
        $this->paketModel = new PaketModel();
        $this->detailPaketModel = new DetailPaketModel();  // TAMBAHKAN INI
        $this->jamModel = new JamModel();
        $this->pemesananModel = new PemesananModel();
        $this->detailPemesananModel = new DetailPemesananModel();
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        $data['username'] = session()->get('username');
        // Untuk halaman utama
        $data['paket'] = $this->paketModel->findAll();
        
        $data['ulasan'] = $this->ulasanModel
            ->select('ulasan.*, users.username')
            ->join('users', 'users.id = ulasan.user_id')
            ->orderBy('ulasan.created_at', 'DESC')
            ->limit(10)
            ->findAll();
        
        return view('user/index', $data);
    }

    public function getDetailPaket($paketId)
    {
        $data = $this->detailPaketModel
            ->where('paket_id', $paketId)
            ->where('deleted_at', null)
            ->findAll();

        return $this->response->setJSON($data);
    }

    public function pemesanan()
    {
        // Cek apakah user sudah login
        if (!session()->get('user_id')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu');
        }

        $data['paket'] = $this->paketModel->orderBy('created_at', 'DESC')->findAll();
        $data['jam'] = $this->jamModel->orderBy('dari_jam', 'ASC')->findAll();

        return view('user/pemesanan', $data);
    }

    public function cek_jam_tersedia()
{
    $tanggal = $this->request->getPost('tanggal');

    if (!$tanggal) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Tanggal tidak valid'
        ]);
    }

    try {
        // Query untuk mendapatkan jam_id yang sudah dipesan pada tanggal tersebut
        // STATUS_PROSES SEKARANG DI DETAIL_PEMESANAN
        $jamTidakTersedia = $this->detailPemesananModel
            ->select('detail_pemesanan.jam_id')
            ->where('detail_pemesanan.tgl_pemotretan', $tanggal)
            ->whereIn('detail_pemesanan.status_proses', ['diproses', 'disetujui']) // STATUS DI DETAIL_PEMESANAN
            ->where('detail_pemesanan.deleted_at', null)
            ->groupBy('detail_pemesanan.jam_id')
            ->findColumn('jam_id');

        // Convert ke integer array
        $jamTidakTersediaInt = array_map('intval', $jamTidakTersedia ?? []);

        log_message('info', 'Jam tidak tersedia untuk tanggal ' . $tanggal . ': ' . json_encode($jamTidakTersediaInt));

        return $this->response->setJSON([
            'success' => true,
            'tanggal' => $tanggal,
            'jam_tidak_tersedia' => $jamTidakTersediaInt
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Error cek jam tersedia: ' . $e->getMessage());
        
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
}

public function simpan_orderan()
{
    // Cek login
    if (!session()->get('user_id')) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu');
    }

    $userId = session()->get('user_id');
    $db = \Config\Database::connect();
    
    // Ambil data POST
    $paketUtama = $this->request->getPost('paket_utama');
    $studioTambahan = $this->request->getPost('studio_tambahan');

    // Log untuk debug
    log_message('info', 'Data POST paket_utama: ' . json_encode($paketUtama));
    log_message('info', 'Studio tambahan: ' . json_encode($studioTambahan));

    // Validasi manual
    if (empty($paketUtama['detail_paket_id']) || 
        empty($paketUtama['tgl_pemotretan']) || 
        empty($paketUtama['jam_id'])) {
        
        log_message('error', 'Validasi gagal - data tidak lengkap');
        return redirect()->back()->withInput()->with('error', 'Data pemesanan tidak lengkap. Pastikan semua field terisi.');
    }

    // AMBIL HARGA dari tabel detail_paket untuk paket utama
    $detailPaketUtama = $this->detailPaketModel
        ->where('id', $paketUtama['detail_paket_id'])
        ->where('deleted_at', null)
        ->first();
    
    if (!$detailPaketUtama) {
        log_message('error', 'Detail paket tidak ditemukan: ' . $paketUtama['detail_paket_id']);
        return redirect()->back()->withInput()->with('error', 'Paket yang dipilih tidak valid.');
    }

    $hargaUtama = (int)$detailPaketUtama['harga'];
    log_message('info', 'Harga paket utama dari database: ' . $hargaUtama);

    if ($hargaUtama <= 0) {
        log_message('error', 'Harga paket tidak valid: ' . $hargaUtama);
        return redirect()->back()->withInput()->with('error', 'Harga paket tidak valid.');
    }

    // VALIDASI: Cek apakah jam masih tersedia untuk paket utama
    $cekJamUtama = $this->detailPemesananModel
        ->select('detail_pemesanan.id')
        ->where('detail_pemesanan.tgl_pemotretan', $paketUtama['tgl_pemotretan'])
        ->where('detail_pemesanan.jam_id', $paketUtama['jam_id'])
        ->whereIn('detail_pemesanan.status_proses', ['diproses', 'disetujui'])
        ->where('detail_pemesanan.deleted_at', null)
        ->first();

    if ($cekJamUtama) {
        log_message('warning', 'Jam sudah dipesan untuk tanggal: ' . $paketUtama['tgl_pemotretan'] . ' jam_id: ' . $paketUtama['jam_id']);
        return redirect()->back()->withInput()->with('error', 'Maaf, jam yang Anda pilih sudah dipesan. Silakan pilih jam lain.');
    }

    // Cek jam untuk studio tambahan (jika ada)
    if (!empty($studioTambahan)) {
        foreach ($studioTambahan as $key => $studio) {
            if (!empty($studio['detail_paket_id']) && 
                !empty($studio['jam_id']) && 
                !empty($studio['tgl_pemotretan'])) {
                
                $cekJamTambahan = $this->detailPemesananModel
                    ->select('detail_pemesanan.id')
                    ->where('detail_pemesanan.tgl_pemotretan', $studio['tgl_pemotretan'])
                    ->where('detail_pemesanan.jam_id', $studio['jam_id'])
                    ->whereIn('detail_pemesanan.status_proses', ['diproses', 'disetujui'])
                    ->where('detail_pemesanan.deleted_at', null)
                    ->first();

                if ($cekJamTambahan) {
                    log_message('warning', 'Jam studio tambahan sudah dipesan');
                    return redirect()->back()->withInput()->with('error', 'Maaf, jam yang Anda pilih untuk studio tambahan sudah dipesan. Silakan pilih jam lain.');
                }
            }
        }
    }

    // Mulai transaksi database
    $db->transBegin();

    try {
        // 1. Insert ke tabel PEMESANAN
        $dataPemesanan = [
            'user_id' => $userId,
            'tgl_pesan' => date('Y-m-d'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $insertPemesanan = $this->pemesananModel->insert($dataPemesanan, false);
        
        if (!$insertPemesanan) {
            $errors = $this->pemesananModel->errors();
            log_message('error', 'Error insert pemesanan: ' . json_encode($errors));
            throw new \Exception('Gagal insert pemesanan: ' . json_encode($errors));
        }

        $pemesananId = $this->pemesananModel->getInsertID();
        log_message('info', 'Pemesanan ID berhasil dibuat: ' . $pemesananId);

        if (!$pemesananId || $pemesananId == 0) {
            throw new \Exception('ID Pemesanan tidak valid');
        }

        // 2. Insert PAKET UTAMA ke tabel DETAIL_PEMESANAN
        $dataDetailUtama = [
            'pemesanan_id' => (int)$pemesananId,
            'detail_paket_id' => (int)$paketUtama['detail_paket_id'],
            'jam_id' => (int)$paketUtama['jam_id'],
            'tgl_pemotretan' => $paketUtama['tgl_pemotretan'],
            'harga_bayar' => (int)$hargaUtama,
            'status_proses' => 'diproses',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        log_message('info', 'Data detail utama yang akan di-insert: ' . json_encode($dataDetailUtama));

        $insertDetailUtama = $this->detailPemesananModel->insert($dataDetailUtama, false);
        
        if (!$insertDetailUtama) {
            $errors = $this->detailPemesananModel->errors();
            log_message('error', 'Error insert detail utama: ' . json_encode($errors));
            throw new \Exception('Gagal insert detail pemesanan utama: ' . json_encode($errors));
        }

        log_message('info', 'Detail pemesanan utama berhasil di-insert');

        // 3. Insert STUDIO TAMBAHAN (jika ada)
        if (!empty($studioTambahan)) {
            foreach ($studioTambahan as $idx => $studio) {
                if (!empty($studio['detail_paket_id']) && 
                    !empty($studio['jam_id']) && 
                    !empty($studio['tgl_pemotretan'])) {
                    
                    // AMBIL HARGA dari database untuk studio tambahan
                    $detailPaketTambahan = $this->detailPaketModel
                        ->where('id', $studio['detail_paket_id'])
                        ->where('deleted_at', null)
                        ->first();
                    
                    if (!$detailPaketTambahan) {
                        log_message('warning', 'Detail paket tambahan tidak ditemukan: ' . $studio['detail_paket_id']);
                        continue;
                    }

                    $hargaTambahan = (int)$detailPaketTambahan['harga'];
                    log_message('info', 'Harga studio tambahan ke-' . ($idx + 1) . ' dari database: ' . $hargaTambahan);

                    if ($hargaTambahan <= 0) {
                        log_message('warning', 'Harga studio tambahan tidak valid, skip');
                        continue;
                    }
                    
                    $dataDetailTambahan = [
                        'pemesanan_id' => (int)$pemesananId,
                        'detail_paket_id' => (int)$studio['detail_paket_id'],
                        'jam_id' => (int)$studio['jam_id'],
                        'tgl_pemotretan' => $studio['tgl_pemotretan'],
                        'harga_bayar' => (int)$hargaTambahan,
                        'status_proses' => 'diproses',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ];

                    log_message('info', 'Insert studio tambahan ke-' . ($idx + 1) . ': ' . json_encode($dataDetailTambahan));

                    $insertDetailTambahan = $this->detailPemesananModel->insert($dataDetailTambahan, false);
                    
                    if (!$insertDetailTambahan) {
                        $errors = $this->detailPemesananModel->errors();
                        log_message('error', 'Error insert detail tambahan: ' . json_encode($errors));
                        throw new \Exception('Gagal insert detail pemesanan tambahan: ' . json_encode($errors));
                    }

                    log_message('info', 'Studio tambahan ke-' . ($idx + 1) . ' berhasil di-insert');
                }
            }
        }

        // Commit transaksi
        if ($db->transStatus() === false) {
            $db->transRollback();
            log_message('error', 'Transaction rollback - transStatus false');
            throw new \Exception('Transaksi database gagal');
        }

        $db->transCommit();
        log_message('info', 'Transaksi berhasil di-commit. Pemesanan ID: ' . $pemesananId);
        
        // REDIRECT KE HALAMAN TRANSAKSI TANPA PARAMETER
        return redirect()->to(base_url('transaksi'))
                       ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

    } catch (\Exception $e) {
        $db->transRollback();
        log_message('error', 'Error simpan orderan: ' . $e->getMessage());
        log_message('error', 'Stack trace: ' . $e->getTraceAsString());
        
        return redirect()->back()
                       ->withInput()
                       ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

public function transaksi()
{
    // Cek login
    if (!session()->get('user_id')) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu');
    }

    $userId = session()->get('user_id');

    // Ambil semua pemesanan user dengan data transaksi (jika ada)
    $pemesananList = $this->pemesananModel
        ->select('pemesanan.*, 
                  transaksi.id as transaksi_id, 
                  transaksi.tgl_bayar, 
                  transaksi.total_harga, 
                  transaksi.bukti_pembayaran')
        ->join('transaksi', 'transaksi.pemesanan_id = pemesanan.id', 'left')
        ->where('pemesanan.user_id', $userId)
        ->orderBy('pemesanan.created_at', 'DESC')
        ->findAll();

    $data['pemesanan_list'] = $pemesananList;

    return view('user/transaksi', $data);
}

public function detail_transaksi($pemesananId)
{
    // Cek login
    if (!session()->get('user_id')) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
    }

    // Ambil data pemesanan
    $pemesanan = $this->pemesananModel->find($pemesananId);
    
    if (!$pemesanan) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Pemesanan tidak ditemukan'
        ]);
    }

    // Cek apakah pemesanan milik user yang login
    if ($pemesanan['user_id'] != session()->get('user_id')) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Anda tidak memiliki akses'
        ]);
    }

    // Ambil detail pemesanan
    $detailPemesanan = $this->detailPemesananModel
        ->select('detail_pemesanan.*, 
                  detail_paket.tipe_paket, 
                  paket.nama_paket, 
                  jam.dari_jam, 
                  jam.sampai_jam')
        ->join('detail_paket', 'detail_paket.id = detail_pemesanan.detail_paket_id')
        ->join('paket', 'paket.id = detail_paket.paket_id')
        ->join('jam', 'jam.id = detail_pemesanan.jam_id')
        ->where('detail_pemesanan.pemesanan_id', $pemesananId)
        ->findAll();

    return $this->response->setJSON([
        'success' => true,
        'data' => $detailPemesanan
    ]);
}

public function simpan_transaksi()
{
    // Cek login
    if (!session()->get('user_id')) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu');
    }

    $pemesananId = $this->request->getPost('pemesanan_id');
    $totalHarga = $this->request->getPost('total_harga');
    $tglBayar = $this->request->getPost('tgl_bayar');
    
    // Validasi
    if (empty($pemesananId) || empty($totalHarga) || empty($tglBayar)) {
        return redirect()->back()->with('error', 'Data tidak lengkap');
    }

    // Cek pemesanan
    $pemesanan = $this->pemesananModel->find($pemesananId);
    if (!$pemesanan || $pemesanan['user_id'] != session()->get('user_id')) {
        return redirect()->back()->with('error', 'Pemesanan tidak valid');
    }

    // Upload bukti pembayaran
    $buktiBayar = $this->request->getFile('bukti_pembayaran');
    $namaFileBukti = null;

    if ($buktiBayar && $buktiBayar->isValid() && !$buktiBayar->hasMoved()) {
        // Validasi file
        if (!in_array($buktiBayar->getExtension(), ['jpg', 'jpeg', 'png', 'pdf'])) {
            return redirect()->back()->with('error', 'Format file tidak valid. Gunakan JPG, PNG, atau PDF');
        }

        if ($buktiBayar->getSize() > 2048000) { // 2MB
            return redirect()->back()->with('error', 'Ukuran file maksimal 2MB');
        }

        // Generate nama file unik
        $namaFileBukti = 'bukti_' . $pemesananId . '_' . time() . '.' . $buktiBayar->getExtension();
        
        // Upload file
        $buktiBayar->move(WRITEPATH . '../public/assets/bukti_pembayaran', $namaFileBukti);
    } else {
        return redirect()->back()->with('error', 'Bukti pembayaran wajib diupload');
    }

    // Generate ID transaksi
    $transaksiId = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

    // Cek apakah sudah ada transaksi
    $transaksiExist = $this->transaksiModel->where('pemesanan_id', $pemesananId)->first();

    try {
        if ($transaksiExist) {
            // Update transaksi yang sudah ada
            $dataUpdate = [
                'tgl_bayar' => $tglBayar,
                'total_harga' => (int)$totalHarga,
                'bukti_pembayaran' => $namaFileBukti,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $this->transaksiModel->update($transaksiExist['id'], $dataUpdate);
            
            log_message('info', 'Transaksi updated: ' . $transaksiExist['id']);
        } else {
            // Insert transaksi baru
            $dataTransaksi = [
                'id' => $transaksiId,
                'pemesanan_id' => $pemesananId,
                'tgl_bayar' => $tglBayar,
                'total_harga' => (int)$totalHarga,
                'bukti_pembayaran' => $namaFileBukti,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $this->transaksiModel->insert($dataTransaksi, false);
            
            log_message('info', 'Transaksi created: ' . $transaksiId);
        }

        return redirect()->to(base_url('transaksi'))
                       ->with('success', 'Pembayaran berhasil diupload! Menunggu konfirmasi admin.');

    } catch (\Exception $e) {
        log_message('error', 'Error simpan transaksi: ' . $e->getMessage());
        
        // Hapus file yang sudah diupload jika ada error
        if ($namaFileBukti && file_exists(WRITEPATH . '../public/assets/bukti_pembayaran/' . $namaFileBukti)) {
            unlink(WRITEPATH . '../public/assets/bukti_pembayaran/' . $namaFileBukti);
        }
        
        return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    public function storeUlasan()
    {
        $userId = session()->get('user_id');

        $this->ulasanModel->insert([
            'user_id' => $userId,
            'rating'  => $this->request->getPost('rating'),
            'ulasan'  => $this->request->getPost('ulasan'),
        ]);

        return redirect()->to('/index#ulasan')->with('success', 'Ulasan berhasil dikirim!');

    }


}