<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKendaraanDinas extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nomor_polisi' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
            ],
            'jenis' => [
                'type' => 'VARCHAR',
                'constraint' => 60,
            ],
            'merk' => [
                'type' => 'VARCHAR',
                'constraint' => 80,
            ],
            'tipe' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'tahun' => [
                'type' => 'YEAR',
                'null' => true,
            ],
            'warna' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'nomor_rangka' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'nomor_mesin' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'kondisi' => [
                'type' => 'VARCHAR',
                'constraint' => 40,
                'default' => 'Baik',
            ],
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 40,
                'default' => 'Tersedia',
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nomor_polisi');
        $this->forge->createTable('kendaraan_dinas');
    }

    public function down()
    {
        $this->forge->dropTable('kendaraan_dinas');
    }
}
