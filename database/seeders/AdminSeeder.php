<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    // Menjalankan seeder untuk membuat admin
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rumahome.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );
    }
}
