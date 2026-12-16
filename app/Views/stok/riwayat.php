<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Riwayat Stok</h5>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-md-6 col-lg-5">
                <div class="input-group input-group-sm">
                    <input type="text"
                           class="form-control"
                           placeholder="Cari produk, jenis mutasi, atau keterangan..."
                           data-table-search="#tabelRiwayatStok"
                           aria-label="Cari riwayat stok">
                    <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                    <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                </div>
            </div>
        </div>

        <h6 class="fw-bold mb-3">Log Mutasi & Perubahan Stok</h6>

        <div class="table-responsive">
            <table id="tabelRiwayatStok" class="table table-sm table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Tanggal / Waktu</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th class="text-end">Perubahan</th>
                        <th class="text-end">Stok Akhir</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach (($riwayat ?? $riwayatStok ?? []) as $row): ?>
                        <?php
                        $perubahan = (int) ($row['perubahan'] ?? $row['jumlah'] ?? $row['qty'] ?? 0);
                        $jenis = (string) ($row['jenis'] ?? $row['tipe'] ?? 'mutasi');
                        ?>
                        <tr>
                            <td class="small text-muted"><?= $no++ ?></td>
                            <td class="small"><?= esc($row['tanggal'] ?? $row['dibuat_pada'] ?? '-') ?></td>
                            <td class="fw-semibold small"><?= esc($row['nama_produk'] ?? $row['produk_nama'] ?? '-') ?></td>
                            <td>
                                <span class="badge bg-secondary"><?= esc($jenis) ?></span>
                            </td>
                            <td class="text-end small fw-semibold <?= $perubahan > 0 ? 'text-success' : ($perubahan < 0 ? 'text-danger' : 'text-muted') ?>">
                                <?= ($perubahan > 0 ? '+' : '') . $perubahan ?>
                            </td>
                            <td class="text-end small"><?= esc($row['stok_sesudah'] ?? $row['stok_akhir'] ?? '-') ?></td>
                            <td class="small text-muted"><?= esc($row['keterangan'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($riwayat) && empty($riwayatStok)): ?>
                        <tr data-empty-row="1">
                            <td colspan="7" class="text-center text-muted py-3">Belum ada data riwayat stok.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>