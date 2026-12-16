<?php

namespace App\Controllers;

use App\Models\DetailPembelianModel;
use App\Models\PemasokModel;
use App\Models\PembelianModel;
use App\Models\ProdukModel;
use App\Models\RiwayatStokModel;

class Pembelian extends BaseController
{
    protected PembelianModel $pembelianModel;
    protected DetailPembelianModel $detailModel;
    protected PemasokModel $pemasokModel;
    protected ProdukModel $produkModel;
    protected RiwayatStokModel $riwayatModel;

    public function __construct()
    {
        $this->pembelianModel = new PembelianModel();
        $this->detailModel    = new DetailPembelianModel();
        $this->pemasokModel   = new PemasokModel();
        $this->produkModel    = new ProdukModel();
        $this->riwayatModel   = new RiwayatStokModel();
    }

    public function index()
    {
        $pembelian = $this->pembelianModel
            ->select('pembelian.*, pemasok.nama AS nama_pemasok, pengguna.nama_lengkap AS nama_petugas')
            ->join('pemasok', 'pemasok.id = pembelian.pemasok_id', 'left')
            ->join('pengguna', 'pengguna.id = pembelian.pengguna_id', 'left')
            ->orderBy('pembelian.id', 'DESC')
            ->findAll();

        return view('pembelian/index', [
            'title'     => 'Riwayat Pembelian — POS Fusion',
            'pembelian' => $pembelian,
        ]);
    }

    public function baru()
    {
        return view('pembelian/baru', [
            'title'     => 'Catat Pembelian Barang — POS Fusion',
            'no_faktur' => 'PO-' . date('YmdHis') . '-' . rand(10, 99),
            'pemasok'   => $this->pemasokModel->orderBy('nama', 'ASC')->findAll(),
            'produk'    => $this->produkModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $pemasokId  = (int) $this->request->getPost('pemasok_id');
        $noFaktur   = trim((string) ($this->request->getPost('no_faktur') ?: ('PO-' . date('YmdHis'))));
        $produkIds  = $this->request->getPost('produk_id') ?? [];
        $jumlahArr  = $this->request->getPost('jumlah') ?? [];
        $hargaArr   = $this->request->getPost('harga_beli') ?? [];
        $penggunaId = (int) session()->get('pengguna_id');

        if ($pemasokId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Pilih pemasok terlebih dahulu.');
        }

        $items = [];
        foreach ($produkIds as $idx => $pid) {
            $pid   = (int) $pid;
            $qty   = (int) ($jumlahArr[$idx] ?? 0);
            $harga = max(0, (float) ($hargaArr[$idx] ?? 0));

            if ($pid > 0 && $qty > 0) {
                if (! isset($items[$pid])) {
                    $items[$pid] = ['jumlah' => 0, 'harga_beli' => $harga];
                }
                $items[$pid]['jumlah']    += $qty;
                $items[$pid]['harga_beli'] = $harga;
            }
        }

        if (empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu produk dengan jumlah lebih dari 0.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $total      = 0;
        $detailRows = [];
        $stokOps    = [];

        foreach ($items as $pid => $row) {
            $produk = $this->produkModel->find($pid);
            if (! $produk) {
                $db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Produk tidak ditemukan.');
            }

            $qty       = $row['jumlah'];
            $hargaBeli = $row['harga_beli'] > 0 ? $row['harga_beli'] : (float) $produk['harga_beli'];
            $subtotal  = $hargaBeli * $qty;
            $total    += $subtotal;

            $detailRows[] = [
                'produk_id'  => $pid,
                'jumlah'     => $qty,
                'harga_beli' => $hargaBeli,
                'subtotal'   => $subtotal,
            ];

            $sebelum       = (int) $produk['stok'];
            $stokOps[$pid] = [
                'sebelum'    => $sebelum,
                'sesudah'    => $sebelum + $qty,
                'jumlah'     => $qty,
                'harga_beli' => $hargaBeli,
            ];
        }

        $waktu = date('Y-m-d H:i:s');

        $pembelianId = $this->pembelianModel->insert([
            'no_pembelian'      => $noFaktur,
            'pemasok_id'        => $pemasokId,
            'pengguna_id'       => $penggunaId,
            'tanggal_pembelian' => $waktu,
            'total'             => $total,
            'status'            => 'selesai',
        ], true);

        foreach ($detailRows as $d) {
            $d['pembelian_id'] = $pembelianId;
            $this->detailModel->insert($d);
        }

        foreach ($stokOps as $pid => $st) {
            $this->produkModel->update($pid, [
                'stok'        => $st['sesudah'],
                'harga_beli'  => $st['harga_beli'],
                'diubah_pada' => $waktu,
            ]);

            $this->riwayatModel->insert([
                'produk_id'      => $pid,
                'pengguna_id'    => $penggunaId,
                'jenis'          => 'masuk',
                'jumlah'         => $st['jumlah'],
                'stok_sebelum'   => $st['sebelum'],
                'stok_sesudah'   => $st['sesudah'],
                'tipe_referensi' => 'pembelian',
                'referensi_id'   => $pembelianId,
                'catatan'        => "Pembelian faktur {$noFaktur}",
                'dibuat_pada'    => $waktu,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan transaksi pembelian.');
        }

        return redirect()->to('/pembelian/detail/' . $pembelianId)->with('success', 'Pembelian berhasil disimpan dan stok bertambah.');
    }

    public function detail($id)
    {
        $pembelian = $this->pembelianModel
            ->select('pembelian.*, pemasok.nama AS nama_pemasok, pemasok.telepon AS telepon_pemasok, pengguna.nama_lengkap AS nama_petugas')
            ->join('pemasok', 'pemasok.id = pembelian.pemasok_id', 'left')
            ->join('pengguna', 'pengguna.id = pembelian.pengguna_id', 'left')
            ->find($id);

        if (! $pembelian) {
            return redirect()->to('/pembelian')->with('error', 'Data pembelian tidak ditemukan.');
        }

        $detail = $this->detailModel
            ->select('detail_pembelian.*, produk.kode_produk, produk.nama AS nama_produk, produk.satuan')
            ->join('produk', 'produk.id = detail_pembelian.produk_id', 'left')
            ->where('pembelian_id', $id)
            ->findAll();

        return view('pembelian/detail', [
            'title'     => 'Detail Pembelian ' . $pembelian['no_pembelian'],
            'pembelian' => $pembelian,
            'detail'    => $detail,
        ]);
    }
}