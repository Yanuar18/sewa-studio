<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Data Transaksi - Photozone</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?= base_url('assets'); ?>/lib/animate/animate.min.css" rel="stylesheet">
    <link href="<?= base_url('assets'); ?>/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('assets'); ?>/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= base_url('assets'); ?>/css/style.css" rel="stylesheet">
</head>

<style>
.navbar-nav .nav-link.active,
.navbar-nav .nav-link:hover {
    color: #EAA636 !important;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

.badge-paid {
    background-color: #28a745;
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 12px;
}
</style>

<body data-bs-spy="scroll" data-bs-target="#navbarCollapse" data-bs-offset="70" tabindex="0">
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light fixed-top shadow py-lg-0 px-4 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
        <a href="<?= base_url('/'); ?>" class="navbar-brand d-block d-lg-none">
            <h1 class="text-primary">Photozone</h1>
        </a>
        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-between py-4 py-lg-0" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="<?= base_url('/index'); ?>#beranda" class="nav-item nav-link">Beranda</a>
                <a href="<?= base_url('/index'); ?>#tentang" class="nav-item nav-link">Tentang</a>
                <a href="<?= base_url('/index'); ?>#layanan" class="nav-item nav-link">Layanan</a>
            </div>

            <a href="<?= base_url('/index'); ?>" class="navbar-brand bg-primary py-2 px-4 mx-3 d-none d-lg-block">
                <h1 class="text-white">Photozone</h1>
            </a>

            <div class="navbar-nav me-auto py-0">
                <a href="<?= base_url('/index'); ?>#ulasan" class="nav-item nav-link">Ulasan</a>
                <a href="<?= base_url('/index'); ?>#kontak" class="nav-item nav-link">Kontak</a>
            </div>

            <div class="navbar-nav ms-auto py-0">
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <?= session()->get('username') ?? 'User'; ?>
                    </a>
                    <div class="dropdown-menu rounded-0 shadow-sm border-0 m-0">
                        <a href="<?= base_url('transaksi'); ?>" class="dropdown-item"><i class="bi bi-bag-check me-2 text-primary"></i>Data Order</a>
                        <a href="<?= base_url('/logoutPelanggan'); ?>" class="dropdown-item"><i class="bi bi-box-arrow-right me-2 text-primary"></i>Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Header Start -->
    <div class="container-fluid hero-header bg-light py-5 mb-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-12 text-center">
                    <h1 class="display-4 mb-3 animated slideInDown">Data Transaksi Pemesanan</h1>
                    <p class="animated slideInDown">Kelola dan pantau semua transaksi pemesanan Anda</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->

    <!-- Content Start -->
    <div class="container my-5">
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Table Card -->
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 text-white"><i class="bi bi-receipt me-2"></i>Daftar Transaksi</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive text-center">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Tgl Pesan</th>
                                <th>Tgl Bayar</th>
                                <th>Total Harga</th>
                                <th>Bukti Pembayaran</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pemesanan_list)): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($pemesanan_list as $p): ?>
                                    <?php
                                    // Hitung total harga dari detail_pemesanan
                                    $detailPemesanan = (new \App\Models\DetailPemesananModel())
                                        ->where('pemesanan_id', $p['id'])
                                        ->findAll();
                                    
                                    $totalHarga = 0;
                                    foreach ($detailPemesanan as $detail) {
                                        $totalHarga += $detail['harga_bayar'];
                                    }
                                    ?>
                                    <tr>
                                        <td>
                                            <?php if ($p['transaksi_id']): ?>
                                                <span class="fw-bold text-dark"><?= esc($p['transaksi_id']); ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-danger text-white">Silahkan Lakukan Pembayaran</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($p['tgl_pesan'])); ?></td>
                                        <td>
                                            <?php if ($p['tgl_bayar']): ?>
                                                <?= date('d/m/Y', strtotime($p['tgl_bayar'])); ?>
                                            <?php else: ?>
                                                <span class="badge bg-danger text-white">Silahkan Lakukan Pembayaran</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold text-danger">Rp. <?= number_format($totalHarga, 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if ($p['bukti_pembayaran']): ?>
    <?php
        $ext = pathinfo($p['bukti_pembayaran'], PATHINFO_EXTENSION);
        $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png']);
        $fileUrl = base_url('assets/bukti_pembayaran/' . $p['bukti_pembayaran']);
    ?>
    <?php if ($isImage): ?>
        <img src="<?= $fileUrl; ?>"
             alt="Bukti Pembayaran"
             class="img-thumbnail bukti-img"
             data-src="<?= $fileUrl; ?>"
             style="width: 70px; height: 70px; cursor: pointer;">
    <?php else: ?>
        <a href="<?= $fileUrl; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
        </a>
    <?php endif; ?>
<?php else: ?>
    <span class="badge bg-danger text-white">Silahkan Lakukan Pembayaran</span>
<?php endif; ?>

                                        </td>
                                        <td class="text-center">
                                            <?php if ($p['bukti_pembayaran']): ?>
                                                <span class="badge-paid">
                                                    <i class="bi bi-check-circle"></i> Sudah Dibayar
                                                </span>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-success btn-bayar" 
                                                        data-pemesanan-id="<?= $p['id']; ?>"
                                                        data-total="<?= $totalHarga; ?>">
                                                    <i class="bi bi-credit-card"></i> Bayar
                                                </button>
                                            <?php endif; ?>
                                            
                                            <button class="btn btn-sm btn-primary btn-detail" 
                                                    data-pemesanan-id="<?= $p['id']; ?>">
                                                <i class="bi bi-eye"></i> Detail
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                        <p class="mt-3 text-muted">Belum ada transaksi</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Content End -->

    <!-- Modal Bayar -->
    <div class="modal fade" id="modalBayar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title text-white"><i class="bi bi-credit-card me-2"></i>Form Pembayaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('transaksi/simpan'); ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="modal-body">
                        <input type="hidden" name="pemesanan_id" id="input_pemesanan_id">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Total Harga</label>
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   id="display_total_harga" 
                                   readonly 
                                   style="background-color: #f8f9fa; font-size: 1.5rem; font-weight: bold; color: #dc3545;">
                            <input type="hidden" name="total_harga" id="input_total_harga">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Bayar</label>
                            <input type="date" 
                                   class="form-control" 
                                   name="tgl_bayar" 
                                   max="<?= date('Y-m-d', strtotime('+1 day')); ?>"
                                   value="<?= date('Y-m-d', strtotime('+1 day')); ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Bukti Pembayaran</label>
                            <input type="file" 
                                   class="form-control" 
                                   name="bukti_pembayaran" 
                                   accept=".jpg,.jpeg,.png,.pdf" 
                                   required>
                            <small class="text-muted">Format: JPG, PNG, PDF (Maks. 2MB)</small>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            <small>Silakan transfer ke rekening: <strong>BCA 63486386438 Photozone</strong></small>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-send"></i> Kirim Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white"><i class="bi bi-list-ul me-2"></i>Detail Pemesanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive text-center">
                        <table class="table table-bordered table-hover" id="tableDetail">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Paket</th>
                                    <th>Tipe Paket</th>
                                    <th>Jam</th>
                                    <th>Tgl Pemotretan</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="detailContent">
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

<!-- Modal Preview Bukti Pembayaran -->
<div class="modal fade" id="modalBukti" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white"><i class="bi bi-image"></i> Bukti Pembayaran</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="previewBukti" src="" alt="Bukti Pembayaran" class="img-fluid rounded mb-3">
      </div>
      <div class="modal-footer justify-content-between">
        <a id="downloadBukti" href="#" class="btn btn-success" download>
          <i class="bi bi-download mr-2"></i> Download
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Tutup
        </button>
      </div>
    </div>
  </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    $(document).on('click', '.bukti-img', function() {
        const src = $(this).data('src');
        $('#previewBukti').attr('src', src);
        $('#downloadBukti').attr('href', src);
        $('#modalBukti').modal('show');
    });
});
</script>



    <!-- Footer -->
    <div class="container-fluid footer position-relative bg-dark text-white-50 mt-5 py-5 px-4 px-lg-5 wow fadeIn">
        <div class="row g-5 py-5">
            <div class="col-lg-6 pe-lg-5">
                <a href="<?= base_url('/'); ?>" class="navbar-brand">
                    <h1 class="display-5 text-primary">Photozone</h1>
                </a>
                <p>Photozone adalah studio foto profesional yang siap mengabadikan setiap momen berharga Anda.</p>
                <p><i class="fa fa-map-marker-alt me-2"></i>Jl. Patriot No.25, Dukuh, Kota Pekalongan, 51146</p>
                <p><i class="fa fa-phone-alt me-2"></i>+012 345 67890</p>
                <p><i class="fa fa-envelope me-2"></i>info@example.com</p>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h4 class="text-light mb-4">Lokasi Kami</h4>
                <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!3d3961.1286809437124!2d109.66011428885497!3d-6.875182!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7025d80e03b5e9%3A0x3be4e1ed9ecee65c!2sInstitut%20Widya%20Pratama!5e0!3m2!1sid!2sid!4v1761807802361!5m2!1sid!2sid" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="container-fluid bg-dark text-white border-top border-secondary px-0">
        <div class="d-flex flex-column flex-md-row justify-content-center">
            <div class="py-4 px-5 text-center text-md-start">
                <p class="mb-0">&copy; <a class="text-primary" href="#">2025 Studio Photozone</a>. All Rights Reserved.</p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/wow/wow.min.js"></script>
    <script src="<?= base_url('assets'); ?>/js/main.js"></script>

    <script>
    $(document).ready(function() {
        // Button Bayar Click
        $('.btn-bayar').on('click', function() {
            const pemesananId = $(this).data('pemesanan-id');
            const totalHarga = $(this).data('total');
            
            $('#input_pemesanan_id').val(pemesananId);
            $('#input_total_harga').val(totalHarga);
            $('#display_total_harga').val('Rp. ' + parseInt(totalHarga).toLocaleString('id-ID'));
            
            $('#modalBayar').modal('show');
        });

        // Button Detail Click
        $('.btn-detail').on('click', function() {
            const pemesananId = $(this).data('pemesanan-id');
            
            $('#modalDetail').modal('show');
            $('#detailContent').html(`
                <tr>
                    <td colspan="7" class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </td>
                </tr>
            `);
            
            // AJAX Load Detail
            $.ajax({
                url: '<?= base_url('transaksi/detail'); ?>/' + pemesananId,
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data.length > 0) {
                        let html = '';
                        let no = 1;
                        
                        response.data.forEach(d => {
                            let statusBadge = '';
                            if (d.status_proses == 'diproses') {
                                statusBadge = '<span class="badge bg-warning text-dark">Diproses</span>';
                            } else if (d.status_proses == 'disetujui') {
                                statusBadge = '<span class="badge bg-success">Disetujui</span>';
                            } else if (d.status_proses == 'ditolak') {
                                statusBadge = '<span class="badge bg-danger">Ditolak</span>';
                            } else {
                                statusBadge = '<span class="badge bg-secondary">Selesai</span>';
                            }
                            
                            html += `
                                <tr class="text-center">
                                    <td>${no++}</td>
                                    <td>${d.nama_paket}</td>
                                    <td>${d.tipe_paket}</td>
                                    <td>${d.dari_jam} - ${d.sampai_jam}</td>
                                    <td>${new Date(d.tgl_pemotretan).toLocaleDateString('id-ID')}</td>
                                    <td class="fw-bold">Rp. ${parseInt(d.harga_bayar).toLocaleString('id-ID')}</td>
                                                                        <td class="text-center">${statusBadge}</td>
                                </tr>
                            `;
                        });

                        $('#detailContent').html(html);
                    } else {
                        $('#detailContent').html(`
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-info-circle" style="font-size: 1.5rem;"></i>
                                    <p class="mt-2 mb-0">Tidak ada detail pemesanan untuk transaksi ini.</p>
                                </td>
                            </tr>
                        `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    $('#detailContent').html(`
                        <tr>
                            <td colspan="7" class="text-center text-danger py-4">
                                <i class="bi bi-exclamation-triangle"></i>
                                <p class="mt-2 mb-0">Gagal memuat data. Coba lagi nanti.</p>
                            </td>
                        </tr>
                    `);
                }
            });
        });
    });
    </script>
</body>
</html>
