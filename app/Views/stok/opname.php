<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Stok Opname &amp; Penyesuaian Fisik</h5>
        <small class="text-muted">Isi kolom stok fisik hanya pada produk yang dihitung. Jika berbeda dari stok sistem, selisih otomatis dicatat.</small>
    </div>
    <a href="<?= base_url('stok/riwayat') ?>" class="btn btn-outline-secondary btn-sm">Lihat Riwayat Stok</a>
</div>

<form action="<?= base_url('stok/opname') ?>" method="post" onsubmit="return confirm('Simpan penyesuaian stok fisik ini?')">
    <?= csrf_field() ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok Sistem</th>
                            <th style="width: 140px;">Stok Fisik</th>
                            <th class="text-center">Selisih</th>
                            <th>Catatan Penyesuaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produk as $p): ?>
                            <tr class="baris-opname" data-sistem="<?= (int) $p['stok'] ?>">
                                <td><code><?= esc($p['kode_produk']) ?></code></td>
                                <td class="fw-semibold"><?= esc($p['nama']) ?></td>
                                <td class="small"><?= esc($p['nama_kategori'] ?: '-') ?></td>
                                <td class="text-center fw-bold"><?= (int) $p['stok'] ?> <small class="text-muted"><?= esc($p['satuan']) ?></small></td>
                                <td>
                                    <input type="number" name="stok_fisik[<?= $p['id'] ?>]" class="form-control form-control-sm input-fisik" min="0" placeholder="<?= (int) $p['stok'] ?>">
                                </td>
                                <td class="text-center selisih-tampil fw-semibold text-muted">0</td>
                                <td>
                                    <input type="text" name="catatan[<?= $p['id'] ?>]" class="form-control form-control-sm" placeholder="Contoh: Barang rusak / selisih hitung">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-dark">Simpan Hasil Stok Opname</button>
            </div>
        </div>
    </div>
</form>

<script>
document.querySelectorAll('.input-fisik').forEach((input) => {
    input.addEventListener('input', function () {
        const row = this.closest('.baris-opname');
        const sistem = parseInt(row.dataset.sistem, 10);
        const cell = row.querySelector('.selisih-tampil');

        if (this.value === '') {
            cell.textContent = '0';
            cell.className = 'text-center selisih-tampil fw-semibold text-muted';
            return;
        }

        const fisik = parseInt(this.value, 10);
        const selisih = fisik - sistem;
        cell.textContent = selisih > 0 ? `+${selisih}` : `${selisih}`;
        cell.className = 'text-center selisih-tampil fw-semibold ' +
            (selisih > 0 ? 'text-success' : (selisih < 0 ? 'text-danger' : 'text-muted'));
    });
});
</script>

<?= $this->endSection() ?>