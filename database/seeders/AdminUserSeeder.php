<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pbesi.org'], // Kita ubah pakai email agar lebih standar
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('pbesi2026') // Password otomatis dienkripsi (hashing)
            ]
        );
    }
}
