<?php

namespace App\Controllers;

use App\Models\DetailPenjualanModel;
use App\Models\PelangganModel;
use App\Models\PenjualanModel;
use App\Models\ProdukModel;
use App\Models\RiwayatStokModel;

class Penjualan extends BaseController
{
    protected PenjualanModel $penjualanModel;
    protected DetailPenjualanModel $detailModel;
    protected ProdukModel $produkModel;
    protected PelangganModel $pelangganModel;
    protected RiwayatStokModel $riwayatModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->detailModel    = new DetailPenjualanModel();
        $this->produkModel    = new ProdukModel();
        $this->pelangganModel = new PelangganModel();
        $this->riwayatModel   = new RiwayatStokModel();
    }

    public function index()
    {
        $builder = $this->penjualanModel
            ->select('penjualan.*, pengguna.nama_lengkap AS nama_kasir, pelanggan.nama AS nama_pelanggan')
            ->join('pengguna', 'pengguna.id = penjualan.pengguna_id', 'left')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id', 'left')
            ->orderBy('penjualan.id', 'DESC');

        if (session()->get('peran') === 'kasir') {
            $builder->where('penjualan.pengguna_id', session()->get('pengguna_id'));
        }

        return view('penjualan/index', [
            'title'     => 'Riwayat Penjualan — POS Fusion',
            'penjualan' => $builder->findAll(),
        ]);
    }

    public function baru()
    {
        $noFaktur = 'INV-' . date('YmdHis') . '-' . rand(10, 99);

        return view('penjualan/baru', [
            'title'     => 'Transaksi Penjualan (POS) — POS Fusion',
            'no_faktur' => $noFaktur,
            'produk'    => $this->produkModel->where('stok >', 0)->orderBy('nama', 'ASC')->findAll(),
            'pelanggan' => $this->pelangganModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $produkIds = $this->request->getPost('produk_id') ?? [];
        $jumlahArr = $this->request->getPost('jumlah') ?? [];
        $diskon    = max(0, (float) ($this->request->getPost('diskon') ?? 0));
        $bayar     = max(0, (float) ($this->request->getPost('jumlah_bayar') ?? 0));
        $metode    = trim((string) ($this->request->getPost('metode_pembayaran') ?: 'Tunai'));
        $pelanggan = $this->request->getPost('pelanggan_id') ?: null;
        $noFaktur  = trim((string) ($this->request->getPost('no_faktur') ?: ('INV-' . date('YmdHis'))));
        $penggunaId = (int) session()->get('pengguna_id');

        // Gabungkan item yang dipilih
        $items = [];
        foreach ($produkIds as $idx => $pid) {
            $pid = (int) $pid;
            $qty = (int) ($jumlahArr[$idx] ?? 0);
            if ($pid > 0 && $qty > 0) {
                $items[$pid] = ($items[$pid] ?? 0) + $qty;
            }
        }

        if (empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu produk dengan jumlah lebih dari 0.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $total = 0;
        $detailRows = [];
        $stokUpdates = [];

        foreach ($items as $pid => $qty) {
            $produk = $this->produkModel->find($pid);
            if (! $produk) {
                $db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Produk tidak ditemukan.');
            }

            $stokSaatIni = (int) $produk['stok'];
            if ($qty > $stokSaatIni) {
                $db->transRollback();
                return redirect()->back()->withInput()->with(
                    'error',
                    "Stok produk {$produk['nama']} tidak mencukupi (tersedia: {$stokSaatIni}, diminta: {$qty})."
                );
            }

            $harga    = (float) $produk['harga_jual'];
            $subtotal = $harga * $qty;
            $total   += $subtotal;

            $detailRows[] = [
                'produk_id' => $pid,
                'jumlah'    => $qty,
                'harga'     => $harga,
                'subtotal'  => $subtotal,
            ];

            $stokUpdates[$pid] = [
                'sebelum' => $stokSaatIni,
                'sesudah' => $stokSaatIni - $qty,
                'jumlah'  => $qty,
            ];
        }

        $totalAkhir = max(0, $total - $diskon);
        if ($bayar < $totalAkhir) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Jumlah bayar kurang dari total akhir transaksi.');
        }

        $kembalian = $bayar - $totalAkhir;
        $waktu     = date('Y-m-d H:i:s');

        $penjualanId = $this->penjualanModel->insert([
            'no_faktur'         => $noFaktur,
            'pengguna_id'       => $penggunaId,
            'pelanggan_id'      => $pelanggan ? (int) $pelanggan : null,
            'tanggal_penjualan' => $waktu,
            'total'             => $total,
            'diskon'            => $diskon,
            'total_akhir'       => $totalAkhir,
            'jumlah_bayar'      => $bayar,
            'kembalian'         => $kembalian,
            'metode_pembayaran' => $metode,
            'status'            => 'selesai',
        ], true);

        foreach ($detailRows as $d) {
            $d['penjualan_id'] = $penjualanId;
            $this->detailModel->insert($d);
        }

        foreach ($stokUpdates as $pid => $st) {
            $this->produkModel->update($pid, [
                'stok'        => $st['sesudah'],
                'diubah_pada' => $waktu,
            ]);

            $this->riwayatModel->insert([
                'produk_id'      => $pid,
                'pengguna_id'    => $penggunaId,
                'jenis'          => 'keluar',
                'jumlah'         => $st['jumlah'],
                'stok_sebelum'   => $st['sebelum'],
                'stok_sesudah'   => $st['sesudah'],
                'tipe_referensi' => 'penjualan',
                'referensi_id'   => $penjualanId,
                'catatan'        => "Penjualan faktur {$noFaktur}",
                'dibuat_pada'    => $waktu,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan transaksi penjualan.');
        }

        return redirect()->to('/penjualan/struk/' . $penjualanId)->with('success', 'Transaksi penjualan berhasil disimpan.');
    }

    public function struk($id)
    {
        $penjualan = $this->penjualanModel
            ->select('penjualan.*, pengguna.nama_lengkap AS nama_kasir, pelanggan.nama AS nama_pelanggan')
            ->join('pengguna', 'pengguna.id = penjualan.pengguna_id', 'left')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id', 'left')
            ->find($id);

        if (! $penjualan) {
            return redirect()->to('/penjualan')->with('error', 'Data transaksi tidak ditemukan.');
        }

        $detail = $this->detailModel
            ->select('detail_penjualan.*, produk.nama AS nama_produk, produk.kode_produk, produk.satuan')
            ->join('produk', 'produk.id = detail_penjualan.produk_id', 'left')
            ->where('penjualan_id', $id)
            ->findAll();

        return view('penjualan/struk', [
            'title'     => 'Struk ' . $penjualan['no_faktur'],
            'penjualan' => $penjualan,
            'detail'    => $detail,
        ]);
    }

    public function batal($id)
    {
        $penjualan = $this->penjualanModel->find($id);
        if (! $penjualan) {
            return redirect()->to('/penjualan')->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($penjualan['status'] === 'batal') {
            return redirect()->to('/penjualan')->with('error', 'Transaksi ini sudah dibatalkan sebelumnya.');
        }

        $detailItems = $this->detailModel->where('penjualan_id', $id)->findAll();
        $penggunaId  = (int) session()->get('pengguna_id');
        $waktu       = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();
        $db->transStart();

        $this->penjualanModel->update($id, ['status' => 'batal']);

        foreach ($detailItems as $item) {
            $produk = $this->produkModel->find($item['produk_id']);
            if ($produk) {
                $sebelum = (int) $produk['stok'];
                $qty     = (int) $item['jumlah'];
                $sesudah = $sebelum + $qty;

                $this->produkModel->update($produk['id'], [
                    'stok'        => $sesudah,
                    'diubah_pada' => $waktu,
                ]);

                $this->riwayatModel->insert([
                    'produk_id'      => $produk['id'],
                    'pengguna_id'    => $penggunaId,
                    'jenis'          => 'masuk',
                    'jumlah'         => $qty,
                    'stok_sebelum'   => $sebelum,
                    'stok_sesudah'   => $sesudah,
                    'tipe_referensi' => 'pembatalan_penjualan',
                    'referensi_id'   => (int) $id,
                    'catatan'        => "Pembatalan faktur {$penjualan['no_faktur']}",
                    'dibuat_pada'    => $waktu,
                ]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/penjualan')->with('error', 'Gagal membatalkan transaksi.');
        }

        return redirect()->to('/penjualan')->with('success', "Transaksi {$penjualan['no_faktur']} dibatalkan dan stok dikembalikan.");
    }
}