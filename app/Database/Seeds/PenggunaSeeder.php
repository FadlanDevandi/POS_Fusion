<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run()
    {
        $sekarang = date('Y-m-d H:i:s');

        $data = [
            [
                'nama_lengkap'  => 'Administrator Sistem',
                'nama_pengguna' => 'admin',
                'kata_sandi'    => password_hash('admin123', PASSWORD_DEFAULT),
                'peran'         => 'admin',
                'aktif'         => 1,
                'dibuat_pada'   => $sekarang,
            ],
            [
                'nama_lengkap'  => 'Kasir Utama',
                'nama_pengguna' => 'kasir',
                'kata_sandi'    => password_hash('kasir123', PASSWORD_DEFAULT),
                'peran'         => 'kasir',
                'aktif'         => 1,
                'dibuat_pada'   => $sekarang,
            ],
            [
                'nama_lengkap'  => 'Staf Gudang',
                'nama_pengguna' => 'gudang',
                'kata_sandi'    => password_hash('gudang123', PASSWORD_DEFAULT),
                'peran'         => 'staf_gudang',
                'aktif'         => 1,
                'dibuat_pada'   => $sekarang,
            ],
            [
                'nama_lengkap'  => 'Pemilik Toko',
                'nama_pengguna' => 'owner',
                'kata_sandi'    => password_hash('owner123', PASSWORD_DEFAULT),
                'peran'         => 'owner',
                'aktif'         => 1,
                'dibuat_pada'   => $sekarang,
            ],
        ];

        foreach ($data as $row) {
            $exists = $this->db->table('pengguna')
                ->where('nama_pengguna', $row['nama_pengguna'])
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('pengguna')->insert($row);
            }
        }
    }
}
