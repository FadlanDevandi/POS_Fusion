<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table            = 'pengguna';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_lengkap',
        'nama_pengguna',
        'kata_sandi',
        'peran',
        'aktif',
        'dibuat_pada',
    ];
}