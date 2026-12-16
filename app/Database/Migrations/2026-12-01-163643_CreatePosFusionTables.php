<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePosFusionTables extends Migration
{
    public function up()
    {
        // 1. pengguna
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 100],
            'nama_pengguna'=> ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'kata_sandi'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'peran'        => ['type' => 'ENUM', 'constraint' => ['admin', 'kasir', 'staf_gudang', 'owner']],
            'aktif'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'dibuat_pada'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pengguna');

        // 2. kategori
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'deskripsi' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kategori');

        // 3. pelanggan
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'telepon'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'alamat'      => ['type' => 'TEXT', 'null' => true],
            'dibuat_pada' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pelanggan');

        // 4. pemasok
        $this->forge->addField([
            'id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'telepon' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'alamat'  => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pemasok');

        // 5. produk
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kategori_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode_produk'  => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'harga_beli'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'harga_jual'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'stok'         => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'stok_minimum' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'satuan'       => ['type' => 'VARCHAR', 'constraint' => 30],
            'dibuat_pada'  => ['type' => 'DATETIME', 'null' => true],
            'diubah_pada'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kategori_id', 'kategori', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('produk');

        // 6. penjualan
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'no_faktur'         => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'pengguna_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'pelanggan_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tanggal_penjualan' => ['type' => 'DATETIME'],
            'total'             => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'diskon'            => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'total_akhir'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'jumlah_bayar'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'kembalian'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'metode_pembayaran' => ['type' => 'VARCHAR', 'constraint' => 30],
            'status'            => ['type' => 'ENUM', 'constraint' => ['selesai', 'batal'], 'default' => 'selesai'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pengguna_id', 'pengguna', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('pelanggan_id', 'pelanggan', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('penjualan');

        // 7. detail_penjualan
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'penjualan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'produk_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jumlah'       => ['type' => 'INT', 'constraint' => 11],
            'harga'        => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '12,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('penjualan_id', 'penjualan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('detail_penjualan');

        // 8. pembelian
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'no_pembelian'      => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'pemasok_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'pengguna_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tanggal_pembelian' => ['type' => 'DATETIME'],
            'total'             => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'status'            => ['type' => 'ENUM', 'constraint' => ['selesai', 'batal'], 'default' => 'selesai'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pemasok_id', 'pemasok', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('pengguna_id', 'pengguna', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('pembelian');

        // 9. detail_pembelian
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pembelian_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'produk_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jumlah'       => ['type' => 'INT', 'constraint' => 11],
            'harga_beli'   => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '12,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pembelian_id', 'pembelian', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('detail_pembelian');

        // 10. riwayat_stok
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'produk_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'pengguna_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jenis'          => ['type' => 'ENUM', 'constraint' => ['masuk', 'keluar', 'penyesuaian']],
            'jumlah'         => ['type' => 'INT', 'constraint' => 11],
            'stok_sebelum'   => ['type' => 'INT', 'constraint' => 11],
            'stok_sesudah'   => ['type' => 'INT', 'constraint' => 11],
            'tipe_referensi' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'referensi_id'   => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'catatan'        => ['type' => 'TEXT', 'null' => true],
            'dibuat_pada'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('pengguna_id', 'pengguna', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('riwayat_stok');
    }

    public function down()
    {
        $this->forge->dropTable('riwayat_stok', true);
        $this->forge->dropTable('detail_pembelian', true);
        $this->forge->dropTable('pembelian', true);
        $this->forge->dropTable('detail_penjualan', true);
        $this->forge->dropTable('penjualan', true);
        $this->forge->dropTable('produk', true);
        $this->forge->dropTable('pemasok', true);
        $this->forge->dropTable('pelanggan', true);
        $this->forge->dropTable('kategori', true);
        $this->forge->dropTable('pengguna', true);
    }
}