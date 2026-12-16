<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$produkList = $produk ?? [];
$pelangganList = $pelanggan ?? [];
$noFaktur = (string) ($no_faktur ?? ('INV-' . date('YmdHis')));
?>

<style>
    .pos-summary-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.65rem;
    }
    .pos-grand-total {
        font-size: 1.5rem;
        font-weight: 700;
        color: #0f172a;
    }
</style>

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Kasir POS — Transaksi Penjualan</h5>
        <div class="text-muted small">
            No. Faktur: <strong class="text-dark"><?= esc($noFaktur) ?></strong> &middot; Pilih produk, atur jumlah item, lalu proses pembayaran
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('penjualan') ?>" class="btn btn-outline-secondary btn-sm px-3">
            Riwayat Penjualan
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<form action="<?= base_url('penjualan/store') ?>" method="post" id="formCheckoutPos">
    <?= csrf_field() ?>
    <input type="hidden" name="no_faktur" value="<?= esc($noFaktur) ?>">

    <div class="row g-3 align-items-start">
        <!-- Kolom Kiri: Pilih Produk & Daftar Item Transaksi -->
        <div class="col-lg-8">
            <!-- Kartu Tambah Item Cepat -->
            <div class="card mb-3">
                <div class="card-body py-3">
                    <h6 class="fw-bold mb-2">Tambah Item ke Transaksi</h6>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-7">
                            <label for="selectProdukPos" class="form-label small fw-semibold mb-1">Produk</label>
                            <select id="selectProdukPos" class="form-select form-select-sm">
                                <option value="">-- Pilih produk --</option>
                                <?php foreach ($produkList as $pr): ?>
                                    <?php
                                    $stokPr = (int) ($pr['stok'] ?? 0);
                                    $hargaPr = (float) ($pr['harga_jual'] ?? 0);
                                    $namaPr = $pr['nama'] ?? 'Produk';
                                    ?>
                                    <option value="<?= (int) $pr['id'] ?>"
                                            data-nama="<?= esc($namaPr) ?>"
                                            data-harga="<?= $hargaPr ?>"
                                            data-stok="<?= $stokPr ?>"
                                            <?= $stokPr <= 0 ? 'disabled' : '' ?>>
                                        <?= esc($namaPr) ?> — Rp <?= number_format($hargaPr, 0, ',', '.') ?> (Stok: <?= $stokPr ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-5 col-md-2">
                            <label for="inputJumlahPos" class="form-label small fw-semibold mb-1">Jumlah</label>
                            <input type="number" id="inputJumlahPos" class="form-control form-control-sm" value="1" min="1">
                        </div>
                        <div class="col-sm-7 col-md-3">
                            <button type="button" id="btnTambahItemPos" class="btn btn-dark btn-sm w-100">+ Tambah Item</button>
                        </div>
                    </div>
                    <div id="posItemAlert" class="text-danger small mt-2 d-none"></div>
                </div>
            </div>

            <!-- Kartu Daftar Item -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h6 class="fw-bold mb-0">Daftar Item Transaksi</h6>
                        <div class="col-12 col-md-6 col-lg-5">
                            <div class="input-group input-group-sm">
                                <input type="text"
                                       class="form-control"
                                       placeholder="Cari item di tabel..."
                                       data-table-search="#tabelKeranjangPos"
                                       aria-label="Cari item transaksi">
                                <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                                <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tabelKeranjangPos" class="table table-sm table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Produk</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center" style="width: 90px;">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end" style="width: 90px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="bodyKeranjangPos">
                                <tr id="rowKeranjangKosong" data-empty-row="1">
                                    <td colspan="6" class="text-center text-muted py-4 small">
                                        Belum ada item dalam transaksi. Pilih produk di atas untuk memulai.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan & Pembayaran -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Ringkasan Pembayaran</h6>

                    <div class="mb-3">
                        <label for="selectPelangganPos" class="form-label small fw-semibold">Pelanggan</label>
                        <select name="pelanggan_id" id="selectPelangganPos" class="form-select form-select-sm">
                            <option value="">Pelanggan Umum</option>
                            <?php foreach ($pelangganList as $plg): ?>
                                <option value="<?= (int) $plg['id'] ?>"><?= esc($plg['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="pos-summary-box p-3 mb-3">
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-semibold" id="posSubtotalText">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small mb-2 gap-2">
                            <label for="posDiskonInput" class="text-muted mb-0">Diskon (Rp)</label>
                            <input type="number" name="diskon" id="posDiskonInput" class="form-control form-control-sm text-end w-50" value="0" min="0">
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <span class="small fw-bold">Total Bayar</span>
                            <span class="pos-grand-total" id="posTotalBayarText">Rp 0</span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="selectMetodePos" class="form-label small fw-semibold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="selectMetodePos" class="form-select form-select-sm">
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="posBayarInput" class="form-label small fw-semibold">Uang Diterima (Rp)</label>
                        <input type="number" name="jumlah_bayar" id="posBayarInput" class="form-control form-control-sm" value="0" min="0" required>
                        <div class="d-flex justify-content-between small mt-2">
                            <span class="text-muted">Kembalian</span>
                            <span class="fw-bold text-success" id="posKembalianText">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Proses Transaksi</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    const selectProduk = document.getElementById('selectProdukPos');
    const inputJumlah = document.getElementById('inputJumlahPos');
    const btnTambah = document.getElementById('btnTambahItemPos');
    const alertBox = document.getElementById('posItemAlert');
    const tbody = document.getElementById('bodyKeranjangPos');
    const diskonEl = document.getElementById('posDiskonInput');
    const bayarEl = document.getElementById('posBayarInput');
    const subtotalTextEl = document.getElementById('posSubtotalText');
    const totalTextEl = document.getElementById('posTotalBayarText');
    const kembaliTextEl = document.getElementById('posKembalianText');

    // Menyimpan item berdasarkan produk_id: { id, nama, harga, stok, jumlah }
    const keranjang = new Map();

    function formatRp(angka) {
        return 'Rp ' + Math.max(0, Math.round(angka)).toLocaleString('id-ID');
    }

    function showAlert(msg) {
        if (!alertBox) return;
        alertBox.textContent = msg;
        alertBox.classList.remove('d-none');
    }

    function hideAlert() {
        if (!alertBox) return;
        alertBox.textContent = '';
        alertBox.classList.add('d-none');
    }

    function hitungTotal() {
        let subtotal = 0;
        keranjang.forEach((item) => {
            subtotal += item.harga * item.jumlah;
        });

        const diskon = Math.max(0, parseFloat(diskonEl?.value || '0') || 0);
        const bayar = Math.max(0, parseFloat(bayarEl?.value || '0') || 0);
        const totalBayar = Math.max(0, subtotal - diskon);
        const kembalian = bayar - totalBayar;

        if (subtotalTextEl) subtotalTextEl.textContent = formatRp(subtotal);
        if (totalTextEl) totalTextEl.textContent = formatRp(totalBayar);
        if (kembaliTextEl) {
            kembaliTextEl.textContent = formatRp(kembalian >= 0 ? kembalian : 0);
            kembaliTextEl.classList.toggle('text-danger', kembalian < 0);
            kembaliTextEl.classList.toggle('text-success', kembalian >= 0);
        }
    }

    function renderTabel() {
        tbody.innerHTML = '';

        if (keranjang.size === 0) {
            tbody.innerHTML = `
                <tr id="rowKeranjangKosong" data-empty-row="1">
                    <td colspan="6" class="text-center text-muted py-4 small">
                        Belum ada item dalam transaksi. Pilih produk di atas untuk memulai.
                    </td>
                </tr>
            `;
            hitungTotal();
            return;
        }

        let no = 1;
        keranjang.forEach((item) => {
            const subtotalItem = item.harga * item.jumlah;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="small text-muted">${no++}</td>
                <td class="small fw-semibold">
                    ${escapeHtml(item.nama)}
                    <input type="hidden" name="produk_id[]" value="${item.id}">
                    <input type="hidden" name="jumlah[]" value="${item.jumlah}">
                </td>
                <td class="text-end small">${formatRp(item.harga)}</td>
                <td class="text-center small fw-semibold">${item.jumlah}</td>
                <td class="text-end small fw-semibold">${formatRp(subtotalItem)}</td>
                <td class="text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 btn-hapus-item" data-id="${item.id}">
                        Hapus
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });

        hitungTotal();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    btnTambah?.addEventListener('click', function () {
        hideAlert();
        const opt = selectProduk?.options[selectProduk.selectedIndex];
        const produkId = parseInt(selectProduk?.value || '0', 10);
        const qty = parseInt(inputJumlah?.value || '0', 10);

        if (!produkId || !opt) {
            showAlert('Silakan pilih produk terlebih dahulu.');
            return;
        }
        if (!qty || qty < 1) {
            showAlert('Jumlah item minimal 1.');
            return;
        }

        const stok = parseInt(opt.getAttribute('data-stok') || '0', 10);
        const nama = opt.getAttribute('data-nama') || 'Produk';
        const harga = parseFloat(opt.getAttribute('data-harga') || '0') || 0;

        const existing = keranjang.get(produkId);
        const qtyBaru = (existing ? existing.jumlah : 0) + qty;

        if (qtyBaru > stok) {
            showAlert(`Jumlah melebihi stok tersedia (${stok}) untuk ${nama}.`);
            return;
        }

        keranjang.set(produkId, {
            id: produkId,
            nama: nama,
            harga: harga,
            stok: stok,
            jumlah: qtyBaru,
        });

        renderTabel();
        selectProduk.value = '';
        inputJumlah.value = '1';
        selectProduk.focus();
    });

    tbody?.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-hapus-item');
        if (!btn) return;
        const id = parseInt(btn.getAttribute('data-id') || '0', 10);
        keranjang.delete(id);
        renderTabel();
    });

    diskonEl?.addEventListener('input', hitungTotal);
    bayarEl?.addEventListener('input', hitungTotal);
    hitungTotal();
})();
</script>

<?= $this->endSection() ?>