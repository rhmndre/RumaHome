<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    //Mengirimkan seeder untuk membuat data dummy
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            
        ]);
    }
}
