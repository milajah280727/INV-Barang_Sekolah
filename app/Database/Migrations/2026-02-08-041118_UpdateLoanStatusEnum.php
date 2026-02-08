<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateLoanStatusEnum extends Migration
{
    public function up()
{
    // Hapus kolom lama dan buat baru dengan enum baru (Cara mudah update enum di CI4/MySQL)
    $this->forge->modifyColumn('loans', [
        'status_peminjaman' => [
            'type' => 'ENUM',
            'constraint' => ['Pending', 'Dipinjam', 'Menunggu Pengembalian', 'Selesai', 'Ditolak'],
            'default' => 'Pending',
        ]
    ]);
}

public function down()
{
    // Revert the enum column to previous state if needed
    $this->forge->modifyColumn('loans', [
        'status_peminjaman' => [
            'type' => 'ENUM',
            'constraint' => ['Pending', 'Approved', 'Returned', 'Rejected'],
            'default' => 'Pending',
        ]
    ]);
}
}