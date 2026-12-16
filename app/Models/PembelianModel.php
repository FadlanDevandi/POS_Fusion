<?php

namespace App\Models;

use CodeIgniter\Model;

class PembelianModel extends Model
{
    protected $table         = 'pembelian';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'no_pembelian', 'pemasok_id', 'pengguna_id', 'tanggal_pembelian', 'total', 'status',
    ];
}