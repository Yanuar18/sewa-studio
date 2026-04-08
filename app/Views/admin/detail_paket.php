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
</style>

<div class="col-12 card-wrapper">
  <div class="card">
    <div class="card-body">

      <!-- Header Bar -->
      <div class="row align-items-center mb-4 px-2">
        <div class="col-12 col-md-4 mb-2 mb-md-0">
          <h4 class="card-title mb-0 fw-bold">Detail Paket</h4>
        </div>

        <div class="col-12 col-sm-6 col-md-4 mb-2 mb-md-0">
          <input id="search-input" class="form-control" type="search" placeholder="Cari tipe paket">
        </div>

        <div class="col-12 col-sm-6 col-md-4 text-md-end">
          <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah
          </button>
        </div>
      </div>

      <div class="table-responsive text-center">
        <table class="table mb-0 text-nowrap align-middle">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Nama Paket</th>
              <th>Tipe Paket</th>
              <th>Harga</th>
              <th>Foto</th>
              <th>Deskripsi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($detail_paket as $d): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($d['nama_paket']) ?></td>
                <td class="tipe_paket"><?= esc($d['tipe_paket']) ?></td>
                <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                <td>
                  <?php if($d['foto']): ?>
                    <img src="<?= base_url('assets/paket/'.$d['foto']) ?>" alt="" width="60" class="rounded">
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td><?= esc($d['deskripsi']) ?></td>
                <td>
                  <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $d['id'] ?>">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <form action="<?= base_url('detailpaket/delete/'.$d['id']) ?>" method="post" style="display:inline-block">
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>

              <!-- MODAL EDIT -->
              <div class="modal fade" id="modalEdit<?= $d['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-md">
                  <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                      <h5 class="modal-title text-white">Edit Detail Paket</h5>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?= base_url('detailpaket/update/'.$d['id']) ?>" method="post" enctype="multipart/form-data">
                      <?= csrf_field() ?>
                      <div class="modal-body text-start">
                        <div class="mb-3">
                          <label>Paket</label>
                          <select name="paket_id" class="form-control" required>
                            <option value="" hidden selected>Pilih Paket</option>
                            <?php foreach($paket as $p): ?>
                              <option value="<?= $p['id'] ?>" <?= $p['id']==$d['paket_id']?'selected':'' ?>>
                                <?= esc($p['nama_paket']) ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label>Tipe Paket</label>
                          <input type="text" name="tipe_paket" value="<?= esc($d['tipe_paket']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                          <label>Harga</label>
                          <input type="number" name="harga" value="<?= esc($d['harga']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                          <label>Deskripsi</label>
                          <textarea name="deskripsi" class="form-control" rows="3" required><?= esc($d['deskripsi']) ?></textarea>
                        </div>
                        <div class="mb-3">
                          <label>Foto (optional)</label>
                          <input type="file" name="foto" class="form-control">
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
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white">Tambah Detail Paket</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form method="post" action="<?= base_url('detailpaket/store') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body text-start">
          <div class="mb-3">
            <label>Paket</label>
            <select name="paket_id" class="form-control" required>
              <option value="" hidden selected>Pilih Paket</option>
              <?php foreach($paket as $p): ?>
                <option value="<?= $p['id'] ?>"><?= esc($p['nama_paket']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label>Tipe Paket</label>
            <input type="text" name="tipe_paket" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control" required>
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

<!-- SEARCH & ALERT SCRIPT -->
<script>
document.getElementById('search-input').addEventListener('keyup', function() {
  const searchValue = this.value.toLowerCase();
  const rows = document.querySelectorAll('.table tbody tr');
  rows.forEach(row => {
    const tipe = row.querySelector('.tipe_paket')?.textContent.toLowerCase() || '';
    row.style.display = tipe.includes(searchValue) ? '' : 'none';
  });
});

function confirmDelete(button) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data detail paket ini akan dihapus!",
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
