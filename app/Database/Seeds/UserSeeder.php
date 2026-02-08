<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // [
            //     'name'     => 'Admin Sekolah',
            //     'email'    => 'admin@sekolah.com',
            //     'password' => password_hash('admin123', PASSWORD_DEFAULT), // Password: admin123
            //     'role'     => 'admin',
            // ],
            [
                'name'     => 'XII RPL 2',
                'email'    => 'RPL2@sekolah.com',
                'password' => password_hash('user123', PASSWORD_DEFAULT), // Password: user123
                'role'     => 'user',
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
