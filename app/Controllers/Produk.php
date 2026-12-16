<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use App\Models\RiwayatStokModel;

class Produk extends BaseController
{
    protected ProdukModel $model;
    protected KategoriModel $kategoriModel;
    protected RiwayatStokModel $riwayatModel;

    public function __construct()
    {
        $this->model = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
        $this->riwayatModel = new RiwayatStokModel();
    }

    public function index()
    {
        return view('produk/index', [
            'title' => 'Data Produk — POS Fusion',
            'produk' => $this->model->getWithKategori(),
            'kategori' => $this->kategoriModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $kode = strtoupper(trim((string) $this->request->getPost('kode_produk')));
        $nama = trim((string) $this->request->getPost('nama'));
        $satuan = trim((string) $this->request->getPost('satuan'));

        $rules = [
            'kategori_id' => 'required|is_natural_no_zero',
            'nama' => 'required|max_length[150]',
            'harga_beli' => 'required|numeric|greater_than_equal_to[0]',
            'harga_jual' => 'required|numeric|greater_than_equal_to[0]',
            'stok' => 'required|integer|greater_than_equal_to[0]',
            'stok_minimum' => 'required|integer|greater_than_equal_to[0]',
            'satuan' => 'required|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        if ($this->model->where('kode_produk', $kode)->first()) {
            return redirect()->back()->withInput()
                ->with('error', 'Kode produk sudah digunakan.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $now = date('Y-m-d H:i:s');
            $stokAwal = (int) $this->request->getPost('stok');
            $penggunaId = (int) session()->get('pengguna_id');

            $produkId = $this->model->insert([
                'kategori_id' => $this->request->getPost('kategori_id'),
                'kode_produk' => $kode,
                'nama' => $nama,
                'harga_beli' => $this->request->getPost('harga_beli'),
                'harga_jual' => $this->request->getPost('harga_jual'),
                'stok' => $stokAwal,
                'stok_minimum' => $this->request->getPost('stok_minimum'),
                'satuan' => $satuan,
                'dibuat_pada' => $now,
                'diubah_pada' => $now,
            ], true);

            if (!$produkId) {
                throw new \RuntimeException('Produk gagal disimpan.');
            }

            // Catat stok awal ke riwayat jika jumlahnya lebih dari 0.
            if ($stokAwal > 0) {
                $this->riwayatModel->insert([
                    'produk_id' => $produkId,
                    'pengguna_id' => $penggunaId,
                    'jenis' => 'masuk',
                    'jumlah' => $stokAwal,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $stokAwal,
                    'tipe_referensi' => 'produk',
                    'referensi_id' => $produkId,
                    'catatan' => 'Stok awal produk',
                    'dibuat_pada' => $now,
                ]);
            }

            $db->transCommit();

            return redirect()->to('/produk')
                ->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', 'Gagal menambahkan produk: ' . $e->getMessage());
        }
    }

    public function update($id)
    {
        $produk = $this->model->find($id);

        if (!$produk) {
            return redirect()->to('/produk')
                ->with('error', 'Produk tidak ditemukan.');
        }

        $kode = strtoupper(trim((string) $this->request->getPost('kode_produk')));
        $rules = [
            'kategori_id' => 'required|is_natural_no_zero',
            'nama' => 'required|max_length[150]',
            'harga_beli' => 'required|numeric|greater_than_equal_to[0]',
            'harga_jual' => 'required|numeric|greater_than_equal_to[0]',
            'stok_minimum' => 'required|integer|greater_than_equal_to[0]',
            'satuan' => 'required|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $kodeLain = $this->model
            ->where('kode_produk', $kode)
            ->where('id !=', $id)
            ->first();

        if ($kodeLain) {
            return redirect()->back()->withInput()
                ->with('error', 'Kode produk sudah digunakan.');
        }

        $berhasil = $this->model->update($id, [
            'kategori_id' => $this->request->getPost('kategori_id'),
            'kode_produk' => $kode,
            'nama' => trim((string) $this->request->getPost('nama')),
            'harga_beli' => $this->request->getPost('harga_beli'),
            'harga_jual' => $this->request->getPost('harga_jual'),
            'stok_minimum' => $this->request->getPost('stok_minimum'),
            'satuan' => trim((string) $this->request->getPost('satuan')),
            'diubah_pada' => date('Y-m-d H:i:s'),
        ]);

        if (!$berhasil) {
            return redirect()->back()->withInput()
                ->with('error', 'Data produk gagal diperbarui.');
        }

        return redirect()->to('/produk')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $this->model->delete($id);

            return redirect()->to('/produk')
                ->with('success', 'Produk berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/produk')
                ->with('error', 'Produk tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi/stok.');
        }
    }
}
