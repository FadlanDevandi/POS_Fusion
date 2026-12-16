<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table         = 'penjualan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'no_faktur', 'pengguna_id', 'pelanggan_id',
        'tanggal_penjualan', 'total', 'diskon',
        'total_akhir', 'jumlah_bayar', 'kembalian',
        'metode_pembayaran', 'status',
    ];
}