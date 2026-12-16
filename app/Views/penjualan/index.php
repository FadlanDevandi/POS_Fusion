<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $peran = session()->get('peran'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><?= $peran === 'admin' ? 'Daftar Transaksi Penjualan' : 'Riwayat Penjualan Saya' ?></h5>
    <?php if ($peran === 'kasir'): ?>
        <a href="<?= base_url('penjualan/baru') ?>" class="btn btn-dark btn-sm">+ Transaksi Baru</a>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-2 justify-content-between align-items-center mb-3">
            <div class="col-md-5 col-lg-4">
                <div class="input-group input-group-sm">
                    <input type="text"
                           class="form-control"
                           placeholder="Cari data..."
                           data-table-search="#tabelPenjualan"
                           aria-label="Cari data">
                    <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                    <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="tabelPenjualan" class="table table-sm table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th class="text-end">Total Akhir</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($penjualan as $row): ?>
                        <tr>
                            <td><code><?= esc($row['no_faktur']) ?></code></td>
                            <td class="small"><?= esc($row['tanggal_penjualan']) ?></td>
                            <td class="small"><?= esc($row['nama_kasir']) ?></td>
                            <td class="small"><?= esc($row['nama_pelanggan'] ?: 'Umum') ?></td>
                            <td class="text-end fw-semibold">Rp <?= number_format((float) $row['total_akhir'], 0, ',', '.') ?></td>
                            <td class="small"><?= esc($row['metode_pembayaran']) ?></td>
                            <td>
                                <span class="badge <?= $row['status'] === 'selesai' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= esc($row['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= base_url('penjualan/struk/' . $row['id']) ?>" target="_blank" class="btn btn-outline-dark btn-sm">Struk</a>
                                <?php if ($peran === 'admin' && $row['status'] === 'selesai'): ?>
                                    <form action="<?= base_url('penjualan/batal/' . $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Batalkan transaksi ini dan kembalikan stok?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($penjualan)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-3">Belum ada transaksi penjualan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>