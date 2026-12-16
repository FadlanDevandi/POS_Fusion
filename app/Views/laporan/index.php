<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$tglAwal = (string) ($tanggal_awal ?? date('Y-m-01'));
$tglAkhir = (string) ($tanggal_akhir ?? date('Y-m-d'));

$totPenjualan = (float) ($total_penjualan ?? 0);
$totDiskon = (float) ($total_diskon ?? 0);
$jmlSelesai = (int) ($jumlah_selesai ?? 0);
$jmlBatal = (int) ($jumlah_batal ?? 0);
$totHpp = (float) ($total_hpp ?? 0);
$labaKotor = (float) ($estimasi_laba_kotor ?? ($totPenjualan - $totHpp));
$totPembelian = (float) ($total_pembelian ?? 0);
$asetStok = (float) ($nilai_stok ?? 0);

$listPenjualan = $daftar_penjualan ?? [];
$listPembelian = $daftar_pembelian ?? [];
$listStokMenipis = $stok_menipis ?? [];
?>

<style>
    .lap-card-emerald { border-top: 3px solid #059669 !important; }
    .lap-card-sky { border-top: 3px solid #0284c7 !important; }
    .lap-card-amber { border-top: 3px solid #d97706 !important; }
    .lap-card-slate { border-top: 3px solid #0f172a !important; }
</style>

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Laporan Owner &amp; Rekapitulasi</h5>
        <div class="text-muted small">
            Periode: <strong class="text-dark"><?= esc($tglAwal) ?></strong> s/d <strong class="text-dark"><?= esc($tglAkhir) ?></strong>
        </div>
    </div>
    <div class="d-flex gap-2 no-print">
        <button type="button" class="btn btn-dark btn-sm px-3" onclick="window.print()">Cetak Laporan</button>
    </div>
</div>

<!-- Kartu Filter Tanggal -->
<div class="card mb-3 no-print">
    <div class="card-body py-3">
        <form action="<?= base_url('laporan') ?>" method="get" class="row g-2 align-items-end">
            <div class="col-sm-6 col-md-4">
                <label class="form-label small fw-semibold mb-1">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" class="form-control form-control-sm" value="<?= esc($tglAwal) ?>">
            </div>
            <div class="col-sm-6 col-md-4">
                <label class="form-label small fw-semibold mb-1">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control form-control-sm" value="<?= esc($tglAkhir) ?>">
            </div>
            <div class="col-sm-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm flex-grow-1">Tampilkan</button>
                <a href="<?= base_url('laporan') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Angka Utama -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="card lap-card-emerald h-100">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Total Penjualan (Selesai)</div>
                <div class="fs-5 fw-bold mt-1">Rp <?= number_format($totPenjualan, 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">
                    Selesai: <strong><?= $jmlSelesai ?></strong> &middot; Batal: <strong><?= $jmlBatal ?></strong>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card lap-card-sky h-100">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Estimasi Laba Kotor</div>
                <div class="fs-5 fw-bold mt-1 <?= $labaKotor < 0 ? 'text-danger' : '' ?>">
                    Rp <?= number_format($labaKotor, 0, ',', '.') ?>
                </div>
                <div class="small text-muted mt-1">
                    HPP: Rp <?= number_format($totHpp, 0, ',', '.') ?> &middot; Diskon: Rp <?= number_format($totDiskon, 0, ',', '.') ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card lap-card-amber h-100">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Total Pembelian</div>
                <div class="fs-5 fw-bold mt-1">Rp <?= number_format($totPembelian, 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Transaksi selesai pada periode</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card lap-card-slate h-100">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Nilai Aset Stok Saat Ini</div>
                <div class="fs-5 fw-bold mt-1">Rp <?= number_format($asetStok, 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Stok menipis: <strong><?= count($listStokMenipis) ?></strong> produk</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel 1: Transaksi Penjualan -->
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0">Riwayat Penjualan</h6>
            <div class="col-12 col-md-5 col-lg-4 no-print">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Cari kode, kasir, pelanggan..." data-table-search="#tabelLaporanPenjualan">
                    <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                    <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelLaporanPenjualan" class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th class="text-end">Total Akhir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($listPenjualan as $pj): ?>
                        <?php $st = (string) ($pj['status'] ?? 'selesai'); ?>
                        <tr>
                            <td class="small text-muted"><?= $no++ ?></td>
                            <td class="small fw-semibold"><code><?= esc($pj['kode_transaksi'] ?? $pj['id'] ?? '-') ?></code></td>
                            <td class="small"><?= esc($pj['tanggal_penjualan'] ?? '-') ?></td>
                            <td class="small"><?= esc($pj['nama_kasir'] ?? '-') ?></td>
                            <td class="small text-muted"><?= esc($pj['nama_pelanggan'] ?? 'Umum') ?></td>
                            <td class="text-end small fw-semibold">Rp <?= number_format((float) ($pj['total_akhir'] ?? 0), 0, ',', '.') ?></td>
                            <td>
                                <span class="badge <?= $st === 'selesai' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                                    <?= esc($st) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($listPenjualan)): ?>
                        <tr data-empty-row="1">
                            <td colspan="7" class="text-center text-muted py-3">Belum ada transaksi penjualan pada rentang tanggal ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($listPenjualan)): ?>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end small">Total Penjualan Selesai</td>
                            <td class="text-end small">Rp <?= number_format($totPenjualan, 0, ',', '.') ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- Tabel 2: Transaksi Pembelian -->
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0">Riwayat Pembelian</h6>
            <div class="col-12 col-md-5 col-lg-4 no-print">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Cari faktur, pemasok, petugas..." data-table-search="#tabelLaporanPembelian">
                    <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                    <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelLaporanPembelian" class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Kode / Faktur</th>
                        <th>Tanggal</th>
                        <th>Pemasok</th>
                        <th>Petugas</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($listPembelian as $pb): ?>
                        <?php $stPb = (string) ($pb['status'] ?? 'selesai'); ?>
                        <tr>
                            <td class="small text-muted"><?= $no++ ?></td>
                            <td class="small fw-semibold"><code><?= esc($pb['kode_pembelian'] ?? $pb['no_faktur'] ?? $pb['id'] ?? '-') ?></code></td>
                            <td class="small"><?= esc($pb['tanggal_pembelian'] ?? '-') ?></td>
                            <td class="small"><?= esc($pb['nama_pemasok'] ?? '-') ?></td>
                            <td class="small text-muted"><?= esc($pb['nama_petugas'] ?? '-') ?></td>
                            <td class="text-end small fw-semibold">Rp <?= number_format((float) ($pb['total'] ?? 0), 0, ',', '.') ?></td>
                            <td>
                                <span class="badge <?= $stPb === 'selesai' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' ?>">
                                    <?= esc($stPb) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($listPembelian)): ?>
                        <tr data-empty-row="1">
                            <td colspan="7" class="text-center text-muted py-3">Belum ada transaksi pembelian pada rentang tanggal ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($listPembelian)): ?>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end small">Total Pembelian Selesai</td>
                            <td class="text-end small">Rp <?= number_format($totPembelian, 0, ',', '.') ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- Tabel 3: Produk Stok Menipis -->
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0">Produk Stok Menipis</h6>
            <div class="col-12 col-md-5 col-lg-4 no-print">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Cari nama produk atau kategori..." data-table-search="#tabelStokMenipis">
                    <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                    <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelStokMenipis" class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Stok Saat Ini</th>
                        <th class="text-end">Stok Minimum</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($listStokMenipis as $pr): ?>
                        <tr>
                            <td class="small text-muted"><?= $no++ ?></td>
                            <td class="small fw-semibold"><?= esc($pr['nama'] ?? $pr['nama_produk'] ?? '-') ?></td>
                            <td class="small text-muted"><?= esc($pr['nama_kategori'] ?? '-') ?></td>
                            <td class="text-end">
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle"><?= (int) ($pr['stok'] ?? 0) ?></span>
                            </td>
                            <td class="text-end small"><?= (int) ($pr['stok_minimum'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($listStokMenipis)): ?>
                        <tr data-empty-row="1">
                            <td colspan="5" class="text-center text-muted py-3">Semua stok produk berada di atas batas minimum.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>