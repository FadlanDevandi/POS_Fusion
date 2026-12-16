<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPembelianModel extends Model
{
    protected $table         = 'detail_pembelian';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'pembelian_id', 'produk_id', 'jumlah', 'harga_beli', 'subtotal',
    ];
}