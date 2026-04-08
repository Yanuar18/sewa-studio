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
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <h4 class="card-title mb-0 fw-bold">Data Pemesanan</h4>
                </div>
                <div class="col-12 col-sm-6 col-md-4 mb-2 mb-md-0">
                    <form>
                        <input id="search-input" class="form-control w-100" type="search" placeholder="Cari ID / Customer" aria-label="Search">
                    </form>
                </div>
            </div>
            <!-- End Header Bar -->

            <div class="table-responsive text-center">
                <table class="table mb-0 text-nowrap align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Pemesanan</th>
                            <th>Username</th>
                            <th>Tanggal Pesan</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($pemesanan as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="id"><?= esc($p['id']) ?></td>
                            <td class="nama"><?= esc($p['username']) ?></td>
                            <td><?= esc($p['tgl_pesan']) ?></td>
                            <td>Rp <?= number_format($p['total_harga'],0,',','.') ?></td>
                            <td>
                                <!-- Tombol Edit Status -->
                                <button type="button" class="btn btn-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditStatus<?= $p['id'] ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <form action="<?= base_url('data_pemesanan/delete/'.$p['id']) ?>" method="post" style="display:inline-block">
                                    <?= csrf_field() ?>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- MODAL EDIT STATUS DETAIL -->
                        <div class="modal fade" id="modalEditStatus<?= $p['id'] ?>" tabindex="-1" aria-labelledby="modalEditStatusLabel<?= $p['id'] ?>" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header bg-info text-white">
                                        <h5 class="modal-title text-white" id="modalEditStatusLabel<?= $p['id'] ?>">Edit Status Pemesanan</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="<?= base_url('data_pemesanan/updateStatus/'.$p['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-body">
                                            <div class="row g-3 text-start">
                                                <?php foreach($p['detail'] as $d): ?>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Nama Paket</label>
                                                        <input type="text" class="form-control" value="<?= esc($d['nama_paket']) ?>" readonly>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Tipe Paket</label>
                                                        <input type="text" class="form-control" value="<?= esc($d['tipe_paket']) ?>" readonly>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Jam</label>
                                                        <input type="text" class="form-control" value="<?= esc($d['dari_jam'].' - '.$d['sampai_jam']) ?>" readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Tanggal Pemotretan</label>
                                                        <input type="date" name="tgl_pemotretan[<?= $d['id'] ?>]" class="form-control" value="<?= esc($d['tgl_pemotretan']) ?>" readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Status Proses</label>
                                                        <select name="status_proses[<?= $d['id'] ?>]" class="form-select">
                                                            <option value="diproses" <?= $d['status_proses']=='diproses'?'selected':'' ?>>diproses</option>
                                                            <option value="disetujui" <?= $d['status_proses']=='disetujui'?'selected':'' ?>>disetujui</option>
                                                            <option value="ditolak" <?= $d['status_proses']=='ditolak'?'selected':'' ?>>ditolak</option>
                                                            <option value="selesai" <?= $d['status_proses']=='selesai'?'selected':'' ?>>selesai</option>
                                                        </select>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-info text-white">Update</button>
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

<script>
document.getElementById('search-input').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('table tbody tr');

    rows.forEach(row => {
        const id = row.querySelector('.id').textContent.toLowerCase();
        const nama = row.querySelector('.nama').textContent.toLowerCase();
        row.style.display = (id.includes(filter) || nama.includes(filter)) ? '' : 'none';
    });
});

function confirmDelete(btn) {
    Swal.fire({
        title: 'Yakin ingin hapus?',
        text: 'Data pemesanan dan transaksi terkait akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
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
