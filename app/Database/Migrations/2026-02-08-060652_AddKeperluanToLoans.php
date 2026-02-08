<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKeperluanToLoans extends Migration
{
    public function up()
{
    $this->forge->addColumn('loans', [
        'keperluan' => [
            'type' => 'TEXT',
            'null' => true,
            'after' => 'peminjam_kelas'
        ]
    ]);
}

public function down()
{
    $this->forge->dropColumn('loans', 'keperluan');
}
}
