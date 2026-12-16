<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Detail Pembelian: <code><?= esc($pembelian['no_pembelian']) ?></code></h5>
    <a href="<?= base_url('pembelian') ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="row small">
            <div class="col-md-4">
                <div class="text-muted">Pemasok</div>
                <div class="fw-semibold"><?= esc($pembelian['nama_pemasok']) ?></div>
                <div class="text-muted"><?= esc($pembelian['telepon_pemasok'] ?? '') ?></div>
            </div>
            <div class="col-md-4">
                <div class="text-muted">Tanggal &amp; Petugas</div>
                <div class="fw-semibold"><?= esc($pembelian['tanggal_pembelian']) ?></div>
                <div>Oleh: <?= esc($pembelian['nama_petugas']) ?></div>
            </div>
            <div class="col-md-4">
                <div class="text-muted">Status</div>
                <div><span class="badge bg-success"><?= esc($pembelian['status'] ?? 'selesai') ?></span></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail as $d): ?>
                        <tr>
                            <td><code><?= esc($d['kode_produk']) ?></code></td>
                            <td><?= esc($d['nama_produk']) ?></td>
                            <td class="text-end">Rp <?= number_format((float) $d['harga_beli'], 0, ',', '.') ?></td>
                            <td class="text-center"><?= (int) $d['jumlah'] ?> <?= esc($d['satuan']) ?></td>
                            <td class="text-end fw-semibold">Rp <?= number_format((float) $d['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total Pembelian</th>
                        <th class="text-end">Rp <?= number_format((float) $pembelian['total'], 0, ',', '.') ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>