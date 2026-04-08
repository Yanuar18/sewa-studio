<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registrasi Photozone Studio</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="<?= base_url('admin'); ?>/./assets/css/styles.min.css" />
  <!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden text-bg-light min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="#" class="text-nowrap logo-img text-center d-block py-3 w-100">
                    <h1>Photozone Studio</h1>
                </a>
                <p class="text-center">Silahkan Daftar Terlebih Dahulu</p>
                 <!-- Flash message -->
                <?php if (session()->getFlashdata('error')): ?>
                  <div class="alert alert-danger">
                      <?= session()->getFlashdata('error') ?>
                  </div>
                <?php endif; ?>
                <form action="<?= base_url('register/proses'); ?>" method="post">
                  <div class="mb-3">
                    <label for="exampleInputtext1" class="form-label">Username</label>
                    <input type="text" class="form-control" id="exampleInputtext1" aria-describedby="textHelp"
                    name="username" placeholder="Masukkan username" required value="<?= old('username') ?>">
                  </div>
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                    name="email" placeholder="Masukkan email" required value="<?= old('email') ?>">
                  </div>
                  <div class="mb-3">
                    <label for="exampleInputNohp1" class="form-label">No Handphone</label>
                    <input type="tel" class="form-control" id="exampleInputNohp1" aria-describedby="nohpHelp"
                    name="no_hp" placeholder="Masukkan no Handphone" required value="<?= old('no_hp') ?>">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1"
                    id="password" name="password" placeholder="Buat password" required>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <a class="text-primary fw-bold" href="<?= base_url('login'); ?>"><i class="bi bi-arrow-left-circle me-2"></i>Kembali</a>
                    <!-- <a class="text-primary fw-bold" href="#">Forgot Password?</a> -->
                  </div>
                  <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">
                    Daftar
                  </button>
                  <div class="d-flex align-items-center justify-content-center">
                    <p class="fs-4 mb-0 fw-bold">Sudah punya akun?</p>
                    <a class="text-primary fw-bold ms-2" href="<?= base_url('login'); ?>">Login</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="<?= base_url('admin'); ?>/./assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="<?= base_url('admin'); ?>/./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>