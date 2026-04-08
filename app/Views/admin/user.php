<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<style>
  .card-wrapper {
    padding: 20px;
    padding-top: 90px;
  }

  .card {
    margin: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  }

  .card-body {
    padding: 25px;
  }

  @media (max-width: 768px) {
    .card-wrapper {
      padding: 10px;
    }

    .card {
      margin: 10px;
    }
  }
</style>

<div class="col-12 card-wrapper">
  <div class="card">
    <div class="card-body">
      
      <!-- Header Bar -->
      <div class="row align-items-center mb-4 px-2">
        <!-- Judul -->
        <div class="col-12 col-md-4 mb-2 mb-md-0">
          <h4 class="card-title mb-0 fw-bold">Data User</h4>
        </div>

        <!-- Search -->
        <div class="col-12 col-sm-6 col-md-4 mb-2 mb-md-0">
          <form>
            <input id="search-input" class="form-control w-100" type="search" placeholder="Cari username / email" aria-label="Search">
          </form>
        </div>

        <!-- Tombol Tambah -->
        <div class="col-12 col-sm-6 col-md-4 text-md-end">
          <button type="button" class="btn btn-primary w-100" 
          data-bs-toggle="modal" 
          data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah
          </button> 
        </div>
      </div>
      <!-- End Header Bar -->

      <div class="table-responsive text-center">
        <table class="table mb-0 text-nowrap align-middle">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Email</th>
              <th>No Handphone</th>
              <th>Role</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($users as $u): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td class="username"><?= esc($u['username']) ?></td>
                    <td class="email"><?= esc($u['email']) ?></td>
                    <td><?= esc($u['no_hp']) ?></td>
                    <td><?= esc(ucfirst($u['role'])) ?></td>
                    <td>
                      <!-- Tombol Edit -->
                      <button 
                        type="button" 
                        class="btn btn-warning btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEdit<?= $u['id'] ?>">
                        <i class="bi bi-pencil-square"></i>
                      </button>

                      <!-- Tombol Hapus -->
                      <form action="<?= base_url('user/delete/'.$u['id']) ?>" method="post" style="display:inline-block">
                        <?= csrf_field() ?>
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                  <!-- MODAL EDIT -->
                  <div class="modal fade" id="modalEdit<?= $u['id'] ?>" tabindex="-1" aria-labelledby="modalEditLabel<?= $u['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-md">
                      <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                          <h5 class="modal-title text-white" id="modalEditLabel<?= $u['id'] ?>">Edit User</h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="<?= base_url('user/update/'.$u['id']) ?>" method="post">
                          <?= csrf_field() ?>
                          <div class="modal-body text-start">
                            <div class="row">
                              <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" value="<?= esc($u['username']) ?>" class="form-control" required>
                              </div>
                              <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="<?= esc($u['email']) ?>" class="form-control" required>
                              </div>
                              <div class="col-md-6 mb-3">
                                <label class="form-label">No HP</label>
                                <input type="tel" name="no_hp" value="<?= esc($u['no_hp']) ?>" class="form-control" required>
                              </div>
                              <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <small class="text-muted d-block">(kosongkan jika tidak diubah)</small>
                                <input type="password" name="password" class="form-control">
                              </div>
                              <div class="col-md-12 mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-control" required>
                                  <option value="">Pilih Role</option>
                                  <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                  <option value="pelanggan" <?= $u['role'] == 'pelanggan' ? 'selected' : '' ?>>Pelanggan</option>
                                </select>
                              </div>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning text-white">Update</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                  <!-- END MODAL EDIT -->
                  <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white" id="modalTambahLabel">Tambah User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="post" action="<?= base_url('user/store') ?>">
        <?= csrf_field() ?>
        <div class="modal-body text-start">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">No HP</label>
              <input type="tel" name="no_hp" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Role</label>
              <select name="role" class="form-control" required>
                <option value="" hidden selected>Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="pelanggan">Pelanggan</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- END MODAL TAMBAH -->

<!-- SEARCH & ALERT SCRIPT -->
<script>
document.getElementById('search-input').addEventListener('keyup', function() {
  const searchValue = this.value.toLowerCase();
  const rows = document.querySelectorAll('.table tbody tr');

  rows.forEach(row => {
    const username = row.querySelector('.username')?.textContent.toLowerCase() || '';
    const email = row.querySelector('.email')?.textContent.toLowerCase() || '';
    row.style.display = (username.includes(searchValue) || email.includes(searchValue)) ? '' : 'none';
  });
});

function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data user ini akan dihapus!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) button.closest('form').submit();
  });
}
</script>

<?php if (session()->getFlashdata('success')): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil!',
  text: '<?= session()->getFlashdata('success') ?>',
  showConfirmButton: false,
  timer: 3000,
  position: 'top-end',
  toast: true,
});
</script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal!',
  text: '<?= session()->getFlashdata('error') ?>',
  showConfirmButton: false,
  timer: 3000,
  position: 'top-end',
  toast: true,
});
</script>
<?php endif; ?>

<?= $this->endSection() ?>