<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Gugus;
use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Super Admin
        User::create([
            'username_nim' => 'PIT2025',
            'name' => 'Tech Lead PIT',
            'role' => 'super_admin',
            'password' => Hash::make('password123'), // Password untuk test
        ]);

        // 2. Buat Data Gugus
        $gugus = Gugus::create([
            'nama_gugus' => 'Gugus 01 - Soedirman',
        ]);

        // 3. Buat Data Mahasiswa Baru
        Mahasiswa::create([
            'nim' => '250102030',
            'nama_lengkap' => 'Maba Dummy Pertama',
            'gugus_id' => $gugus->id,
            'tanggal_lahir' => '2006-06-30', 
            'password_hash' => Hash::make('30062006'), 
            'qr_token' => Str::random(16), 
            'poin_disiplin' => 100,
            'poin_keaktifan' => 0,
        ]);
    }
}