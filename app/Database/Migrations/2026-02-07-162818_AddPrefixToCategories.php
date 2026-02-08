<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPrefixToCategories extends Migration
{
    public function up()
    {
        $this->forge->addColumn('categories', [
            'prefix' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
                'after'      => 'nama_kategori', // Taruh setelah nama kategori
            ]
        ]);
    }
    public function down()
    {
        $this->forge->dropColumn('categories', 'prefix');
    }
}
