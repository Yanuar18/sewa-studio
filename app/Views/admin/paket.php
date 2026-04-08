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
          <h4 class="card-title mb-0 fw-bold">Data Paket</h4>
        </div>

        <!-- Search -->
        <div class="col-12 col-sm-6 col-md-4 mb-2 mb-md-0">
          <form>
            <input id="search-input" class="form-control w-100" type="search" placeholder="Cari nama paket" aria-label="Search">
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
              <th>Nama Paket</th>
              <th>Foto</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($paket as $p): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td class="nama_paket"><?= esc($p['nama_paket']) ?></td>
                <td>
                  <?php if($p['foto']): ?>
                    <img src="<?= base_url('assets/paket/'.$p['foto']) ?>" alt="<?= esc($p['nama_paket']) ?>" width="60" class="rounded">
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td>
                  <!-- Tombol Edit -->
                  <button type="button" class="btn btn-warning btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEdit<?= $p['id'] ?>">
                    <i class="bi bi-pencil-square"></i>
                  </button>

                  <!-- Tombol Hapus -->
                  <form action="<?= base_url('paket/delete/'.$p['id']) ?>" method="post" style="display:inline-block">
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>

              <!-- MODAL EDIT -->
              <div class="modal fade" id="modalEdit<?= $p['id'] ?>" tabindex="-1" aria-labelledby="modalEditLabel<?= $p['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-md">
                  <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                      <h5 class="modal-title text-white" id="modalEditLabel<?= $p['id'] ?>">Edit Paket</h5>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?= base_url('paket/update/'.$p['id']) ?>" method="post" enctype="multipart/form-data">
                      <?= csrf_field() ?>
                      <div class="modal-body text-start">
                        <div class="row">
                          <div class="col-md-12 mb-3">
                            <label class="form-label">Nama Paket</label>
                            <input type="text" name="nama_paket" value="<?= esc($p['nama_paket']) ?>" class="form-control" required>
                          </div>
                          <div class="col-md-12 mb-3">
                            <label class="form-label">Foto (optional)</label>
                            <input type="file" name="foto" class="form-control">
                            <?php if($p['foto']): ?>
                              <small class="text-muted">File saat ini: <?= esc($p['foto']) ?></small>
                            <?php endif; ?>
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
        <h5 class="modal-title text-white" id="modalTambahLabel">Tambah Paket</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="post" action="<?= base_url('paket/store') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body text-start">
          <div class="row">
            <div class="col-md-12 mb-3">
              <label class="form-label">Nama Paket</label>
              <input type="text" name="nama_paket" class="form-control" required>
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Foto</label>
              <input type="file" name="foto" class="form-control" required>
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
    const nama = row.querySelector('.nama_paket')?.textContent.toLowerCase() || '';
    row.style.display = nama.includes(searchValue) ? '' : 'none';
  });
});

function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data paket ini akan dihapus!",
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
