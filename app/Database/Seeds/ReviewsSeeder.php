<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReviewsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id'    => 2, // Budi Santoso
                'place_id'   => 1, // Restoran Padang Sederhana
                'rating'     => 5,
                'komentar'   => 'Makanannya enak banget! Rendangnya juara, kuah gulainya kental dan gurih. Harga juga sangat terjangkau. Wajib dicoba!',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 3, // Siti Rahayu
                'place_id'   => 1, // Restoran Padang Sederhana
                'rating'     => 4,
                'komentar'   => 'Masakan Padang yang otentik, bumbunya pas dan tidak terlalu pedas. Pelayanan ramah dan tempat bersih.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 4, // Dewi Anggraini
                'place_id'   => 2, // Ayam Bakar Mas Budi
                'rating'     => 5,
                'komentar'   => 'Ayam bakarnya empuk dan bumbu meresap sempurna. Sambelnya juga mantap! Jadi favorit keluarga kami.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2, // Budi Santoso
                'place_id'   => 3, // Warung Bu Siti
                'rating'     => 4,
                'komentar'   => 'Warung sederhana tapi masakannya enak sekali. Sayur lodeh dan tempe bacem di sini beda dari yang lain.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 3, // Siti Rahayu
                'place_id'   => 4, // Kopi Nusantara
                'rating'     => 5,
                'komentar'   => 'Kopi single origin Flores-nya luar biasa! Ambiance cafe nyaman untuk kerja atau ngobrol santai. Highly recommended!',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 4, // Dewi Anggraini
                'place_id'   => 4, // Kopi Nusantara
                'rating'     => 4,
                'komentar'   => 'Tempatnya estetik dan kopinya berkualitas. Cemilan croissant-nya juga enak. Harga sedikit mahal tapi sebanding.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2, // Budi Santoso
                'place_id'   => 5, // Bakso Pak Kumis
                'rating'     => 5,
                'komentar'   => 'Bakso terenak yang pernah saya makan! Kuahnya bening tapi gurih banget, baksonya kenyal dan besar. Antri panjang tapi worth it!',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 3, // Siti Rahayu
                'place_id'   => 6, // Sate Madura Cak Ali
                'rating'     => 5,
                'komentar'   => 'Sate kambingnya empuk tidak bau, bumbu kacangnya khas dan nikmat. Sudah langganan dari dulu!',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 4, // Dewi Anggraini
                'place_id'   => 6, // Sate Madura Cak Ali
                'rating'     => 4,
                'komentar'   => 'Porsi cukup banyak dan harga ramah di kantong. Sate ayamnya juga tidak kalah enak dari sate kambingnya.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('reviews')->insertBatch($data);
    }
}
