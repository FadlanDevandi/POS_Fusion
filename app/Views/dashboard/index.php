<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$peran = (string) session()->get('peran');
$namaUser = (string) (session()->get('nama_lengkap') ?: session()->get('nama_pengguna') ?: 'Pengguna');

$totalProduk = (int) ($totalProduk ?? $jumlahProduk ?? 0);
$stokMenipis = (int) ($stokMenipis ?? $jumlahStokMenipis ?? 0);
$totalPenjualanHariIni = (float) ($totalPenjualanHariIni ?? $omzetHariIni ?? 0);
$jumlahTransaksi = (int) ($jumlahTransaksi ?? $totalTransaksi ?? 0);

$produkMenipisList = $produkMenipisList ?? $stokRendah ?? [];
$transaksiTerbaru = $transaksiTerbaru ?? $penjualanTerbaru ?? [];
?>

<style>
    .kpi-card {
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07) !important;
    }
    .kpi-accent-amber {
        border-left: 4px solid #f59e0b !important;
    }
    .kpi-accent-blue {
        border-left: 4px solid #0284c7 !important;
    }
    .kpi-accent-emerald {
        border-left: 4px solid #059669 !important;
    }
    .kpi-accent-rose {
        border-left: 4px solid #e11d48 !important;
    }
</style>

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="fw-bold mb-1">Dashboard</h5>
        <div class="text-muted small">
            Selamat datang kembali, <span class="fw-semibold text-dark"><?= esc($namaUser) ?></span>
            <span class="badge bg-dark ms-1"><?= esc($peran ?: 'user') ?></span>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <?php if (in_array($peran, ['kasir', 'admin'], true)): ?>
            <a href="<?= base_url('penjualan/baru') ?>" class="btn btn-dark btn-sm px-3">
                + Transaksi Baru
            </a>
        <?php endif; ?>
        <?php if (in_array($peran, ['staf_gudang', 'admin'], true)): ?>
            <a href="<?= base_url('stok/opname') ?>" class="btn btn-outline-secondary btn-sm px-3">
                Stok Opname
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<!-- Baris Kartu Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-accent-blue h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Total Produk</div>
                <div class="fs-4 fw-bold mt-1"><?= number_format($totalProduk, 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Item terdaftar di katalog</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-accent-emerald h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Penjualan Hari Ini</div>
                <div class="fs-4 fw-bold mt-1">Rp <?= number_format($totalPenjualanHariIni, 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Akumulasi transaksi berjalan</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-accent-amber h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Jumlah Transaksi</div>
                <div class="fs-4 fw-bold mt-1"><?= number_format($jumlahTransaksi, 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Nota tercatat di sistem</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-accent-rose h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Stok Menipis</div>
                <div class="fs-4 fw-bold mt-1 text-danger"><?= number_format($stokMenipis, 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Perlu restok / pengecekan</div>
            </div>
        </div>
    </div>
</div>

<!-- Konten Utama Dua Kolom -->
<div class="row g-3 align-items-start">
    <!-- Kolom Kiri: Transaksi Terbaru -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Transaksi Terbaru</h6>
                    <?php if (in_array($peran, ['admin', 'kasir', 'owner'], true)): ?>
                        <a href="<?= base_url('penjualan') ?>" class="small text-decoration-none fw-semibold">Lihat semua</a>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table id="tabelDashboardTransaksi" class="table table-sm table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode / No.</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transaksiTerbaru as $trx): ?>
                                <tr>
                                    <td class="fw-semibold small">
                                        <code><?= esc($trx['kode_transaksi'] ?? $trx['no_faktur'] ?? $trx['id'] ?? '-') ?></code>
                                    </td>
                                    <td class="small text-muted"><?= esc($trx['tanggal'] ?? $trx['dibuat_pada'] ?? '-') ?></td>
                                    <td class="text-end small fw-semibold">
                                        Rp <?= number_format((float) ($trx['total'] ?? $trx['total_bayar'] ?? 0), 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <?= esc($trx['status'] ?? 'selesai') ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($transaksiTerbaru)): ?>
                                <tr data-empty-row="1">
                                    <td colspan="4" class="text-center text-muted py-4 small">
                                        Belum ada data transaksi terbaru untuk ditampilkan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Produk Stok Menipis & Pintasan -->
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Perlu Perhatian Stok</h6>
                    <?php if (in_array($peran, ['admin', 'staf_gudang'], true)): ?>
                        <a href="<?= base_url('produk') ?>" class="small text-decoration-none fw-semibold">Kelola produk</a>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table id="tabelDashboardStok" class="table table-sm table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Sisa Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produkMenipisList as $item): ?>
                                <tr>
                                    <td class="small fw-semibold"><?= esc($item['nama_produk'] ?? $item['nama'] ?? '-') ?></td>
                                    <td class="text-end">
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle">
                                            <?= esc($item['stok'] ?? 0) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($produkMenipisList)): ?>
                                <tr data-empty-row="1">
                                    <td colspan="2" class="text-center text-muted py-4 small">
                                        Tidak ada produk dengan stok menipis.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-2">Pintasan Modul</h6>
                <div class="d-flex flex-wrap gap-2">
                    <?php if ($peran === 'admin'): ?>
                        <a href="<?= base_url('produk') ?>" class="btn btn-light border btn-sm">Produk</a>
                        <a href="<?= base_url('pembelian') ?>" class="btn btn-light border btn-sm">Pembelian</a>
                        <a href="<?= base_url('stok/riwayat') ?>" class="btn btn-light border btn-sm">Riwayat Stok</a>
                        <a href="<?= base_url('laporan') ?>" class="btn btn-light border btn-sm">Laporan</a>
                    <?php elseif ($peran === 'kasir'): ?>
                        <a href="<?= base_url('penjualan/baru') ?>" class="btn btn-light border btn-sm">Kasir POS</a>
                        <a href="<?= base_url('penjualan') ?>" class="btn btn-light border btn-sm">Riwayat Penjualan</a>
                        <a href="<?= base_url('pelanggan') ?>" class="btn btn-light border btn-sm">Pelanggan</a>
                    <?php elseif ($peran === 'staf_gudang'): ?>
                        <a href="<?= base_url('pembelian') ?>" class="btn btn-light border btn-sm">Pembelian</a>
                        <a href="<?= base_url('stok/opname') ?>" class="btn btn-light border btn-sm">Stok Opname</a>
                        <a href="<?= base_url('stok/riwayat') ?>" class="btn btn-light border btn-sm">Riwayat Stok</a>
                    <?php else: ?>
                        <a href="<?= base_url('laporan') ?>" class="btn btn-light border btn-sm">Laporan</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>