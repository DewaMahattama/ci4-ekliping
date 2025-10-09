<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKlipingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'nama_media' => [
                'type'       => 'ENUM',
                'constraint' => ['Koran Buleleng', 'Radar Bali', 'Bali Post', 'Tribun Bali', 'Nusa Bali']
            ],
            'kategori' => [
                'type'       => 'ENUM',
                'constraint' => ['Olahraga', 'Pendidikan', 'Pemerintahan', 'Kesehatan', 'Ekonomi']
            ],
            'sub_kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true
            ],
            'tanggal' => [
                'type' => 'DATE',
                'null' => true
            ],
            'judul' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true
            ],
            'isi' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'link' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true
            ],
            'gambar_path' => [
                'type'       => 'TEXT',
                'constraint' => 255,
                'null'       => true
            ],
            'ocr_text' => [
                'type' => 'LONGTEXT',
                'null' => true
            ],
            'klasifikasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true
            ],
            'media_type' => [
                'type'       => 'ENUM',
                'constraint' => ['online', 'offline'],
                'default'    => 'online'
            ],
            'pdf_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => true
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => true
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('klipings');
    }

    public function down()
    {
        $this->forge->dropTable('klipings');
    }
}
