<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Pemesanan Studio</title>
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
    <link href="<?= base_url('assets'); ?>/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('assets'); ?>/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= base_url('assets'); ?>/css/style.css" rel="stylesheet">
</head>

<style>
/* Warna aktif & hover navbar */
.navbar-nav .nav-link.active,
.navbar-nav .nav-link:hover {
    color: #EAA636 !important;
}

.form-label {
    font-weight: 600;
}

.form-control, .form-select {
    border-radius: 10px;
    padding: 10px;
}

.studio-item {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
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
                    <h1 class="display-4 mb-3 animated slideInDown">Form Pemesanan Studio</h1>
                    <p class="animated slideInDown">Lengkapi data pemesanan Anda dengan benar</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->

    <div class="container my-5">
        <form id="formPemesanan" method="POST" action="<?= base_url('pemesanan/simpan_orderan'); ?>">
            <?= csrf_field(); ?>
            
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    
                    <!-- Alert Error -->
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <?= session()->getFlashdata('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Paket utama -->
                    <div class="mb-4">
                        <h5 class="fw-semibold mb-3">Paket yang dipilih</h5>
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                            <div>
                                <img src="<?= base_url('assets/paket/' . ($_GET['foto'] ?? 'default.jpg')); ?>" 
                                     alt="Foto Paket" 
                                     class="rounded-circle border border-3 border-primary" 
                                     width="100" 
                                     height="100"
                                     style="object-fit: cover;">
                            </div>
                            <div>
                                <h6 class="mb-1">Nama Paket: <span class="fw-normal text-dark"><?= esc($_GET['nama_paket'] ?? '--'); ?></span></h6>
                                <p class="text-muted mb-1">Tipe Paket: <span class="fw-normal"><?= esc($_GET['tipe_paket'] ?? '--'); ?></span></p>
                                <p class="text-danger fw-bold mb-0">Harga: Rp. <span id="hargaUtama"><?= number_format($_GET['harga'] ?? 0, 0, ',', '.'); ?></span></p>
                            </div>
                        </div>

                        <!-- Hidden inputs untuk paket utama -->
                        <input type="hidden" name="paket_utama[detail_paket_id]" value="<?= esc($_GET['detail_paket_id'] ?? ''); ?>">
                        <input type="hidden" name="paket_utama[harga]" value="<?= esc($_GET['harga'] ?? 0); ?>">
                    </div>

                    <hr>

                    <!-- Detail Pemotretan Paket Utama -->
                    <div class="row g-3 align-items-end mb-4">
                        <div class="col-md-6">
                            <label for="tgl_pemotretan_utama" class="form-label">Tanggal Pemotretan</label>
                            <input type="date" 
                                   id="tgl_pemotretan_utama" 
                                   name="paket_utama[tgl_pemotretan]"
                                   class="form-control rounded-3 shadow-sm" 
                                   required
                                   min="<?= date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="jam_utama" class="form-label">Pilih Jam</label>
                            <select id="jam_utama" 
                                    name="paket_utama[jam_id]"
                                    class="form-select rounded-3 shadow-sm" 
                                    disabled
                                    required>
                                <option value="" selected>Pilih Tanggal Dulu</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Area untuk tambah studio dinamis -->
                    <h5 class="fw-semibold mb-3">Tambah Paket Lainnya (Opsional)</h5>
                    <div id="tambah-studio-area"></div>

                    <button type="button" class="btn btn-outline-primary w-100 mb-4 rounded-3 fw-semibold" id="btnTambahStudio">
                        <i class="bi bi-plus-circle"></i> Tambah Paket
                    </button>

                    <!-- Total Harga -->
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
                        <h5 class="mb-0">Total Harga:</h5>
                        <h4 class="fw-bold text-danger mb-0">Rp. <span id="totalHarga"><?= number_format($_GET['harga'] ?? 0, 0, ',', '.'); ?></span></h4>
                    </div>

                    <input type="hidden" name="total_harga" id="inputTotalHarga" value="<?= esc($_GET['harga'] ?? 0); ?>">

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success w-50 py-2 rounded-3 fw-semibold">
                            <i class="bi bi-bag-check"></i> Pesan Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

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

    <!-- jQuery & Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    let studioCounter = 0;
    const hargaUtama = parseInt('<?= $_GET['harga'] ?? 0; ?>');

    // Hitung total harga
    function hitungTotal() {
        let total = hargaUtama;
        
        $('.studio-item').each(function() {
            const harga = parseInt($(this).find('.harga-studio').val()) || 0;
            total += harga;
        });

        $('#totalHarga').text(total.toLocaleString('id-ID'));
        $('#inputTotalHarga').val(total);
        
        console.log('Total dihitung:', total); // Debug
    }

    // Fungsi cek ketersediaan jam berdasarkan tanggal
    function cekKetersediaanJam(tanggal, targetSelect) {
        if (!tanggal) {
            targetSelect.html('<option value="" selected>Pilih Tanggal Dulu</option>');
            targetSelect.prop('disabled', true);
            return;
        }

        // Tampilkan loading
        targetSelect.html('<option value="" disabled selected>Loading...</option>');
        targetSelect.prop('disabled', true);

        $.ajax({
            url: '<?= base_url('pemesanan/cek_jam_tersedia'); ?>',
            method: 'POST',
            data: {
                tanggal: tanggal,
                <?= csrf_token(); ?>: '<?= csrf_hash(); ?>'
            },
            dataType: 'json',
            success: function(response) {
                console.log('Response jam tersedia:', response); // Debug
                
                if (response.success) {
                    targetSelect.html('<option value="" hidden selected> Pilih Jam </option>');
                    
                    // Loop semua jam yang ada
                    <?php if (!empty($jam)) : ?>
                        <?php foreach ($jam as $j) : ?>
                            const jamId<?= $j['id']; ?> = <?= $j['id']; ?>;
                            const jamTersedia<?= $j['id']; ?> = !response.jam_tidak_tersedia.includes(jamId<?= $j['id']; ?>);
                            
                            if (jamTersedia<?= $j['id']; ?>) {
                                targetSelect.append(`<option value="<?= $j['id']; ?>"><?= esc($j['dari_jam'] . ' - ' . $j['sampai_jam']); ?></option>`);
                            } else {
                                targetSelect.append(`<option value="<?= $j['id']; ?>" disabled style="color: #ccc;"><?= esc($j['dari_jam'] . ' - ' . $j['sampai_jam']); ?> (Sudah Dipesan)</option>`);
                            }
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    targetSelect.prop('disabled', false);
                } else {
                    alert('Gagal memuat data jam tersedia');
                    targetSelect.html('<option value="" disabled selected>Error</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error); // Debug
                alert('Terjadi kesalahan saat memuat jam tersedia');
                targetSelect.html('<option value="" disabled selected>Error</option>');
            }
        });
    }

    // Event ketika tanggal paket utama dipilih
    $('#tgl_pemotretan_utama').on('change', function() {
        const tanggal = $(this).val();
        const jamSelect = $('#jam_utama');
        cekKetersediaanJam(tanggal, jamSelect);
    });

    // Klik tombol tambah studio
    $('#btnTambahStudio').on('click', function(e) {
        e.preventDefault();
        studioCounter++;
        
        const studioTemplate = `
        <div class="studio-item border rounded-4 p-3 mb-3 bg-light" data-studio="${studioCounter}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Nama Paket</label>
                    <select class="form-select rounded-3 shadow-sm nama-paket-select" 
                            name="studio_tambahan[${studioCounter}][paket_id]" 
                            data-studio="${studioCounter}" 
                            required>
                        <option hidden selected value=""> Pilih Paket </option>
                        <?php if (!empty($paket)) : ?>
                            <?php foreach ($paket as $p) : ?>
                                <option value="<?= $p['id']; ?>"><?= esc(ucwords($p['nama_paket'])); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipe Paket</label>
                    <select class="form-select rounded-3 shadow-sm tipe-paket-select" 
                            name="studio_tambahan[${studioCounter}][detail_paket_id]" 
                            data-studio="${studioCounter}" 
                            disabled 
                            required>
                        <option hidden selected value=""> Pilih Nama Paket Dulu </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tgl Pemotretan</label>
                    <input type="date" 
                           class="form-control rounded-3 shadow-sm tanggal-studio" 
                           name="studio_tambahan[${studioCounter}][tgl_pemotretan]" 
                           data-studio="${studioCounter}"
                           min="<?= date('Y-m-d'); ?>"
                           required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jam</label>
                    <select class="form-select rounded-3 shadow-sm jam-studio-select" 
                            name="studio_tambahan[${studioCounter}][jam_id]"
                            data-studio="${studioCounter}" 
                            disabled
                            required>
                        <option value="" hidden selected>Pilih Tgl Dulu</option>
                    </select>
                </div>
                <div class="col-md-1 text-end">
                    <label class="form-label d-block">&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm btn-remove w-100" data-studio="${studioCounter}">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
            <input type="hidden" class="harga-studio" name="studio_tambahan[${studioCounter}][harga]" value="0">
            <div class="mt-2">
                <small class="text-muted">Harga: Rp. <span class="display-harga">0</span></small>
            </div>
        </div>`;

        $('#tambah-studio-area').append(studioTemplate);
        
        $('html, body').animate({
            scrollTop: $('#tambah-studio-area .studio-item').last().offset().top - 100
        }, 400);
    });

    // Event ketika tanggal studio tambahan dipilih
    $(document).on('change', '.tanggal-studio', function() {
        const tanggal = $(this).val();
        const studioId = $(this).data('studio');
        const jamSelect = $(`.jam-studio-select[data-studio="${studioId}"]`);
        
        cekKetersediaanJam(tanggal, jamSelect);
    });

    // Event ketika nama paket dipilih
    $(document).on('change', '.nama-paket-select', function() {
        const paketId = $(this).val();
        const studioId = $(this).data('studio');
        const tipeSelect = $(`.tipe-paket-select[data-studio="${studioId}"]`);
        
        if (paketId) {
            $.ajax({
                url: '<?= base_url('paket/detail'); ?>/' + paketId,
                method: 'GET',
                dataType: 'json',
                success: function(res) {
                    tipeSelect.prop('disabled', false).html('<option hidden selected value=""> Pilih Tipe </option>');
                    
                    res.forEach(d => {
                        tipeSelect.append(`<option value="${d.id}" data-harga="${d.harga}">${d.tipe_paket}</option>`);
                    });
                },
                error: function() {
                    alert('Gagal memuat tipe paket');
                }
            });
        } else {
            tipeSelect.prop('disabled', true).html('<option selected disabled value="">-- Pilih Nama Paket Dulu --</option>');
        }
    });

    // Event ketika tipe paket dipilih
    $(document).on('change', '.tipe-paket-select', function() {
        const harga = parseInt($(this).find(':selected').data('harga')) || 0;
        const studioId = $(this).data('studio');
        const studioItem = $(`.studio-item[data-studio="${studioId}"]`);
        
        console.log('Harga dipilih:', harga); // Debug
        
        studioItem.find('.harga-studio').val(harga);
        studioItem.find('.display-harga').text(harga.toLocaleString('id-ID'));
        
        hitungTotal();
    });

    // Hapus studio
    $(document).on('click', '.btn-remove', function() {
        $(this).closest('.studio-item').fadeOut(300, function() {
            $(this).remove();
            hitungTotal();
        });
    });

    // Validasi form sebelum submit
    $('#formPemesanan').on('submit', function(e) {
        const totalHarga = parseInt($('#inputTotalHarga').val());
        
        console.log('Total harga saat submit:', totalHarga); // Debug
        
        if (totalHarga <= 0 || isNaN(totalHarga)) {
            e.preventDefault();
            alert('Total harga tidak valid!');
            return false;
        }

        if (!confirm('Apakah Anda yakin ingin melakukan pemesanan ini?')) {
            e.preventDefault();
            return false;
        }
    });

    // Load jam tersedia saat pertama kali jika ada tanggal dari GET parameter
    const initialDate = $('#tgl_pemotretan_utama').val();
    if (initialDate) {
        cekKetersediaanJam(initialDate, $('#jam_utama'));
    }
});
</script>

    <!-- JavaScript Libraries -->
    <script src="<?= base_url('assets'); ?>/lib/wow/wow.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/easing/easing.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/waypoints/waypoints.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/counterup/counterup.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/lightbox/js/lightbox.min.js"></script>
    <script src="<?= base_url('assets'); ?>/js/main.js"></script>

    <script>
    // Remove spinner after page load
    $(window).on('load', function() {
        $('#spinner').removeClass('show');
    });
    </script>
</body>
</html>