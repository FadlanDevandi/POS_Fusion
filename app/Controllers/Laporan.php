<?php

namespace App\Controllers;

use App\Models\DetailPenjualanModel;
use App\Models\PembelianModel;
use App\Models\PenjualanModel;
use App\Models\ProdukModel;

class Laporan extends BaseController
{
    public function index()
    {
        $tanggalAwal  =$this->request->getGet('tanggal_awal') ?: date('Y-m-01');
        $tanggalAkhir =$this->request->getGet('tanggal_akhir') ?: date('Y-m-d');

        $startDt =$tanggalAwal . ' 00:00:00';
        $endDt   =$tanggalAkhir . ' 23:59:59';

        $penjualanModel = new PenjualanModel();$detailModel    = new DetailPenjualanModel();
        $pembelianModel = new PembelianModel();$produkModel    = new ProdukModel();

        // Daftar transaksi penjualan dalam rentang tanggal
        $daftarPenjualan =$penjualanModel
            ->select('penjualan.*, pengguna.nama_lengkap AS nama_kasir, pelanggan.nama AS nama_pelanggan')
            ->join('pengguna', 'pengguna.id = penjualan.pengguna_id', 'left')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id', 'left')
            ->where('tanggal_penjualan >=', $startDt)
            ->where('tanggal_penjualan <=', $endDt)
            ->orderBy('tanggal_penjualan', 'DESC')
            ->findAll();

        $totalPenjualan = 0.0;
        $totalDiskon    = 0.0;
        $jumlahSelesai  = 0;
        $jumlahBatal    = 0;

        foreach ($daftarPenjualan as$pj) {
            if (($pj['status'] ?? 'selesai') === 'selesai') {$totalPenjualan += (float) $pj['total_akhir'];$totalDiskon    += (float) $pj['diskon'];$jumlahSelesai++;
            } else {
                $jumlahBatal++;
            }
        }

        // Hitung HPP (harga beli produk * jumlah terjual) pada penjualan berstatus selesai
        $detailSelesai =$detailModel
            ->select('detail_penjualan.jumlah, detail_penjualan.harga, detail_penjualan.subtotal, produk.harga_beli')
            ->join('penjualan', 'penjualan.id = detail_penjualan.penjualan_id', 'inner')
            ->join('produk', 'produk.id = detail_penjualan.produk_id', 'left')
            ->where('penjualan.status', 'selesai')
            ->where('penjualan.tanggal_penjualan >=', $startDt)
            ->where('penjualan.tanggal_penjualan <=', $endDt)
            ->findAll();

        $totalHpp = 0.0;
        foreach ($detailSelesai as $item) {$totalHpp += ((float) ($item['harga_beli'] ?? 0)) * ((int)$item['jumlah']);
        }

        $estimasiLabaKotor = $totalPenjualan -$totalHpp;

        // Daftar transaksi pembelian dalam rentang tanggal
        $daftarPembelian =$pembelianModel
            ->select('pembelian.*, pemasok.nama AS nama_pemasok, pengguna.nama_lengkap AS nama_petugas')
            ->join('pemasok', 'pemasok.id = pembelian.pemasok_id', 'left')
            ->join('pengguna', 'pengguna.id = pembelian.pengguna_id', 'left')
            ->where('tanggal_pembelian >=', $startDt)
            ->where('tanggal_pembelian <=', $endDt)
            ->orderBy('tanggal_pembelian', 'DESC')
            ->findAll();

        $totalPembelian = 0.0;
        foreach ($daftarPembelian as$pb) {
            if (($pb['status'] ?? 'selesai') === 'selesai') {
                $totalPembelian += (float)$pb['total'];
            }
        }

        // Produk stok menipis & nilai aset stok saat ini
        $semuaProduk =$produkModel
            ->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->orderBy('produk.stok', 'ASC')
            ->findAll();

        $stokMenipis = [];$nilaiStok   = 0.0;
        foreach ($semuaProduk as $pr) {$stok      = (int) $pr['stok'];$minStok   = (int) $pr['stok_minimum'];$nilaiStok += $stok * ((float)$pr['harga_beli']);
            if ($stok <=$minStok) {
                $stokMenipis[] =$pr;
            }
        }

        return view('laporan/index', [
            'title'               => 'Laporan Owner — POS Fusion',
            'tanggal_awal'        => $tanggalAwal,
            'tanggal_akhir'       => $tanggalAkhir,
            'total_penjualan'     => $totalPenjualan,
            'total_diskon'        => $totalDiskon,
            'jumlah_selesai'      => $jumlahSelesai,
            'jumlah_batal'        => $jumlahBatal,
            'total_hpp'           => $totalHpp,
            'estimasi_laba_kotor' => $estimasiLabaKotor,
            'total_pembelian'     => $totalPembelian,
            'nilai_stok'          => $nilaiStok,
            'daftar_penjualan'    => $daftarPenjualan,
            'daftar_pembelian'    => $daftarPembelian,
            'stok_menipis'        => $stokMenipis,
        ]);
    }
}