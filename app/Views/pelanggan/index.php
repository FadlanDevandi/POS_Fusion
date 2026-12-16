<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Data Pelanggan</h5>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="row g-3 align-items-start">
    <!-- Kolom Kiri: Form Tambah Pelanggan -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Tambah Pelanggan</h6>
                <form action="<?= base_url('pelanggan/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small">Nama Pelanggan</label>
                        <input type="text" name="nama" class="form-control form-control-sm" value="<?= old('nama') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">No. Telepon</label>
                        <input type="text" name="telepon" class="form-control form-control-sm" value="<?= old('telepon') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Alamat</label>
                        <textarea name="alamat" rows="3" class="form-control form-control-sm"><?= old('alamat') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 btn-sm">Simpan Pelanggan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Pencarian & Daftar Pelanggan -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-7 col-lg-6">
                        <div class="input-group input-group-sm">
                            <input type="text"
                                   class="form-control"
                                   placeholder="Cari nama, telepon, atau alamat..."
                                   data-table-search="#tabelPelanggan"
                                   aria-label="Cari pelanggan">
                            <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                            <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold mb-3">Daftar Pelanggan</h6>

                <div class="table-responsive">
                    <table id="tabelPelanggan" class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Pelanggan</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th class="text-end" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($pelanggan as $row): ?>
                                <tr>
                                    <td class="small text-muted"><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                                    <td class="small"><?= esc($row['telepon'] ?? '-') ?></td>
                                    <td class="small text-muted"><?= esc($row['alamat'] ?? '-') ?></td>
                                    <td class="text-end">
                                        <button type="button"
                                                class="btn btn-outline-secondary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPelanggan<?= (int) $row['id'] ?>">
                                            Edit
                                        </button>
                                        <form action="<?= base_url('pelanggan/delete/' . (int) $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($pelanggan)): ?>
                                <tr data-empty-row="1">
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada data pelanggan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<?php foreach ($pelanggan as $row): ?>
    <div class="modal fade" id="editPelanggan<?= (int) $row['id'] ?>" tabindex="-1" aria-labelledby="labelEditPelanggan<?= (int) $row['id'] ?>">
        <div class="modal-dialog">
            <form action="<?= base_url('pelanggan/update/' . (int) $row['id']) ?>" method="post" class="modal-content">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="labelEditPelanggan<?= (int) $row['id'] ?>">Edit Pelanggan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small">Nama Pelanggan</label>
                        <input type="text" name="nama" class="form-control form-control-sm" value="<?= esc($row['nama']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">No. Telepon</label>
                        <input type="text" name="telepon" class="form-control form-control-sm" value="<?= esc($row['telepon'] ?? '') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Alamat</label>
                        <textarea name="alamat" rows="3" class="form-control form-control-sm"><?= esc($row['alamat'] ?? '') ?></textarea>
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