<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Manajemen Pengguna</h5>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="row g-3 align-items-start">
    <!-- Kolom Kiri: Form Tambah Pengguna -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Tambah Pengguna</h6>
                <form action="<?= base_url('pengguna/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control form-control-sm" value="<?= old('nama_lengkap') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Nama Pengguna</label>
                        <input type="text" name="nama_pengguna" class="form-control form-control-sm" value="<?= old('nama_pengguna') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Kata Sandi</label>
                        <input type="password" name="kata_sandi" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Peran</label>
                        <select name="peran" class="form-select form-select-sm" required>
                            <option value="kasir" <?= old('peran') === 'kasir' ? 'selected' : '' ?>>Kasir</option>
                            <option value="staf_gudang" <?= old('peran') === 'staf_gudang' ? 'selected' : '' ?>>Staf Gudang</option>
                            <option value="owner" <?= old('peran') === 'owner' ? 'selected' : '' ?>>Owner</option>
                            <option value="admin" <?= old('peran') === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="aktif" id="akunAktifTambah" value="1" checked>
                        <label class="form-check-label small" for="akunAktifTambah">Akun Aktif</label>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 btn-sm">Simpan Pengguna</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Pencarian & Daftar Pengguna Sistem -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-7 col-lg-6">
                        <div class="input-group input-group-sm">
                            <input type="text"
                                   class="form-control"
                                   placeholder="Cari nama, username, atau peran..."
                                   data-table-search="#tabelPengguna"
                                   aria-label="Cari pengguna">
                            <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                            <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold mb-3">Daftar Pengguna Sistem</h6>

                <div class="table-responsive">
                    <table id="tabelPengguna" class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Peran</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pengguna as $row): ?>
                                <?php $isAktif = (int) ($row['aktif'] ?? 1) === 1; ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($row['nama_lengkap']) ?></td>
                                    <td><code><?= esc($row['nama_pengguna']) ?></code></td>
                                    <td><span class="badge bg-secondary"><?= esc($row['peran']) ?></span></td>
                                    <td>
                                        <span class="badge <?= $isAktif ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $isAktif ? 'Aktif' : 'Nonaktif' ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button"
                                                class="btn btn-outline-secondary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPengguna<?= (int) $row['id'] ?>">
                                            Edit
                                        </button>
                                        <form action="<?= base_url('pengguna/delete/' . (int) $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($pengguna)): ?>
                                <tr data-empty-row="1">
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada data pengguna.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Pengguna -->
<?php foreach ($pengguna as $row): ?>
    <div class="modal fade" id="editPengguna<?= (int) $row['id'] ?>" tabindex="-1" aria-labelledby="labelEditPengguna<?= (int) $row['id'] ?>">
        <div class="modal-dialog">
            <form action="<?= base_url('pengguna/update/' . (int) $row['id']) ?>" method="post" class="modal-content">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" id="labelEditPengguna<?= (int) $row['id'] ?>">Edit Pengguna</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control form-control-sm" value="<?= esc($row['nama_lengkap']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Nama Pengguna</label>
                        <input type="text" name="nama_pengguna" class="form-control form-control-sm" value="<?= esc($row['nama_pengguna']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Kata Sandi Baru <span class="text-muted">(kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="kata_sandi" class="form-control form-control-sm">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Peran</label>
                        <select name="peran" class="form-select form-select-sm" required>
                            <option value="kasir" <?= $row['peran'] === 'kasir' ? 'selected' : '' ?>>Kasir</option>
                            <option value="staf_gudang" <?= $row['peran'] === 'staf_gudang' ? 'selected' : '' ?>>Staf Gudang</option>
                            <option value="owner" <?= $row['peran'] === 'owner' ? 'selected' : '' ?>>Owner</option>
                            <option value="admin" <?= $row['peran'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="aktif" id="akunAktifEdit<?= (int) $row['id'] ?>" value="1" <?= ((int) ($row['aktif'] ?? 1) === 1) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="akunAktifEdit<?= (int) $row['id'] ?>">Akun Aktif</label>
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