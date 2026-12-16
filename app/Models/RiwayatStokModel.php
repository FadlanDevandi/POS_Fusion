<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatStokModel extends Model
{
    protected $table         = 'riwayat_stok';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'produk_id', 'pengguna_id', 'jenis', 'jumlah',
        'stok_sebelum', 'stok_sesudah', 'tipe_referensi',
        'referensi_id', 'catatan', 'dibuat_pada',
    ];
}