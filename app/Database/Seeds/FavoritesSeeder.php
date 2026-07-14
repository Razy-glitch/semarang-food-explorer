<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FavoritesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id'    => 2, // Budi Santoso
                'place_id'   => 1, // Restoran Padang Sederhana
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2, // Budi Santoso
                'place_id'   => 5, // Bakso Pak Kumis
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 3, // Siti Rahayu
                'place_id'   => 4, // Kopi Nusantara
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 3, // Siti Rahayu
                'place_id'   => 6, // Sate Madura Cak Ali
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 4, // Dewi Anggraini
                'place_id'   => 2, // Ayam Bakar Mas Budi
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 4, // Dewi Anggraini
                'place_id'   => 7, // Toko Roti Dewi
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('favorites')->insertBatch($data);
    }
}
