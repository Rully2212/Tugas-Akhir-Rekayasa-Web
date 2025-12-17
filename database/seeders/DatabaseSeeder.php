<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            // Panggil seeder user admin Anda di sini
            AdminUserSeeder::class, 
            // Tambahkan seeder KategoriSeeder::class, dan PelangganSeeder::class jika Anda membuatnya.
        ]);
    }
}