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
          <h4 class="card-title mb-0 fw-bold">Data Transaksi</h4>
        </div>

        <div class="col-12 col-sm-6 col-md-4 mb-2 mb-md-0">
          <input id="search-input" class="form-control" type="search" placeholder="Cari ID / Username">
        </div>
      </div>

      <div class="table-responsive text-center">
        <table class="table mb-0 text-nowrap align-middle">
          <thead class="table-light">
            <tr>
              <th>ID Transaksi</th>
              <th>ID Pemesanan</th>
              <th>Customer</th>
              <th>Tanggal Bayar</th>
              <th>Nominal</th>
              <th>Bukti Pembayaran</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=1; foreach($transaksi as $t): ?>
            <tr>
              <td class="id"><?= esc($t['id']) ?></td>
              <td class="p_id"><?= esc($t['pemesanan_id']) ?></td>
              <td class="username"><?= esc($t['username']) ?></td>
              <td><?= esc($t['tgl_bayar']) ?></td>
              <td>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
              <td>
                <?php if($t['bukti_pembayaran']): ?>
                  <a href="<?= base_url('assets/bukti_pembayaran/'.$t['bukti_pembayaran']) ?>" target="_blank">
                    Lihat
                  </a>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
            </tr>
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
  const rows = document.querySelectorAll('.table tbody tr');

  rows.forEach(row => {
    const id = row.querySelector('.id')?.textContent.toLowerCase() || '';
    const p_id = row.querySelector('.p_id')?.textContent.toLowerCase() || '';
    const username = row.querySelector('.username')?.textContent.toLowerCase() || '';

    if (id.includes(filter) || p_id.includes(filter) || username.includes(filter)) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
});
</script>


<?= $this->endSection() ?>
