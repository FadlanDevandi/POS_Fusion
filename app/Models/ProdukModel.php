<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kategori_id', 'kode_produk', 'nama',
        'harga_beli', 'harga_jual', 'stok', 'stok_minimum',
        'satuan', 'dibuat_pada', 'diubah_pada',
    ];

    public function getWithKategori()
    {
        return $this->select('produk.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->orderBy('produk.id', 'DESC')
            ->findAll();
    }
}