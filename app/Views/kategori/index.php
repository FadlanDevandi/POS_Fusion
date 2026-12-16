<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Data Kategori Produk</h5>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="row g-3 align-items-start">
    <!-- Kolom Kiri: Form Tambah Kategori -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Tambah Kategori</h6>
                <form action="<?= base_url('kategori/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small">Nama Kategori</label>
                        <input type="text" name="nama" class="form-control form-control-sm" value="<?= old('nama') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control form-control-sm"><?= old('deskripsi') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 btn-sm">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Pencarian & Daftar Kategori -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-7 col-lg-6">
                        <div class="input-group input-group-sm">
                            <input type="text"
                                   class="form-control"
                                   placeholder="Cari data..."
                                   data-table-search="#tabelKategori"
                                   aria-label="Cari data kategori">
                            <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                            <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold mb-3">Daftar Kategori</h6>

                <div class="table-responsive">
                    <table id="tabelKategori" class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th class="text-end" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($kategori as $row): ?>
                                <tr>
                                    <td class="small text-muted"><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                                    <td class="small text-muted"><?= esc($row['deskripsi'] ?? '-') ?></td>
                                    <td class="text-end">
                                        <button type="button"
                                                class="btn btn-outline-secondary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editKategori<?= (int) $row['id'] ?>">
                                            Edit
                                        </button>
                                        <form action="<?= base_url('kategori/delete/' . (int) $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($kategori)): ?>
                                <tr data-empty-row="1">
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data kategori.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<?php foreach ($kategori as $row): ?>
    <div class="modal fade" id="editKategori<?= (int) $row['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="<?= base_url('kategori/update/' . (int) $row['id']) ?>" method="post" class="modal-content">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Kategori</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small">Nama Kategori</label>
                        <input type="text" name="nama" class="form-control form-control-sm" value="<?= esc($row['nama']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control form-control-sm"><?= esc($row['deskripsi'] ?? '') ?></textarea>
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