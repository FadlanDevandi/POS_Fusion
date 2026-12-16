<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$pj = $penjualan ?? [];
$items = $detail ?? [];

$noFaktur = (string) ($pj['no_faktur'] ?? $pj['kode_transaksi'] ?? ('#' . ($pj['id'] ?? '0')));
$tanggal = (string) ($pj['tanggal_penjualan'] ?? $pj['created_at'] ?? date('Y-m-d H:i:s'));
$kasir = (string) ($pj['nama_kasir'] ?? '-');
$pelanggan = (string) ($pj['nama_pelanggan'] ?? 'Umum');
$metode = (string) ($pj['metode_pembayaran'] ?? 'Tunai');
$status = (string) ($pj['status'] ?? 'selesai');

$subtotal = (float) ($pj['total'] ?? 0);
$diskon = (float) ($pj['diskon'] ?? 0);
$totalAkhir = (float) ($pj['total_akhir'] ?? max(0, $subtotal - $diskon));
$jumlahBayar = (float) ($pj['jumlah_bayar'] ?? $pj['bayar'] ?? 0);
$kembalian = (float) ($pj['kembalian'] ?? max(0, $jumlahBayar - $totalAkhir));
?>

<style>
    .struk-wrapper {
        max-width: 520px;
        margin: 0 auto;
        transition: max-width 0.2s ease;
    }
    .struk-wrapper.mode-58mm {
        max-width: 240px;
    }
    .struk-wrapper.mode-80mm {
        max-width: 320px;
    }
    .struk-paper {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
    }
    .struk-divider {
        border-top: 1px dashed #cbd5e1;
        margin: 0.85rem 0;
    }

    @media print {
        @page {
            margin: 0;
        }
        html, body {
            background: #ffffff !important;
            color: #000000 !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .no-print,
        nav,
        .navbar {
            display: none !important;
        }
        main,
        .container,
        .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            max-width: 100% !important;
        }
        .struk-wrapper {
            max-width: 100% !important;
            margin: 0 !important;
        }
        /* Ukuran Thermal 58mm (area cetak efektif ~48-52mm) */
        body.print-58mm .struk-wrapper {
            width: 52mm !important;
            max-width: 52mm !important;
            font-family: "Courier New", Courier, monospace !important;
            font-size: 10px !important;
            line-height: 1.3 !important;
        }
        /* Ukuran Thermal 80mm (area cetak efektif ~72-76mm) */
        body.print-80mm .struk-wrapper {
            width: 74mm !important;
            max-width: 74mm !important;
            font-family: "Courier New", Courier, monospace !important;
            font-size: 11px !important;
            line-height: 1.35 !important;
        }
        body.print-58mm .struk-paper .card-body,
        body.print-80mm .struk-paper .card-body {
            padding: 2mm !important;
        }
        body.print-58mm h5,
        body.print-80mm h5 {
            font-size: 13px !important;
        }
        body.print-58mm .small,
        body.print-80mm .small,
        body.print-58mm table,
        body.print-80mm table {
            font-size: inherit !important;
        }
        body.print-58mm .fs-6,
        body.print-80mm .fs-6 {
            font-size: 12px !important;
        }
        .struk-paper {
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }
        .struk-divider {
            border-top: 1px dashed #000000 !important;
            margin: 4px 0 !important;
        }
        .text-muted {
            color: #000000 !important;
        }
    }
</style>

<!-- Bar Aksi Atas (Tidak Ikut Tercetak) -->
<div class="struk-wrapper d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print" id="strukActionBar">
    <a href="<?= base_url('penjualan') ?>" class="btn btn-outline-secondary btn-sm">
        &larr; Kembali
    </a>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <select id="selectUkuranStruk" class="form-select form-select-sm" style="width: auto;" aria-label="Ukuran kertas struk">
            <option value="normal">Tampilan Standar</option>
            <option value="58mm">Thermal 58mm</option>
            <option value="80mm">Thermal 80mm</option>
        </select>

        <?php if (session()->get('peran') === 'kasir'): ?>
            <a href="<?= base_url('penjualan/baru') ?>" class="btn btn-outline-dark btn-sm">
                + Baru
            </a>
        <?php endif; ?>

        <button type="button" id="btnCetakStruk" class="btn btn-dark btn-sm px-3">
            Cetak Struk
        </button>
    </div>
</div>

<!-- Kertas Struk -->
<div class="struk-wrapper" id="strukContainer">
    <div class="card struk-paper shadow-sm">
        <div class="card-body p-4">
            <!-- Header Toko -->
            <div class="text-center mb-3">
                <h5 class="fw-bold mb-1">POS FUSION</h5>
                <div class="text-muted small">Bukti Transaksi Penjualan</div>
                <div class="mt-2">
                    <span class="badge <?= strtolower($status) === 'selesai' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                        <?= esc(strtoupper($status)) ?>
                    </span>
                </div>
            </div>

            <div class="struk-divider"></div>

            <!-- Metadata Transaksi -->
            <div class="small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">No. Faktur</span>
                    <span class="fw-semibold"><code><?= esc($noFaktur) ?></code></span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Tanggal</span>
                    <span><?= esc($tanggal) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Kasir</span>
                    <span><?= esc($kasir) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Pelanggan</span>
                    <span><?= esc($pelanggan ?: 'Umum') ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Metode</span>
                    <span class="fw-semibold"><?= esc($metode) ?></span>
                </div>
            </div>

            <div class="struk-divider"></div>

            <!-- Rincian Item -->
            <div class="table-responsive">
                <table class="table table-sm table-borderless align-middle mb-0">
                    <thead>
                        <tr class="border-bottom text-muted small">
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $hitungSub = 0; ?>
                        <?php foreach ($items as $item): ?>
                            <?php
                            $namaItem = $item['nama_produk'] ?? $item['nama'] ?? 'Produk';
                            $kodeItem = $item['kode_produk'] ?? '';
                            $satuanItem = $item['satuan'] ?? '';
                            $qtyItem = (int) ($item['jumlah'] ?? $item['qty'] ?? 0);
                            $hargaItem = (float) ($item['harga'] ?? $item['harga_jual'] ?? 0);
                            $subItem = (float) ($item['subtotal'] ?? ($qtyItem * $hargaItem));
                            $hitungSub += $subItem;
                            ?>
                            <tr>
                                <td class="small py-1">
                                    <div class="fw-semibold"><?= esc($namaItem) ?></div>
                                    <?php if ($kodeItem !== '' || $satuanItem !== ''): ?>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <?= esc($kodeItem) ?><?= ($kodeItem !== '' && $satuanItem !== '') ? ' &middot; ' : '' ?><?= esc($satuanItem) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center small py-1"><?= $qtyItem ?></td>
                                <td class="text-end small py-1"><?= number_format($hargaItem, 0, ',', '.') ?></td>
                                <td class="text-end small fw-semibold py-1"><?= number_format($subItem, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($items)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted small py-3">
                                    Tidak ada rincian item transaksi.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php
            $tampilSubtotal = $subtotal > 0 ? $subtotal : $hitungSub;
            $tampilTotalAkhir = isset($pj['total_akhir']) ? (float) $pj['total_akhir'] : max(0, $tampilSubtotal - $diskon);
            $tampilKembalian = isset($pj['kembalian']) ? (float) $pj['kembalian'] : max(0, $jumlahBayar - $tampilTotalAkhir);
            ?>

            <div class="struk-divider"></div>

            <!-- Ringkasan Pembayaran -->
            <div class="small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Subtotal</span>
                    <span>Rp <?= number_format($tampilSubtotal, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Diskon</span>
                    <span>- Rp <?= number_format($diskon, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-6 mt-2 pt-2 border-top">
                    <span>Total Akhir</span>
                    <span>Rp <?= number_format($tampilTotalAkhir, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <span class="text-muted">Bayar</span>
                    <span>Rp <?= number_format($jumlahBayar, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <span class="text-muted">Kembalian</span>
                    <span class="fw-semibold">Rp <?= number_format($tampilKembalian, 0, ',', '.') ?></span>
                </div>
            </div>

            <div class="struk-divider"></div>

            <!-- Footer Struk -->
            <div class="text-center text-muted small">
                Terima kasih telah berbelanja di <strong>POS Fusion</strong>.
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const selectUkuran = document.getElementById('selectUkuranStruk');
    const strukContainer = document.getElementById('strukContainer');
    const btnCetak = document.getElementById('btnCetakStruk');
    const storageKey = 'pos_fusion_ukuran_struk';

    function terapkanUkuran(mode) {
        document.body.classList.remove('print-58mm', 'print-80mm');
        strukContainer?.classList.remove('mode-58mm', 'mode-80mm');

        if (mode === '58mm') {
            document.body.classList.add('print-58mm');
            strukContainer?.classList.add('mode-58mm');
        } else if (mode === '80mm') {
            document.body.classList.add('print-80mm');
            strukContainer?.classList.add('mode-80mm');
        }
    }

    const savedMode = localStorage.getItem(storageKey) || 'normal';
    if (selectUkuran) {
        selectUkuran.value = savedMode;
        terapkanUkuran(savedMode);

        selectUkuran.addEventListener('change', function () {
            localStorage.setItem(storageKey, this.value);
            terapkanUkuran(this.value);
        });
    }

    btnCetak?.addEventListener('click', function () {
        window.print();
    });
})();
</script>

<?= $this->endSection() ?>