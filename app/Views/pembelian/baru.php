<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$produkList = $produk ?? [];
$pemasokList = $pemasok ?? [];
$noFaktur = (string) ($no_faktur ?? $kode_pembelian ?? ('PO-' . date('YmdHis') . '-' . rand(10, 99)));
$tanggalDefault = (string) ($tanggal ?? date('Y-m-d'));
?>

<style>
    .beli-summary-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.65rem;
    }
    .beli-grand-total {
        font-size: 1.45rem;
        font-weight: 700;
        color: #0f172a;
    }
</style>

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Transaksi Pembelian Baru</h5>
        <div class="text-muted small">
            No. Faktur: <strong class="text-dark"><?= esc($noFaktur) ?></strong> &middot; Catat barang masuk dari pemasok
        </div>
    </div>
    <a href="<?= base_url('pembelian') ?>" class="btn btn-outline-secondary btn-sm px-3">
        &larr; Daftar Pembelian
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<form action="<?= base_url('pembelian/store') ?>" method="post" id="formPembelianBaru">
    <?= csrf_field() ?>
    <input type="hidden" name="no_faktur" value="<?= esc($noFaktur) ?>">

    <div class="row g-3 align-items-start">
        <!-- Kolom Kiri: Tambah Item & Daftar Barang Pembelian -->
        <div class="col-lg-8">
            <!-- Kartu Tambah Item -->
            <div class="card mb-3">
                <div class="card-body py-3">
                    <h6 class="fw-bold mb-2">Tambah Item Barang</h6>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label for="selectProdukBeli" class="form-label small fw-semibold mb-1">Produk</label>
                            <select id="selectProdukBeli" class="form-select form-select-sm">
                                <option value="">-- Pilih produk --</option>
                                <?php foreach ($produkList as $pr): ?>
                                    <?php
                                    $idPr = (int) ($pr['id'] ?? 0);
                                    $namaPr = $pr['nama'] ?? $pr['nama_produk'] ?? 'Produk';
                                    $hargaBeliPr = (float) ($pr['harga_beli'] ?? 0);
                                    $stokPr = (int) ($pr['stok'] ?? 0);
                                    ?>
                                    <option value="<?= $idPr ?>"
                                            data-nama="<?= esc($namaPr) ?>"
                                            data-harga="<?= $hargaBeliPr ?>"
                                            data-stok="<?= $stokPr ?>">
                                        <?= esc($namaPr) ?> (Stok: <?= $stokPr ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="inputJumlahBeli" class="form-label small fw-semibold mb-1">Jumlah</label>
                            <input type="number" id="inputJumlahBeli" class="form-control form-control-sm" value="1" min="1">
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="inputHargaBeli" class="form-label small fw-semibold mb-1">Harga Beli (Rp)</label>
                            <input type="number" id="inputHargaBeli" class="form-control form-control-sm" value="0" min="0">
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="btnTambahItemBeli" class="btn btn-dark btn-sm w-100">+ Tambah</button>
                        </div>
                    </div>
                    <div id="beliItemAlert" class="text-danger small mt-2 d-none"></div>
                </div>
            </div>

            <!-- Kartu Daftar Item -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h6 class="fw-bold mb-0">Rincian Barang Pembelian</h6>
                        <div class="col-12 col-md-6 col-lg-5">
                            <div class="input-group input-group-sm">
                                <input type="text"
                                       class="form-control"
                                       placeholder="Cari item di tabel..."
                                       data-table-search="#tabelItemPembelian"
                                       aria-label="Cari item pembelian">
                                <button type="button" class="btn btn-dark" data-run-search>Cari</button>
                                <button type="button" class="btn btn-outline-secondary" data-clear-search>Reset</button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tabelItemPembelian" class="table table-sm table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Produk</th>
                                    <th class="text-center" style="width: 85px;">Qty</th>
                                    <th class="text-end">Harga Beli</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-end" style="width: 85px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="bodyItemPembelian">
                                <tr id="rowBeliKosong" data-empty-row="1">
                                    <td colspan="6" class="text-center text-muted py-4 small">
                                        Belum ada item ditambahkan. Pilih produk, jumlah, dan harga beli di atas.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Informasi Pemasok & Ringkasan -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Informasi &amp; Ringkasan Pembelian</h6>

                    <div class="mb-3">
                        <label for="selectPemasokBeli" class="form-label small fw-semibold">Pemasok</label>
                        <select name="pemasok_id" id="selectPemasokBeli" class="form-select form-select-sm" required>
                            <option value="">-- Pilih pemasok --</option>
                            <?php foreach ($pemasokList as $pm): ?>
                                <option value="<?= (int) ($pm['id'] ?? 0) ?>" <?= (string) old('pemasok_id') === (string) ($pm['id'] ?? '') ? 'selected' : '' ?>>
                                    <?= esc($pm['nama'] ?? $pm['nama_pemasok'] ?? 'Pemasok') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="inputTanggalBeli" class="form-label small fw-semibold">Tanggal Pembelian</label>
                        <input type="date" name="tanggal_pembelian" id="inputTanggalBeli" class="form-control form-control-sm" value="<?= esc(old('tanggal_pembelian', $tanggalDefault)) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputCatatanBeli" class="form-label small fw-semibold">Catatan (Opsional)</label>
                        <textarea name="catatan" id="inputCatatanBeli" rows="2" class="form-control form-control-sm" placeholder="Catatan pengiriman atau nomor surat jalan..."><?= esc(old('catatan')) ?></textarea>
                    </div>

                    <div class="beli-summary-box p-3 mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Total Jenis Item</span>
                            <span class="fw-semibold" id="beliJenisText">0</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Total Kuantitas</span>
                            <span class="fw-semibold" id="beliQtyText">0</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <span class="small fw-bold">Total Pembelian</span>
                            <span class="beli-grand-total" id="beliTotalText">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Simpan Pembelian</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
(function () {
    const selectProduk = document.getElementById('selectProdukBeli');
    const inputJumlah = document.getElementById('inputJumlahBeli');
    const inputHarga = document.getElementById('inputHargaBeli');
    const btnTambah = document.getElementById('btnTambahItemBeli');
    const alertBox = document.getElementById('beliItemAlert');
    const tbody = document.getElementById('bodyItemPembelian');
    const jenisEl = document.getElementById('beliJenisText');
    const qtyEl = document.getElementById('beliQtyText');
    const totalEl = document.getElementById('beliTotalText');

    // Menyimpan item berdasarkan produk_id: { id, nama, jumlah, harga_beli }
    const itemsMap = new Map();

    function formatRp(angka) {
        return 'Rp ' + Math.max(0, Math.round(angka)).toLocaleString('id-ID');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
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

    selectProduk?.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const hargaDefault = parseFloat(opt?.getAttribute('data-harga') || '0') || 0;
        if (inputHarga && this.value) {
            inputHarga.value = Math.round(hargaDefault);
        }
    });

    function hitungRingkasan() {
        let totalQty = 0;
        let totalNominal = 0;

        itemsMap.forEach((item) => {
            totalQty += item.jumlah;
            totalNominal += item.jumlah * item.harga_beli;
        });

        if (jenisEl) jenisEl.textContent = String(itemsMap.size);
        if (qtyEl) qtyEl.textContent = totalQty.toLocaleString('id-ID');
        if (totalEl) totalEl.textContent = formatRp(totalNominal);
    }

    function renderTabel() {
        tbody.innerHTML = '';

        if (itemsMap.size === 0) {
            tbody.innerHTML = `
                <tr id="rowBeliKosong" data-empty-row="1">
                    <td colspan="6" class="text-center text-muted py-4 small">
                        Belum ada item ditambahkan. Pilih produk, jumlah, dan harga beli di atas.
                    </td>
                </tr>
            `;
            hitungRingkasan();
            return;
        }

        let no = 1;
        itemsMap.forEach((item) => {
            const subtotal = item.jumlah * item.harga_beli;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="small text-muted">${no++}</td>
                <td class="small fw-semibold">
                    ${escapeHtml(item.nama)}
                    <input type="hidden" name="produk_id[]" value="${item.id}">
                    <input type="hidden" name="jumlah[]" value="${item.jumlah}">
                    <input type="hidden" name="harga_beli[]" value="${item.harga_beli}">
                </td>
                <td class="text-center small fw-semibold">${item.jumlah}</td>
                <td class="text-end small">${formatRp(item.harga_beli)}</td>
                <td class="text-end small fw-semibold">${formatRp(subtotal)}</td>
                <td class="text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 btn-hapus-beli" data-id="${item.id}">
                        Hapus
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });

        hitungRingkasan();
    }

    btnTambah?.addEventListener('click', function () {
        hideAlert();
        const opt = selectProduk?.options[selectProduk.selectedIndex];
        const produkId = parseInt(selectProduk?.value || '0', 10);
        const qty = parseInt(inputJumlah?.value || '0', 10);
        const hargaBeli = parseFloat(inputHarga?.value || '0');

        if (!produkId || !opt) {
            showAlert('Pilih produk terlebih dahulu.');
            return;
        }
        if (!qty || qty < 1) {
            showAlert('Jumlah item minimal 1.');
            return;
        }
        if (isNaN(hargaBeli) || hargaBeli < 0) {
            showAlert('Harga beli tidak boleh negatif.');
            return;
        }

        const nama = opt.getAttribute('data-nama') || 'Produk';
        const existing = itemsMap.get(produkId);

        if (existing) {
            existing.jumlah += qty;
            existing.harga_beli = hargaBeli;
        } else {
            itemsMap.set(produkId, {
                id: produkId,
                nama: nama,
                jumlah: qty,
                harga_beli: hargaBeli,
            });
        }

        renderTabel();
        selectProduk.value = '';
        inputJumlah.value = '1';
        inputHarga.value = '0';
        selectProduk.focus();
    });

    tbody?.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-hapus-beli');
        if (!btn) return;
        const id = parseInt(btn.getAttribute('data-id') || '0', 10);
        itemsMap.delete(id);
        renderTabel();
    });

    hitungRingkasan();
})();
</script>

<?= $this->endSection() ?>