<?php

namespace App\Controllers;

use App\Models\PembelianModel;
use App\Models\PenjualanModel;
use App\Models\ProdukModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $peran         = (string) session()->get('peran');
        $hariIniMulai  = date('Y-m-d 00:00:00');
        $hariIniAkhir  = date('Y-m-d 23:59:59');

        $penjualanModel = new PenjualanModel();
        $pembelianModel = new PembelianModel();
        $produkModel    = new ProdukModel();

        $penjualanHariIni = $penjualanModel
            ->selectSum('total_akhir', 'total')
            ->where('status', 'selesai')
            ->where('tanggal_penjualan >=', $hariIniMulai)
            ->where('tanggal_penjualan <=', $hariIniAkhir)
            ->get()
            ->getRowArray();

        $pembelianHariIni = $pembelianModel
            ->selectSum('total', 'total')
            ->where('tanggal_pembelian >=', $hariIniMulai)
            ->where('tanggal_pembelian <=', $hariIniAkhir)
            ->get()
            ->getRowArray();

        $totalProduk = $produkModel->countAllResults();
        $stokKritis  = $produkModel->where('stok <= stok_minimum', null, false)->countAllResults();

        return view('dashboard/index', [
            'title'                => 'Dashboard — POS Fusion',
            'peran'                => $peran,
            'penjualan_hari_ini'   => (float) ($penjualanHariIni['total'] ?? 0),
            'pembelian_hari_ini'   => (float) ($pembelianHariIni['total'] ?? 0),
            'total_produk'         => $totalProduk,
            'stok_kritis'          => $stokKritis,
        ]);
    }
}