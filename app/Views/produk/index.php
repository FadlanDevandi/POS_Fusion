
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$produkList = $produk ?? [];
$kategoriList = $kategori ?? [];
$ambangMenipis = 5;

$totalProduk = count($produkList);
$totalMenipis = 0;
$totalHabis = 0;

foreach ($produkList as $item) {
    $stokVal = (int) ($item['stok'] ?? 0);

    if ($stokVal <= 0) {
        $totalHabis++;
    } elseif ($stokVal <= $ambangMenipis) {
        $totalMenipis++;
    }
}
?>

<style>
    .stok-row-menipis {
        background-color: rgba(245, 158, 11, 0.06);
    }

    .stok-row-habis {
        background-color: rgba(225, 29, 72, 0.05);
    }
</style>

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Data Produk</h5>
        <div class="text-muted small">Kelola katalog barang, harga jual, dan pemantauan stok</div>
    </div>

    <button type="button" class="btn btn-dark btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
        + Tambah Produk
    </button>
</div>

<!-- Notifikasi -->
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

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger py-2 small">
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <div><?= esc($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Ringkasan Stok -->
<div class="row g-3 mb-3">
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Total Produk</div>
                <div class="fs-5 fw-bold mt-1"><?= number_format($totalProduk, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>

    <div class="col-sm-4">
        <div class="card">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Stok Menipis (&le; <?= $ambangMenipis ?>)</div>
                <div class="fs-5 fw-bold text-warning-emphasis mt-1"><?= number_format($totalMenipis, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>

    <div class="col-sm-4">
        <div class="card">
            <div class="card-body py-3">
                <div class="text-muted small fw-semibold">Stok Habis</div>
                <div class="fs-5 fw-bold text-danger mt-1"><?= number_format($totalHabis, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Produk -->
<div class="card">
    <div class="card-body">

        <div class="row g-2 mb-3">
            <div class="col-md-7 col-lg-5">
                <div class="input-group input-group-sm">
                    <input type="text"
                           class="form-control"
                           placeholder="Cari kode, nama produk, atau kategori..."
                           data-table-search="#tabelProduk"
                           aria-label="Cari produk">

                    <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                    <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelProduk" class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-center">Stok &amp; Status</th>
                        <th class="text-end" style="width: 145px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    <?php foreach ($produkList as $row): ?>
                        <?php
                        $stok = (int) ($row['stok'] ?? 0);
                        $isHabis = $stok <= 0;
                        $isMenipis = !$isHabis && $stok <= $ambangMenipis;
                        $rowClass = $isHabis ? 'stok-row-habis' : ($isMenipis ? 'stok-row-menipis' : '');
                        ?>

                        <tr class="<?= $rowClass ?>">
                            <td class="small text-muted"><?= $no++ ?></td>

                            <td class="small">
                                <code><?= esc($row['kode_produk'] ?? $row['kode'] ?? '-') ?></code>
                            </td>

                            <td class="fw-semibold small">
                                <?= esc($row['nama'] ?? $row['nama_produk'] ?? '-') ?>
                            </td>

                            <td class="small text-muted">
                                <?= esc($row['nama_kategori'] ?? $row['kategori'] ?? '-') ?>
                            </td>

                            <td class="text-end small">
                                Rp <?= number_format((float) ($row['harga_beli'] ?? 0), 0, ',', '.') ?>
                            </td>

                            <td class="text-end small fw-semibold">
                                Rp <?= number_format((float) ($row['harga_jual'] ?? $row['harga'] ?? 0), 0, ',', '.') ?>
                            </td>

                            <td class="text-center">
                                <?php if ($isHabis): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        Habis (<?= $stok ?>)
                                    </span>
                                <?php elseif ($isMenipis): ?>
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle">
                                        Menipis (<?= $stok ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        Aman (<?= $stok ?>)
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="text-end">
                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editProduk<?= (int) $row['id'] ?>">
                                    Edit
                                </button>

                                <form action="<?= base_url('produk/delete/' . (int) $row['id']) ?>"
                                      method="post"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus produk ini?')">

                                    <?= csrf_field() ?>

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($produkList)): ?>
                        <tr data-empty-row="1">
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data produk.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-labelledby="labelTambahProduk">
    <div class="modal-dialog">
        <form action="<?= base_url('produk/store') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>

            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="labelTambahProduk">Tambah Produk</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">

                <div class="mb-2">
                    <label class="form-label small">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control form-control-sm" value="<?= old('kode_produk') ?>" required>
                </div>

                <div class="mb-2">
                    <label class="form-label small">Nama Produk</label>
                    <input type="text" name="nama" class="form-control form-control-sm" value="<?= old('nama') ?>" required>
                </div>

                <div class="mb-2">
                    <label class="form-label small">Kategori</label>
                    <select name="kategori_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Kategori --</option>

                        <?php foreach ($kategoriList as $kat): ?>
                            <option value="<?= (int) $kat['id'] ?>" <?= (string) old('kategori_id') === (string) $kat['id'] ? 'selected' : '' ?>>
                                <?= esc($kat['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control form-control-sm" value="<?= old('harga_beli', 0) ?>" min="0" required>
                    </div>

                    <div class="col-6">
                        <label class="form-label small">Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control form-control-sm" value="<?= old('harga_jual', 0) ?>" min="0" required>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label small">Stok Awal</label>
                    <input type="number" name="stok" class="form-control form-control-sm" value="<?= old('stok', 0) ?>" min="0" required>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Stok Minimum</label>
                        <input type="number" name="stok_minimum" class="form-control form-control-sm" value="<?= old('stok_minimum', 5) ?>" min="0" required>
                    </div>

                    <div class="col-6">
                        <label class="form-label small">Satuan</label>
                        <input type="text" name="satuan" class="form-control form-control-sm" value="<?= old('satuan', 'pcs') ?>" required>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-dark btn-sm">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Produk -->
<?php foreach ($produkList as $row): ?>
    <div class="modal fade" id="editProduk<?= (int) $row['id'] ?>" tabindex="-1" aria-labelledby="labelEditProduk<?= (int) $row['id'] ?>">
        <div class="modal-dialog">
            <form action="<?= base_url('produk/update/' . (int) $row['id']) ?>" method="post" class="modal-content">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="labelEditProduk<?= (int) $row['id'] ?>">Edit Produk</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <label class="form-label small">Kode Produk</label>
                        <input type="text" name="kode_produk" class="form-control form-control-sm" value="<?= esc($row['kode_produk'] ?? $row['kode'] ?? '') ?>" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small">Nama Produk</label>
                        <input type="text" name="nama" class="form-control form-control-sm" value="<?= esc($row['nama'] ?? $row['nama_produk'] ?? '') ?>" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small">Kategori</label>
                        <select name="kategori_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kategori --</option>

                            <?php foreach ($kategoriList as $kat): ?>
                                <option value="<?= (int) $kat['id'] ?>" <?= (int) ($row['kategori_id'] ?? 0) === (int) $kat['id'] ? 'selected' : '' ?>>
                                    <?= esc($kat['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Harga Beli</label>
                            <input type="number" name="harga_beli" class="form-control form-control-sm" value="<?= esc($row['harga_beli'] ?? 0) ?>" min="0" required>
                        </div>

                        <div class="col-6">
                            <label class="form-label small">Harga Jual</label>
                            <input type="number" name="harga_jual" class="form-control form-control-sm" value="<?= esc($row['harga_jual'] ?? $row['harga'] ?? 0) ?>" min="0" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small">Stok</label>
                        <input type="number" name="stok" class="form-control form-control-sm" value="<?= esc($row['stok'] ?? 0) ?>" min="0" required>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Stok Minimum</label>
                            <input type="number" name="stok_minimum" class="form-control form-control-sm" value="<?= esc($row['stok_minimum'] ?? 5) ?>" min="0" required>
                        </div>

                        <div class="col-6">
                            <label class="form-label small">Satuan</label>
                            <input type="text" name="satuan" class="form-control form-control-sm" value="<?= esc($row['satuan'] ?? 'pcs') ?>" required>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<?= $this->endSection() ?>
