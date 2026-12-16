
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
    /* ==============================
       HEADER DASHBOARD
    ============================== */
    .dashboard-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 20px 24px;
        margin-bottom: 22px;
        border-radius: 14px;

        background: rgba(0, 0, 0, 0.58);
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.18);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .dashboard-title {
        color: #ffffff !important;
        font-size: 23px;
        font-weight: 750;
        letter-spacing: -0.4px;
        margin-bottom: 7px;
        text-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
    }

    .dashboard-subtitle {
        color: #e5e5e5 !important;
        font-size: 13px;
    }

    .dashboard-username {
        color: #ffffff !important;
        font-weight: 700;
    }

    .dashboard-role {
        color: #ffffff !important;
        background: #404040 !important;
        border: 1px solid rgba(255,255,255,.25);
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 11px;
    }

    /* ==============================
       KARTU STATISTIK
    ============================== */
    .kpi-card {
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .12) !important;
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

    .kpi-label {
        color: #737373;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .kpi-value {
        color: #171717;
        font-size: 26px;
        font-weight: 750;
    }

    .kpi-description {
        color: #737373;
        font-size: 12px;
    }

    /* ==============================
       KARTU KONTEN
    ============================== */
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 13px;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .09);
        overflow: hidden;
    }

    .dashboard-card .card-body {
        padding: 20px;
    }

    .dashboard-card-title {
        color: #171717;
        font-size: 15px;
        font-weight: 750;
    }

    /* ==============================
       TABEL
    ============================== */
    .dashboard-card .table {
        margin-bottom: 0;
    }

    .dashboard-card .table thead th {
        background: #f5f5f5;
        color: #525252;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 11px;
        border-bottom: 1px solid #e5e5e5;
        white-space: nowrap;
    }

    .dashboard-card .table tbody td {
        color: #404040;
        font-size: 12px;
        padding: 12px 11px;
        vertical-align: middle;
    }

    .dashboard-card .table tbody tr:last-child td {
        border-bottom: none;
    }

    /* ==============================
       TOMBOL
    ============================== */
    .dashboard-action {
        font-size: 12px;
        font-weight: 600;
        border-radius: 7px;
        padding: 8px 13px;
    }

    .dashboard-link {
        color: #2563eb;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
    }

    .dashboard-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .shortcut-btn {
        background: #f5f5f5;
        color: #262626;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        padding: 7px 12px;
        transition: .2s ease;
    }

    .shortcut-btn:hover {
        background: #262626;
        color: #ffffff;
        border-color: #262626;
    }

    /* ==============================
       RESPONSIVE
    ============================== */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 17px;
        }

        .dashboard-title {
            font-size: 20px;
        }

        .dashboard-card .card-body {
            padding: 15px;
        }

        .kpi-value {
            font-size: 23px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-header {
            padding: 15px;
        }

        .dashboard-header .dashboard-actions {
            width: 100%;
        }

        .dashboard-header .dashboard-actions a {
            flex: 1;
            text-align: center;
        }
    }
</style>

<!-- HEADER DASHBOARD -->
<div class="dashboard-header">
    <div>
        <h5 class="dashboard-title">Dashboard</h5>

        <div class="dashboard-subtitle">
            Selamat datang kembali,
            <span class="dashboard-username">
                <?= esc($namaUser) ?>
            </span>

            <span class="badge dashboard-role ms-1">
                <?= esc($peran ?: 'user') ?>
            </span>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 dashboard-actions">
        <?php if (in_array($peran, ['kasir', 'admin'], true)): ?>
            <a href="<?= base_url('penjualan/baru') ?>"
               class="btn btn-light dashboard-action">
                + Transaksi Baru
            </a>
        <?php endif; ?>

        <?php if (in_array($peran, ['staf_gudang', 'admin'], true)): ?>
            <a href="<?= base_url('stok/opname') ?>"
               class="btn btn-outline-light dashboard-action">
                Stok Opname
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- NOTIFIKASI -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<!-- KARTU STATISTIK -->
<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-accent-blue h-100">
            <div class="card-body">
                <div class="kpi-label">Total Produk</div>
                <div class="kpi-value mt-2">
                    <?= number_format($totalProduk, 0, ',', '.') ?>
                </div>
                <div class="kpi-description mt-1">
                    Item terdaftar di katalog
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-accent-emerald h-100">
            <div class="card-body">
                <div class="kpi-label">Penjualan Hari Ini</div>
                <div class="kpi-value mt-2">
                    Rp <?= number_format($totalPenjualanHariIni, 0, ',', '.') ?>
                </div>
                <div class="kpi-description mt-1">
                    Akumulasi transaksi berjalan
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-accent-amber h-100">
            <div class="card-body">
                <div class="kpi-label">Jumlah Transaksi</div>
                <div class="kpi-value mt-2">
                    <?= number_format($jumlahTransaksi, 0, ',', '.') ?>
                </div>
                <div class="kpi-description mt-1">
                    Nota tercatat di sistem
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card kpi-accent-rose h-100">
            <div class="card-body">
                <div class="kpi-label">Stok Menipis</div>
                <div class="kpi-value mt-2 text-danger">
                    <?= number_format($stokMenipis, 0, ',', '.') ?>
                </div>
                <div class="kpi-description mt-1">
                    Perlu restok / pengecekan
                </div>
            </div>
        </div>
    </div>

</div>

<!-- KONTEN UTAMA -->
<div class="row g-3 align-items-start">

    <!-- TRANSAKSI TERBARU -->
    <div class="col-lg-7">
        <div class="card dashboard-card h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="dashboard-card-title mb-0">
                        Transaksi Terbaru
                    </h6>

                    <?php if (in_array($peran, ['admin', 'kasir', 'owner'], true)): ?>
                        <a href="<?= base_url('penjualan') ?>"
                           class="dashboard-link">
                            Lihat semua
                        </a>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table id="tabelDashboardTransaksi"
                           class="table table-sm table-hover align-middle">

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
                                    <td class="fw-semibold">
                                        <code>
                                            <?= esc($trx['kode_transaksi'] ?? $trx['no_faktur'] ?? $trx['id'] ?? '-') ?>
                                        </code>
                                    </td>

                                    <td class="text-muted">
                                        <?= esc($trx['tanggal'] ?? $trx['dibuat_pada'] ?? '-') ?>
                                    </td>

                                    <td class="text-end fw-semibold">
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
                                    <td colspan="4" class="text-center text-muted py-4">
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

    <!-- STOK MENIPIS DAN PINTASAN -->
    <div class="col-lg-5">

        <!-- PERHATIAN STOK -->
        <div class="card dashboard-card mb-3">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="dashboard-card-title mb-0">
                        Perlu Perhatian Stok
                    </h6>

                    <?php if (in_array($peran, ['admin', 'staf_gudang'], true)): ?>
                        <a href="<?= base_url('produk') ?>"
                           class="dashboard-link">
                            Kelola produk
                        </a>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table id="tabelDashboardStok"
                           class="table table-sm table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Sisa Stok</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($produkMenipisList as $item): ?>
                                <tr>
                                    <td class="fw-semibold">
                                        <?= esc($item['nama_produk'] ?? $item['nama'] ?? '-') ?>
                                    </td>

                                    <td class="text-end">
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle">
                                            <?= esc($item['stok'] ?? 0) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($produkMenipisList)): ?>
                                <tr data-empty-row="1">
                                    <td colspan="2" class="text-center text-muted py-4">
                                        Tidak ada produk dengan stok menipis.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        <!-- PINTASAN MODUL -->
        <div class="card dashboard-card">
            <div class="card-body">

                <h6 class="dashboard-card-title mb-3">
                    Pintasan Modul
                </h6>

                <div class="d-flex flex-wrap gap-2">

                    <?php if ($peran === 'admin'): ?>
                        <a href="<?= base_url('produk') ?>" class="btn shortcut-btn">Produk</a>
                        <a href="<?= base_url('pembelian') ?>" class="btn shortcut-btn">Pembelian</a>
                        <a href="<?= base_url('stok/riwayat') ?>" class="btn shortcut-btn">Riwayat Stok</a>
                        <a href="<?= base_url('laporan') ?>" class="btn shortcut-btn">Laporan</a>

                    <?php elseif ($peran === 'kasir'): ?>
                        <a href="<?= base_url('penjualan/baru') ?>" class="btn shortcut-btn">Kasir POS</a>
                        <a href="<?= base_url('penjualan') ?>" class="btn shortcut-btn">Riwayat Penjualan</a>
                        <a href="<?= base_url('pelanggan') ?>" class="btn shortcut-btn">Pelanggan</a>

                    <?php elseif ($peran === 'staf_gudang'): ?>
                        <a href="<?= base_url('pembelian') ?>" class="btn shortcut-btn">Pembelian</a>
                        <a href="<?= base_url('stok/opname') ?>" class="btn shortcut-btn">Stok Opname</a>
                        <a href="<?= base_url('stok/riwayat') ?>" class="btn shortcut-btn">Riwayat Stok</a>

                    <?php else: ?>
                        <a href="<?= base_url('laporan') ?>" class="btn shortcut-btn">Laporan</a>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
