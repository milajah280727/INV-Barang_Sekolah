<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDetailFieldsToLoans extends Migration
{
    public function up()
    {
        $this->forge->addColumn('loans', [
            'peminjam_name' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'after' => 'user_id'
            ],
            'peminjam_kelas' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
                'after' => 'peminjam_name'
            ],
            'jam_mulai' => [
                'type' => 'DATETIME',
                'after' => 'peminjam_kelas'
            ],
            'jam_selesai' => [
                'type' => 'DATETIME',
                'after' => 'jam_mulai'
            ],
            'status_peminjaman' => [ // Status khusus peminjaman (Pending, Approved, Returned)
                'type' => 'ENUM',
                'constraint' => ['Pending', 'Dipinjam', 'Selesai', 'Ditolak'],
                'default' => 'Pending',
                'after' => 'jam_selesai'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('loans', ['peminjam_name', 'peminjam_kelas', 'jam_mulai', 'jam_selesai', 'status_peminjaman']);
    }
}