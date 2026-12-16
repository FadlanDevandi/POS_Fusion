<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\RiwayatStokModel;

class Stok extends BaseController
{
    protected ProdukModel $produkModel;
    protected RiwayatStokModel $riwayatModel;

    public function __construct()
    {
        $this->produkModel  = new ProdukModel();
        $this->riwayatModel = new RiwayatStokModel();
    }

    public function opname()
    {
        $produk = $this->produkModel
            ->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->orderBy('produk.nama', 'ASC')
            ->findAll();

        return view('stok/opname', [
            'title'  => 'Stok Opname — POS Fusion',
            'produk' => $produk,
        ]);
    }

    public function simpanOpname()
    {
        $stokFisikArr = $this->request->getPost('stok_fisik') ?? [];
        $catatanArr   = $this->request->getPost('catatan') ?? [];
        $penggunaId   = (int) session()->get('pengguna_id');
        $waktu        = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();
        $db->transStart();

        $jumlahBerubah = 0;

        foreach ($stokFisikArr as $produkId => $stokFisikVal) {
            if ($stokFisikVal === '' || $stokFisikVal === null) {
                continue;
            }

            $produkId  = (int) $produkId;
            $stokFisik = max(0, (int) $stokFisikVal);
            $produk    = $this->produkModel->find($produkId);

            if (! $produk) {
                continue;
            }

            $stokSistem = (int) $produk['stok'];
            if ($stokFisik === $stokSistem) {
                continue;
            }

            $selisih = $stokFisik - $stokSistem;
            $catatan = trim((string) ($catatanArr[$produkId] ?? ''));

            $this->produkModel->update($produkId, [
                'stok'        => $stokFisik,
                'diubah_pada' => $waktu,
            ]);

            $this->riwayatModel->insert([
                'produk_id'      => $produkId,
                'pengguna_id'    => $penggunaId,
                'jenis'          => 'penyesuaian',
                'jumlah'         => abs($selisih),
                'stok_sebelum'   => $stokSistem,
                'stok_sesudah'   => $stokFisik,
                'tipe_referensi' => 'stok_opname',
                'referensi_id'   => null,
                'catatan'        => ($selisih > 0 ? "+{$selisih}" : (string) $selisih) . ($catatan ? " — {$catatan}" : ' — Penyesuaian stok fisik'),
                'dibuat_pada'    => $waktu,
            ]);

            $jumlahBerubah++;
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan hasil stok opname.');
        }

        if ($jumlahBerubah === 0) {
            return redirect()->back()->with('success', 'Tidak ada selisih stok yang perlu disesuaikan.');
        }

        return redirect()->to('/stok/riwayat')->with('success', "Stok opname berhasil disimpan ({$jumlahBerubah} produk disesuaikan).");
    }

    public function riwayat()
    {
        $produkFilter = $this->request->getGet('produk_id');
        $jenisFilter  = $this->request->getGet('jenis');

        $builder = $this->riwayatModel
            ->select('riwayat_stok.*, produk.kode_produk, produk.nama AS nama_produk, produk.satuan, pengguna.nama_lengkap AS nama_petugas')
            ->join('produk', 'produk.id = riwayat_stok.produk_id', 'left')
            ->join('pengguna', 'pengguna.id = riwayat_stok.pengguna_id', 'left')
            ->orderBy('riwayat_stok.id', 'DESC');

        if (! empty($produkFilter)) {
            $builder->where('riwayat_stok.produk_id', (int) $produkFilter);
        }

        if (! empty($jenisFilter)) {
            $builder->where('riwayat_stok.jenis', $jenisFilter);
        }

        return view('stok/riwayat', [
            'title'        => 'Riwayat Pergerakan Stok — POS Fusion',
            'riwayat'      => $builder->findAll(200),
            'produkList'   => $this->produkModel->orderBy('nama', 'ASC')->findAll(),
            'produkFilter' => $produkFilter,
            'jenisFilter'  => $jenisFilter,
        ]);
    }
}