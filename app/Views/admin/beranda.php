<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Ringkasan Cards -->
    <div class="row">
        <?php foreach($ringkasan as $r): ?>
        <div class="col-md-4 mb-4">
            <div class="card bg-<?= $r['color'] ?> text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <!-- ICON NYA DI SINI -->
                            <i class="<?= $r['icon'] ?>" style="font-size: 2.5rem;"></i>
                        </div>
                        <div>
                            <h6 class="text-white-50 mb-1"><?= $r['title'] ?></h6>
                            <h3 class="mb-0 text-white"><?= $r['subtitle'] ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Transaksi Terbaru</h5>
                    
                    <?php if($transaksi): ?>
                        <div class="table-responsive text-center">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID Transaksi</th>
                                        <th>Customer</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Total</th>
                                        <th>Bukti Bayar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <span class="badge bg-info"><?= esc($transaksi['transaksi_id']) ?></span>
                                        </td>
                                        <td><?= esc($transaksi['username']) ?></td>
                                        <td>
                                            <?php if($transaksi['tgl_bayar']): ?>
                                                <?= date('d/m/Y', strtotime($transaksi['tgl_bayar'])) ?>
                                            <?php else: ?>
                                                <span class="text-muted">Belum bayar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold text-success">
                                            Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?>
                                        </td>
                                        <td>
                                            <?php if($transaksi['bukti_pembayaran']): ?>
                                                <a href="<?= base_url('assets/bukti_pembayaran/' . $transaksi['bukti_pembayaran']) ?>" 
                                                   target="_blank" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="ti ti-eye"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="<?= base_url('data_transaksi') ?>" class="btn btn-outline-primary">
                                Lihat Semua Transaksi <i class="ti ti-arrow-right"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="ti ti-info-circle" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="mt-3 text-muted">Belum ada transaksi</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>