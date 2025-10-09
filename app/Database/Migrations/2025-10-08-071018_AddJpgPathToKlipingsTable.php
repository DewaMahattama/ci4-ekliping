<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJpgPathToKlipingsTable extends Migration
{
    public function up()
    {
        $fields = [
            'jpg_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'pdf_path' // posisi kolom setelah pdf_path
            ],
        ];
        $this->forge->addColumn('klipings', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('klipings', 'jpg_path');
    }
}
