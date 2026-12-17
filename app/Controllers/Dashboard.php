<?php

namespace App\Controllers;

use App\Models\PembelianModel;
use App\Models\PenjualanModel;
use App\Models\ProdukModel;

class Dashboard extends BaseController
{
        public function index()
    {
        $penjualanModel = new PenjualanModel();
        $produkModel    = new ProdukModel();

        $penjualanHariIni = $penjualanModel
            ->selectSum('total_akhir', 'total')
            ->where('status', 'selesai')
            ->where('tanggal_penjualan >=', date('Y-m-d 00:00:00'))
            ->where('tanggal_penjualan <=', date('Y-m-d 23:59:59'))
            ->get()
            ->getRowArray();

        $jumlahTransaksi = $penjualanModel
            ->where('status', 'selesai')
            ->countAllResults();

        $transaksiTerbaru = $penjualanModel
            ->select('*, total_akhir AS total, tanggal_penjualan AS tanggal')
            ->orderBy('tanggal_penjualan', 'DESC')
            ->findAll(5);

        $totalProduk = $produkModel->countAllResults();

        $produkMenipis = $produkModel
            ->where('stok <= stok_minimum', null, false)
            ->orderBy('stok', 'ASC')
            ->findAll();

        return view('dashboard/index', [
            'title'                 => 'Dashboard — POS Fusion',
            'totalProduk'           => $totalProduk,
            'totalPenjualanHariIni' => (float) ($penjualanHariIni['total'] ?? 0),
            'jumlahTransaksi'       => $jumlahTransaksi,
            'stokMenipis'           => count($produkMenipis),
            'transaksiTerbaru'      => $transaksiTerbaru,
            'produkMenipisList'     => $produkMenipis,
        ]);
    }
}