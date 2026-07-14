<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Urutan penting karena ada foreign key constraint
        $this->call('UsersSeeder');
        $this->call('CategoriesSeeder');
        $this->call('PlacesSeeder');
        $this->call('ReviewsSeeder');
        $this->call('FavoritesSeeder');
    }
}
