<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();


        // Profile::create([
        // 'nama' => 'Nama Perusahaan',
        // 'tentang_kami' => 'Deskripsi singkat perusahaan.',
        // "no_hp" => "1234567890",
        // 'logo' => 'logo.png',
        // 'alamat' => 'Jl. Contoh No. 123',
        // 'email' => 'contact@contoh.com']);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
        ]);
    }
}
