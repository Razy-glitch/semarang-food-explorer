<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'       => 'Admin Kuliner',
                'email'      => 'admin@kuliner.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Budi Santoso',
                'email'      => 'budi@example.com',
                'password'   => password_hash('budi123', PASSWORD_DEFAULT),
                'role'       => 'contributor',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Siti Rahayu',
                'email'      => 'siti@example.com',
                'password'   => password_hash('siti123', PASSWORD_DEFAULT),
                'role'       => 'contributor',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Dewi Anggraini',
                'email'      => 'dewi@example.com',
                'password'   => password_hash('dewi123', PASSWORD_DEFAULT),
                'role'       => 'contributor',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
