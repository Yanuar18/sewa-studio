
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Studio</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
     <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Libraries Stylesheet -->
    <link href="<?= base_url('assets'); ?>/lib/animate/animate.min.css" rel="stylesheet">
    <link href="<?= base_url('assets'); ?>/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="<?= base_url('assets'); ?>/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('assets'); ?>/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= base_url('assets'); ?>/css/style.css" rel="stylesheet">
</head>

<!-- Rating Style -->
<style>

/* Warna aktif & hover navbar */
.navbar-nav .nav-link.active,
.navbar-nav .nav-link:hover {
    color: #EAA636 !important;
}


.rating {
    direction: rtl;
    display: inline-flex;
    justify-content: center;
    gap: 5px;
}
.rating input {
    display: none;
}
.rating label {
    font-size: 30px;
    color: #ccc;
    cursor: pointer;
    transition: color 0.2s;
}
.rating input:checked ~ label,
.rating label:hover,
.rating label:hover ~ label {
    color: #fbc02d;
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
    <a href="index.html" class="navbar-brand d-block d-lg-none">
        <h1 class="text-primary">Photozone</h1>
    </a>
    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-between py-4 py-lg-0" id="navbarCollapse">
        <!-- Kiri -->
        <div class="navbar-nav ms-auto py-0">
            <a href="#" class="nav-item nav-link" style="visibility: hidden;">Gal</a>
            <a href="#beranda" class="nav-item nav-link active">Beranda</a>
            <a href="#tentang" class="nav-item nav-link">Tentang</a>
            <a href="#layanan" class="nav-item nav-link">Layanan</a>
        </div>

        <!-- Logo Tengah -->
        <a href="index.html" class="navbar-brand bg-primary py-2 px-4 mx-3 d-none d-lg-block">
            <h1 class="text-white">Photozone</h1>
        </a>

        <!-- Kanan -->
        <div class="navbar-nav me-auto py-0">
            <a href="#ulasan" class="nav-item nav-link">Ulasan</a>
            <a href="#kontak" class="nav-item nav-link">Kontak</a>
        </div>

        <!-- Dropdown Pages Paling Kanan -->
        <div class="navbar-nav ms-auto py-0">
            <div class="nav-item dropdown">
                <a href="<?= base_url('login'); ?>" class="nav-item nav-link">Login</a>
            </div>
        </div>
    </div>
</nav>
<!-- Navbar End -->



    <!-- Header Start -->
    <div class="container-fluid hero-header bg-light py-5 mb-5" id="beranda">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <p class="text-primary text-uppercase mb-2 animated slideInDown">Welcome To Photozone</p>
                    <h1 class="display-4 mb-3 animated slideInDown">Studio Foto Profesional</h1>
                    <p class="animated slideInDown mt-4">
                        Dari sesi prewedding hingga potret keluarga, kami siap menangkap momen terbaikmu dengan sentuhan profesional. 
                        Setiap foto bukan sekadar gambar - tapi kenangan yang diceritakan lewat cahaya, warna, dan ekspresi.
                    </p>                
                </div>
                <div class="col-lg-6 animated fadeIn">
                    <div class="row g-3">
                        <div class="col-6 text-end">
                            <img class="img-fluid bg-white p-3 w-100 mb-3" src="<?= base_url('assets'); ?>/img/b1.jpg" alt="">
                        </div>
                        <div class="col-6">
                            <img class="img-fluid bg-white p-3 w-100" src="<?= base_url('assets'); ?>/img/b2.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->

    <!-- About Start -->
    <div class="container-xxl py-5" id="tentang">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="row g-3 img-twice position-relative h-100">
                        <div class="col-6">
                            <img class="img-fluid bg-light p-3" src="<?= base_url('assets'); ?>/img/about.jpeg" alt="">
                        </div>
                        <div class="col-6 align-self-end">
                            <img class="img-fluid bg-light p-3" src="<?= base_url('assets'); ?>/img/about_04.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="h-100">
                    <p class="text-primary text-uppercase mb-2">Tentang Kami</p>
                    <h1 class="display-6 mb-4">Kami Mengabadikan Cerita di Setiap Jepretan</h1>
                    <p>Photozone hadir untuk menangkap momen berharga Anda dengan sentuhan profesional. Dari potret pribadi hingga sesi keluarga, kami percaya setiap foto punya kisah yang layak diabadikan dengan sempurna.</p>
                    <p>Didukung oleh tim fotografer berpengalaman dan peralatan modern, kami memastikan setiap hasil foto memiliki kualitas terbaik - penuh warna, emosi, dan karakter.</p>
                    <div class="row g-2 mb-4">
                        <div class="col-sm-6">
                            <i class="fa fa-check text-primary me-3"></i>Fotografer Profesional
                        </div>
                        <div class="col-sm-6">
                            <i class="fa fa-check text-primary me-3"></i>Kualitas Premium
                        </div>
                        <div class="col-sm-6">
                            <i class="fa fa-check text-primary me-3"></i>Pemesanan Online Mudah
                        </div>
                        <div class="col-sm-6">
                            <i class="fa fa-check text-primary me-3"></i>Layanan di Studio
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5" href="">Lihat Lokasi Kami</a>
                </div>
            </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Service Start -->
<div class="container-xxl bg-light py-5 my-5" id="layanan">
    <div class="container py-5">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <p class="text-primary text-uppercase mb-2">Paket Layanan Kami</p>
            <h1 class="display-6 mb-4">Abadikan Momen Terbaikmu</h1>
        </div>
        <div class="row g-3">
            <?php if (!empty($paket)) : ?>
                <?php foreach ($paket as $key => $p) : ?>
                    <div class="col-lg-3 col-md-6 <?= ($key % 2 != 0) ? 'pt-lg-5' : '' ?> wow fadeInUp" data-wow-delay="<?= 0.1 + ($key * 0.2) ?>s">
                        <div class="service-item d-flex flex-column bg-white p-3 pb-0">
                            <div class="position-relative">
                                <img class="img-fluid" src="<?= base_url('assets/paket/' . $p['foto']); ?>" alt="">
                                <div class="service-overlay">
                                    <a 
    href="javascript:void(0);" 
    class="btn btn-lg-square btn-outline-light rounded-circle btn-detail" 
    data-id="<?= $p['id']; ?>"
    data-nama="<?= esc(ucwords($p['nama_paket'])) ?>">
    <i class="fa fa-eye text-primary" title="detail layanan"></i>
</a>


                                </div>
                            </div>
                            <div class="text-center p-4">
                                <h4><?= esc(ucwords($p['nama_paket'])) ?></h4>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="text-center">
                    <p>Belum ada data paket layanan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Service End -->

<!-- Modal Detail Paket -->
<div class="modal fade" id="modalDetailPaket" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-3">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold text-white" id="modalDetailLabel">Detail Paket</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body bg-light">
        <div class="container">
          <div class="row" id="detailPaketContainer"></div>
        </div>
      </div>
      <div class="modal-footer bg-white d-flex justify-content-start">
        <button type="button" class="btn btn-primary px-4 rounded-2" data-bs-dismiss="modal">
          <i class="bi bi-arrow-left-circle me-1"></i> Kembali
        </button>
      </div>
    </div>
  </div>
</div>


    <!-- Testimonial Start -->
    <div class="container-xxl py-5" id="ulasan">
        <div class="container position-relative">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <h1 class="display-6 mb-0">Ulasan Pelanggan</h1>
            </div>

            <!-- Carousel Wrapper -->
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">

                <!-- Testimonial Item -->
                <?php foreach ($ulasan as $u): ?>
                <div class="testimonial-item bg-white p-4 rounded shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <h5 class="mb-2"><?= esc($u['username']) ?></h5>
                            <div class="d-flex align-items-center text-warning small">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa fa-star<?= ($i <= $u['rating']) ? '' : '-o' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <small class="text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></small>
                    </div>
                    <p class="mt-3 text-secondary"><?= esc($u['ulasan']) ?></p>
                </div>
            <?php endforeach; ?>
            </div>

            <!-- Carousel Navigation -->
            <div class="owl-nav position-absolute top-50 start-0 end-0 d-flex justify-content-between px-3">
                <button type="button" class="btn btn-outline-primary rounded-circle prev"><i class="fa fa-chevron-left"></i></button>
                <button type="button" class="btn btn-outline-primary rounded-circle next"><i class="fa fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <!-- Review Form Start -->
    <div class="container-xxl py-5" id="ulasan">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="text-primary text-uppercase mb-4">Berikan Ulasan Anda</p>
            </div>

            <div class="row g-0 justify-content-center">
                <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.1s">
                    <form action="<?= base_url('ulasan/store') ?>" method="post" id="reviewForm">
                        <div class="row g-3">
                            
                            <!-- Rating -->
                            <div class="col-12 text-center">
                                <label class="form-label d-block mb-2">Rating</label>
                                <div class="rating">
                                    <input type="radio" name="rating" id="star5" value="5"><label for="star5"><i class="fa fa-star"></i></label>
                                    <input type="radio" name="rating" id="star4" value="4"><label for="star4"><i class="fa fa-star"></i></label>
                                    <input type="radio" name="rating" id="star3" value="3"><label for="star3"><i class="fa fa-star"></i></label>
                                    <input type="radio" name="rating" id="star2" value="2"><label for="star2"><i class="fa fa-star"></i></label>
                                    <input type="radio" name="rating" id="star1" value="1"><label for="star1"><i class="fa fa-star"></i></label>
                                </div>
                            </div>

                            <!-- Ulasan -->
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Tulis ulasan Anda..." name="ulasan" style="height: 200px" required></textarea>
                                    <label for="message">Masukan Ulasan Anda</label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-12 text-center">
                                <button class="btn btn-primary py-3 px-5" type="submit">Kirim Ulasan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Review Form End -->

    <!-- Footer Start -->
    <div class="container-fluid footer position-relative bg-dark text-white-50 mt-5 py-5 px-4 px-lg-5 wow fadeIn" id="kontak" data-wow-delay="0.1s">
        <div class="row g-5 py-5">
            <!-- Kolom Kiri -->
            <div class="col-lg-6 pe-lg-5">
                <a href="index.html" class="navbar-brand">
                    <h1 class="display-5 text-primary">Photozone</h1>
                </a>
                <p>Photozone adalah studio foto profesional yang siap mengabadikan setiap momen berharga Anda. Dari sesi potret pribadi, prewedding, hingga acara wisuda. Kami memastikan setiap bidikan penuh makna dan keindahan.</p>
                <p><i class="fa fa-map-marker-alt me-2"></i>Jl. Patriot No.25, Dukuh, Kota Pekalongan, 51146</p>
                <p><i class="fa fa-phone-alt me-2"></i>+012 345 67890</p>
                <p><i class="fa fa-envelope me-2"></i>info@example.com</p>
                <div class="d-flex justify-content-start mt-4">
                    <a class="btn btn-square btn-outline-primary rounded-circle me-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-square btn-outline-primary rounded-circle me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-square btn-outline-primary rounded-circle me-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-square btn-outline-primary rounded-circle me-2" href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Kolom Kanan (Ganti jadi Google Maps) -->
            <div class="col-lg-6 ps-lg-5">
                <h4 class="text-light mb-4">Lokasi Kami</h4>
                <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.1286809437124!2d109.66011428885497!3d-6.875182!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7025d80e03b5e9%3A0x3be4e1ed9ecee65c!2sInstitut%20Widya%20Pratama!5e0!3m2!1sid!2sid!4v1761807802361!5m2!1sid!2sid"
                        width="100%"
                        height="350"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid bg-dark text-white border-top border-secondary px-0">
        <div class="d-flex flex-column flex-md-row justify-content-center">
            <div class="py-4 px-5 text-center text-md-start">
                <p class="mb-0">&copy; <a class="text-primary" href="#">2025 Studio Photozone</a>. All Rights Reserved.</p>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>
   
<!-- Taruh di atas semua script custom -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
/* ========== STYLE CARD DALAM MODAL ========== */
.card {
  border: none;
  border-radius: 10px;
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  background-color: #fff;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
}

.card-img-top {
  height: 400px;
  object-fit: contain; /* ⬅️ sebelumnya cover */
  padding-top: 20px;
}   


.card-title {
  font-size: 1.2rem;
  font-weight: bold;
  color: #333;
}

.card-text {
  color: #555;
}

/* Tombol footer (optional) */
.card-footer .btn {
  font-size: 1rem;
  font-weight: bold;
  background-color: var(--bs-primary);
  border: none;
  color: white;
  padding: 10px 15px;
  transition: background-color 0.3s ease;
}

.card-footer .btn:hover {
  background-color: #333;
}

/* Modal effect biar smooth */
.modal-content {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.modal-content:hover {
  transform: translateY(-3px);
}
</style>

    <script>
    const isLoggedIn = <?= session()->get('logged_in') ? 'true' : 'false'; ?>;
    const loginUrl = "<?= base_url('login'); ?>";

    // Paket Detail
    $(document).ready(function () {
        $('.btn-detail').on('click', function () {
            if (!isLoggedIn) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Login Dulu!',
                    text: 'Kamu harus login untuk melihat detail paket.',
                    confirmButtonText: 'Oke'
                }).then(() => {
                    window.location.href = loginUrl;
                });
                return;
            }

            const paketId = $(this).data('id');
            const namaPaket = $(this).data('nama');
            $('#modalDetailLabel').text('Detail Paket ' + namaPaket);
            $('#detailPaketContainer').html('<div class="text-center py-5 w-100"><div class="spinner-border text-primary"></div></div>');

            $.ajax({
                url: '<?= base_url('paket/detail'); ?>/' + paketId,
                method: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (res.length > 0) {
                        let html = '';
                        res.forEach(d => {
                            html += `
                            <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card shadow-sm h-100">
                                <img src="<?= base_url('assets/paket/'); ?>${d.foto}" class="card-img-top" alt="${d.tipe_paket}">
                                <div class="card-body">
                                <h5 class="card-title text-center text-uppercase text-dark">${d.tipe_paket}</h5>
                                <hr>
                                <p class="card-text text-danger fw-bold" style="font-size: 20px;">Rp. ${parseInt(d.harga).toLocaleString()}</p>
                                <p class="card-text">${d.deskripsi}</p>
                                </div>
                                <div class="card-footer text-center bg-white">
                                <a href="<?= base_url('pemesanan'); ?>?detail_paket_id=${d.id}&nama_paket=${encodeURIComponent(namaPaket)}&tipe_paket=${encodeURIComponent(d.tipe_paket)}&harga=${d.harga}&foto=${encodeURIComponent(d.foto)}" 
                                    class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-bag-check"></i> Pesan Sekarang
                                </a>
                                </div>
                            </div>
                            </div>`;
                        });
                        $('#detailPaketContainer').html(html);
                    } else {
                        $('#detailPaketContainer').html('<div class="text-center text-muted py-5">Belum ada detail untuk paket ini.</div>');
                    }
                    $('#modalDetailPaket').modal('show');
                },
                error: function () {
                    $('#detailPaketContainer').html('<div class="text-center text-danger py-5">Gagal memuat data paket.</div>');
                }
            });
        });
    });

    // Form Review
    $('#reviewForm').on('submit', function(e){
        if (!isLoggedIn) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Login Dulu!',
                text: 'Kamu harus login untuk mengirim ulasan.',
                confirmButtonText: 'Oke'
            }).then(() => {
                window.location.href = loginUrl;
            });
            return;
        }
    });
    </script>

<!-- Owl Carousel JS Init -->
<script>
    $(document).ready(function(){
        var owl = $(".testimonial-carousel");
        owl.owlCarousel({
            items: 1,
            margin: 30,
            loop: true,
            autoplay: true,
            autoplayTimeout: 5000,
            smartSpeed: 800,
            dots: false,
        });

        // Custom nav buttons
        $('.next').click(function() {
            owl.trigger('next.owl.carousel');
        });
        $('.prev').click(function() {
            owl.trigger('prev.owl.carousel');
        });
    });
</script>

<!-- <script>
    document.getElementById('reviewForm').addEventListener('submit', function(e){
    if (!isLoggedIn) {
        e.preventDefault();
        window.location.href = loginUrl;
        return;
    }

}); -->

</script>
<!-- (Opsional) JS Simulasi Kirim -->
<!-- <script>
document.getElementById('reviewForm').addEventListener('submit', function(e){
    e.preventDefault();
    alert('kamu harus login untuk mengirim ulasan.');
    this.reset();
});
</script> -->

<script>
    const isLoggedIn = <?= session()->get('logged_in') ? 'true' : 'false'; ?>;
    const loginUrl = "<?= base_url('login'); ?>";
</script>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/wow/wow.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/easing/easing.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/waypoints/waypoints.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/counterup/counterup.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="<?= base_url('assets'); ?>/lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="<?= base_url('assets'); ?>/js/main.js"></script>
</body>

</html>