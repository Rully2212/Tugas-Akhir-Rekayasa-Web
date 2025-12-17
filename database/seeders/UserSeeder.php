<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Pastikan model User diimpor

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Pastikan tabel users kosong sebelum diisi (opsional, tapi disarankan)
        // DB::table('users')->truncate(); 

        User::create([
            'name' => 'Admin Default',
            'email' => 'admin@default.com',
            'password' => Hash::make('secretapp'), // Password yang akan digunakan untuk login
            // 'email_verified_at' => now(), // Tambahkan ini jika diperlukan
        ]);

        // Anda juga bisa menambahkan data default untuk Kategori di sini
        // \App\Models\Kategori::create(['nama_kategori' => 'Elektronik']);
    }
}