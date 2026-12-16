<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$listPembelian = $pembelian ?? $daftar_pembelian ?? [];
$totalNominalSelesai = 0.0;
$jumlahSelesai = 0;

foreach ($listPembelian as $pb) {
    $st = strtolower((string) ($pb['status'] ?? 'selesai'));
    $nom = (float) ($pb['total'] ?? $pb['total_akhir'] ?? 0);
    if ($st === 'selesai') {
        $totalNominalSelesai += $nom;
        $jumlahSelesai++;
    }
}
?>

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Daftar Transaksi Pembelian</h5>
        <div class="text-muted small">Kelola pengadaan barang masuk dari pemasok dan pantau status transaksi</div>
    </div>
    <a href="<?= base_url('pembelian/baru') ?>" class="btn btn-dark btn-sm px-3">
        + Pembelian Baru
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<!-- Ringkasan Pembelian -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-md-4">
        <div class="card">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Total Transaksi</div>
                <div class="fs-5 fw-bold mt-1"><?= number_format(count($listPembelian), 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="card">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Transaksi Selesai</div>
                <div class="fs-5 fw-bold text-success mt-1"><?= number_format($jumlahSelesai, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 col-md-4">
        <div class="card">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Total Nominal (Selesai)</div>
                <div class="fs-5 fw-bold mt-1">Rp <?= number_format($totalNominalSelesai, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Kartu Tabel Pembelian -->
<div class="card">
    <div class="card-body">
        <div class="row g-2 justify-content-between align-items-center mb-3">
            <div class="col-md-6 col-lg-4">
                <div class="input-group input-group-sm">
                    <input type="text"
                           class="form-control"
                           placeholder="Cari faktur, pemasok, petugas..."
                           data-table-search="#tabelPembelian"
                           aria-label="Cari pembelian">
                    <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                    <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelPembelian" class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th>No. Faktur / Kode</th>
                        <th>Tanggal</th>
                        <th>Pemasok</th>
                        <th>Petugas</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($listPembelian as $row): ?>
                        <?php
                        $kode = $row['no_faktur'] ?? $row['kode_pembelian'] ?? $row['kode'] ?? ('#' . ($row['id'] ?? ''));
                        $tgl = $row['tanggal_pembelian'] ?? $row['tanggal'] ?? $row['created_at'] ?? '-';
                        $pemasok = $row['nama_pemasok'] ?? $row['pemasok'] ?? '-';
                        $petugas = $row['nama_petugas'] ?? $row['nama_lengkap'] ?? '-';
                        $total = (float) ($row['total'] ?? $row['total_akhir'] ?? 0);
                        $status = strtolower((string) ($row['status'] ?? 'selesai'));
                        $badgeClass = $status === 'selesai'
                            ? 'bg-success-subtle text-success border border-success-subtle'
                            : ($status === 'batal'
                                ? 'bg-danger-subtle text-danger border border-danger-subtle'
                                : 'bg-secondary-subtle text-secondary border border-secondary-subtle');
                        ?>
                        <tr>
                            <td class="small text-muted"><?= $no++ ?></td>
                            <td class="small fw-semibold"><code><?= esc($kode) ?></code></td>
                            <td class="small"><?= esc($tgl) ?></td>
                            <td class="small"><?= esc($pemasok) ?></td>
                            <td class="small text-muted"><?= esc($petugas) ?></td>
                            <td class="text-end small fw-semibold">Rp <?= number_format($total, 0, ',', '.') ?></td>
                            <td>
                                <span class="badge <?= $badgeClass ?>"><?= esc($status) ?></span>
                            </td>
                            <td class="text-end">
                                <a href="<?= base_url('pembelian/detail/' . (int) ($row['id'] ?? 0)) ?>" class="btn btn-outline-dark btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($listPembelian)): ?>
                        <tr data-empty-row="1">
                            <td colspan="8" class="text-center text-muted py-4">Belum ada transaksi pembelian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>