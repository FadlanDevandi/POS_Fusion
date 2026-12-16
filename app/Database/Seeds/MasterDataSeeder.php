<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $db  = $this->db;

        // Ambil ID pengguna admin atau kasir/gudang sebagai pencatat riwayat stok awal
        $user = $db->table('pengguna')
            ->whereIn('peran', ['admin', 'staf_gudang'])
            ->orderBy('id', 'ASC')
            ->get()
            ->getRowArray();
        $penggunaId = $user['id'] ?? 1;

        // 1. Kategori
        $kategoriData = [
            ['nama' => 'Minuman', 'deskripsi' => 'Kopi, teh, air mineral, dan minuman kemasan'],
            ['nama' => 'Makanan Ringan', 'deskripsi' => 'Snack, roti, biskuit, dan camilan'],
            ['nama' => 'Kebutuhan Pokok', 'deskripsi' => 'Beras, gula, minyak goreng, dan bahan harian'],
        ];

        $kategoriMap = [];
        foreach ($kategoriData as $kat) {
            $existing = $db->table('kategori')->where('nama', $kat['nama'])->get()->getRowArray();
            if ($existing) {
                $kategoriMap[$kat['nama']] = (int) $existing['id'];
            } else {
                $db->table('kategori')->insert($kat);
                $kategoriMap[$kat['nama']] = (int) $db->insertID();
            }
        }

        // 2. Pemasok
        $pemasokData = [
            ['nama' => 'PT Sumber Makmur Jaya', 'telepon' => '081234567890', 'alamat' => 'Jl. Raya Lenteng Agung No. 12, Jakarta Selatan'],
            ['nama' => 'CV Mitra Niaga Sejahtera', 'telepon' => '085678901234', 'alamat' => 'Jl. Margonda Raya No. 45, Depok'],
        ];

        foreach ($pemasokData as $sup) {
            $exists = $db->table('pemasok')->where('nama', $sup['nama'])->countAllResults();
            if ($exists === 0) {
                $db->table('pemasok')->insert($sup);
            }
        }

        // 3. Pelanggan
        $pelangganData = [
            ['nama' => 'Budi Santoso', 'telepon' => '081122334455', 'alamat' => 'Jagakarsa, Jakarta Selatan', 'dibuat_pada' => $now],
            ['nama' => 'Siti Rahmawati', 'telepon' => '082233445566', 'alamat' => 'Lenteng Agung, Jakarta Selatan', 'dibuat_pada' => $now],
        ];

        foreach ($pelangganData as $plg) {
            $exists = $db->table('pelanggan')->where('nama', $plg['nama'])->countAllResults();
            if ($exists === 0) {
                $db->table('pelanggan')->insert($plg);
            }
        }

        // 4. Produk berstok + riwayat stok awal (jika produk belum ada)
        $produkData = [
            [
                'kategori_id'  => $kategoriMap['Minuman'] ?? 1,
                'kode_produk'  => 'PRD-001',
                'nama'         => 'Kopi Susu Gula Aren 250ml',
                'harga_beli'   => 9000.00,
                'harga_jual'   => 14000.00,
                'stok'         => 25,
                'stok_minimum' => 5,
                'satuan'       => 'botol',
                'dibuat_pada'  => $now,
                'diubah_pada'  => $now,
            ],
            [
                'kategori_id'  => $kategoriMap['Minuman'] ?? 1,
                'kode_produk'  => 'PRD-002',
                'nama'         => 'Air Mineral Botol 600ml',
                'harga_beli'   => 2500.00,
                'harga_jual'   => 4000.00,
                'stok'         => 4, // sengaja di bawah stok_minimum (5) untuk menguji badge stok menipis
                'stok_minimum' => 5,
                'satuan'       => 'botol',
                'dibuat_pada'  => $now,
                'diubah_pada'  => $now,
            ],
            [
                'kategori_id'  => $kategoriMap['Makanan Ringan'] ?? 1,
                'kode_produk'  => 'PRD-003',
                'nama'         => 'Croissant Butter Original',
                'harga_beli'   => 10000.00,
                'harga_jual'   => 16000.00,
                'stok'         => 15,
                'stok_minimum' => 4,
                'satuan'       => 'pcs',
                'dibuat_pada'  => $now,
                'diubah_pada'  => $now,
            ],
            [
                'kategori_id'  => $kategoriMap['Kebutuhan Pokok'] ?? 1,
                'kode_produk'  => 'PRD-004',
                'nama'         => 'Minyak Goreng Kemasan 1L',
                'harga_beli'   => 15000.00,
                'harga_jual'   => 18500.00,
                'stok'         => 30,
                'stok_minimum' => 6,
                'satuan'       => ' pouch',
                'dibuat_pada'  => $now,
                'diubah_pada'  => $now,
            ],
        ];

        foreach ($produkData as $prd) {
            $prd['satuan'] = trim($prd['satuan']);
            $existingProduk = $db->table('produk')
                ->where('kode_produk', $prd['kode_produk'])
                ->get()
                ->getRowArray();

            if (! $existingProduk) {
                $db->table('produk')->insert($prd);
                $produkId = (int) $db->insertID();
                $stokAwal = (int) $prd['stok'];

                if ($stokAwal > 0) {
                    $db->table('riwayat_stok')->insert([
                        'produk_id'      => $produkId,
                        'pengguna_id'    => $penggunaId,
                        'jenis'          => 'masuk',
                        'jumlah'         => $stokAwal,
                        'stok_sebelum'   => 0,
                        'stok_sesudah'   => $stokAwal,
                        'tipe_referensi' => 'seeder_awal',
                        'referensi_id'   => null,
                        'catatan'        => 'Stok awal dari MasterDataSeeder',
                        'dibuat_pada'    => $now,
                    ]);
                }
            }
        }
    }
}