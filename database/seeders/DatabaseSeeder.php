<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin permanen tanpa register
        User::create([
            'name' => 'admin',
            'email' => 'admin@sivemas.com', // Email formal untuk login
            'password' => Hash::make('admin123'),
            'role' => 'admin', // Role Admin
        ]);
    }
}