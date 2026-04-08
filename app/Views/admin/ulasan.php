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
          <h4 class="card-title mb-0 fw-bold">Data Ulasan</h4>
        </div>

        <div class="col-12 col-sm-6 col-md-4 mb-2 mb-md-0">
          <input id="search-input" class="form-control" type="search" placeholder="Cari Username">
        </div>

      </div>

      <!-- Table -->
      <div class="table-responsive text-center">
        <table class="table mb-0 text-nowrap align-middle">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Rating</th>
              <th>Ulasan</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($ulasan as $u): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td class="nama"><?= esc($u['username'] ?? 'Tidak diketahui') ?></td>
                <td>
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?php if ($i <= (int)$u['rating']): ?>
                      <i class="bi bi-star-fill text-warning"></i>
                    <?php else: ?>
                      <i class="bi bi-star text-secondary"></i>
                    <?php endif; ?>
                  <?php endfor; ?>
                </td>
                <td><?= esc($u['ulasan']) ?></td>
                <td><?= date('d-m-Y H:i', strtotime($u['created_at'])) ?></td>
                <td>
                  <form action="<?= base_url('ulasan/delete/'.$u['id']) ?>" method="post" style="display:inline-block">
                    <?= csrf_field() ?>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<!-- Script -->
<script>
document.getElementById('search-input').addEventListener('keyup', function() {
  const searchValue = this.value.toLowerCase();
  document.querySelectorAll('.table tbody tr').forEach(function(row) {
    const nama = row.querySelector('.nama')?.textContent.toLowerCase() || '';
    row.style.display = nama.includes(searchValue) ? '' : 'none';
  });
});

function confirmDelete(btn) {
  Swal.fire({
    title: 'Yakin ingin hapus?',
    text: "Data ulasan ini akan dihapus!",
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
