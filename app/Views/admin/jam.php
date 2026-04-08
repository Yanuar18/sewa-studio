<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<style>
  .card-wrapper { padding: 20px; padding-top: 90px; }
  .card { margin: 20px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
  .card-body { padding: 25px; }
  @media (max-width: 768px) {
    .card-wrapper { padding: 10px; }
    .card { margin: 10px; }
  }
</style>

<div class="col-12 card-wrapper">
  <div class="card">
    <div class="card-body">

      <!-- Header -->
      <div class="row align-items-center mb-4 px-2">
        <div class="col-12 col-md-4 mb-2 mb-md-0">
          <h4 class="card-title mb-0 fw-bold">Data Jam Layanan</h4>
        </div>

        <div class="col-12 col-sm-6 col-md-4 mb-2 mb-md-0">
          <input id="search-input" class="form-control" type="search" placeholder="Cari jam...">
        </div>

        <div class="col-12 col-sm-6 col-md-4 text-md-end">
          <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="table-responsive text-center">
        <table class="table mb-0 text-nowrap align-middle">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Jam Layanan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($jam as $j): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td class="dari_jam"><?= esc($j['dari_jam']) ?> - <?= esc($j['sampai_jam']) ?></td>
                <td class="sampai_jam" style="display: none;"><?= esc($j['sampai_jam']) ?></td>
                <td>
                  <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $j['id'] ?>">
                    <i class="bi bi-pencil-square"></i>
                  </button>

                  <form action="<?= base_url('jam/delete/'.$j['id']) ?>" method="post" style="display:inline-block">
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="modalEdit<?= $j['id'] ?>" tabindex="-1" aria-labelledby="modalEditLabel<?= $j['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-md">
                  <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                      <h5 class="modal-title text-white" id="modalEditLabel<?= $j['id'] ?>">Edit Jam</h5>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?= base_url('jam/update/'.$j['id']) ?>" method="post">
                      <?= csrf_field() ?>
                      <div class="modal-body text-start">
                        <div class="mb-3">
                          <label class="form-label">Dari Jam</label>
                          <input type="time" name="dari_jam" value="<?= esc($j['dari_jam']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Sampai Jam</label>
                          <input type="time" name="sampai_jam" value="<?= esc($j['sampai_jam']) ?>" class="form-control" required>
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
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white" id="modalTambahLabel">Tambah Jam</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('jam/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body text-start">
          <div class="mb-3">
            <label class="form-label">Dari Jam</label>
            <input type="time" name="dari_jam" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Sampai Jam</label>
            <input type="time" name="sampai_jam" class="form-control" required>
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

<!-- Script -->
<script>
document.getElementById('search-input').addEventListener('keyup', function() {
  const val = this.value.toLowerCase();
  document.querySelectorAll('.table tbody tr').forEach(row => {
    const dari = row.querySelector('.dari_jam')?.textContent.toLowerCase() || '';
    const sampai = row.querySelector('.sampai_jam')?.textContent.toLowerCase() || '';
    row.style.display = (dari.includes(val) || sampai.includes(val)) ? '' : 'none';
  });
});

function confirmDelete(btn) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data jam ini akan dihapus!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then(result => {
    if (result.isConfirmed) btn.closest('form').submit();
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
