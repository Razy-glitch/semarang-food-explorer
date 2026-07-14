<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PlacesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'category_id' => 1, // Restoran
                'nama_tempat' => 'Restoran Padang Sederhana',
                'alamat'      => 'Jl. Jenderal Sudirman No. 10, Padang, Sumatera Barat',
                'deskripsi'   => 'Restoran Padang autentik dengan berbagai pilihan lauk pauk khas Minangkabau yang lezat dan terjangkau.',
                'foto'        => 'restoran_padang.jpg',
                'latitude'    => '-0.9471',
                'longitude'   => '100.4172',
                'status'      => 'approved',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 1, // Restoran
                'nama_tempat' => 'Ayam Bakar Mas Budi',
                'alamat'      => 'Jl. Gatot Subroto No. 45, Jakarta Selatan, DKI Jakarta',
                'deskripsi'   => 'Spesialis ayam bakar dengan bumbu rempah pilihan, tersedia berbagai menu olahan ayam yang menggugah selera.',
                'foto'        => 'ayam_bakar.jpg',
                'latitude'    => '-6.2354',
                'longitude'   => '106.8221',
                'status'      => 'approved',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 2, // Warung Makan
                'nama_tempat' => 'Warung Bu Siti',
                'alamat'      => 'Jl. Malioboro No. 88, Yogyakarta, DI Yogyakarta',
                'deskripsi'   => 'Warung makan sederhana dengan cita rasa masakan Jawa yang khas, harga bersahabat dan porsi generous.',
                'foto'        => 'warung_bu_siti.jpg',
                'latitude'    => '-7.7928',
                'longitude'   => '110.3656',
                'status'      => 'approved',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 3, // Cafe
                'nama_tempat' => 'Kopi Nusantara',
                'alamat'      => 'Jl. Braga No. 22, Bandung, Jawa Barat',
                'deskripsi'   => 'Cafe modern dengan konsep lokal yang menyajikan berbagai varian kopi single origin Nusantara dan cemilan.',
                'foto'        => 'kopi_nusantara.jpg',
                'latitude'    => '-6.9175',
                'longitude'   => '107.6191',
                'status'      => 'approved',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 4, // Street Food
                'nama_tempat' => 'Bakso Pak Kumis',
                'alamat'      => 'Jl. Pemuda No. 5, Semarang, Jawa Tengah',
                'deskripsi'   => 'Bakso legendaris dengan kuah kaldu sapi yang gurih dan bakso kenyal berukuran jumbo, sudah berdiri sejak 1985.',
                'foto'        => 'bakso_pak_kumis.jpg',
                'latitude'    => '-6.9932',
                'longitude'   => '110.4203',
                'status'      => 'approved',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 4, // Street Food
                'nama_tempat' => 'Sate Madura Cak Ali',
                'alamat'      => 'Jl. Raya Darmo No. 33, Surabaya, Jawa Timur',
                'deskripsi'   => 'Sate kambing dan ayam khas Madura dengan bumbu kacang spesial, disajikan bersama lontong dan acar.',
                'foto'        => 'sate_madura.jpg',
                'latitude'    => '-7.2758',
                'longitude'   => '112.7378',
                'status'      => 'approved',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 5, // Bakery & Kue
                'nama_tempat' => 'Toko Roti Dewi',
                'alamat'      => 'Jl. Ahmad Yani No. 77, Malang, Jawa Timur',
                'deskripsi'   => 'Toko roti dan kue artisan dengan bahan-bahan berkualitas tinggi, tersedia berbagai varian roti tawar, pastry, dan kue ulang tahun.',
                'foto'        => 'toko_roti_dewi.jpg',
                'latitude'    => '-7.9666',
                'longitude'   => '112.6326',
                'status'      => 'pending',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('places')->insertBatch($data);
    }
}
