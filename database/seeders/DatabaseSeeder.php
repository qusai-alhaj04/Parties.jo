<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    public function run(): void
    {
        // $this->call([CategorySeeder::class,]);
        // User::factory(20)->create();
        // Service::factory(50)->create();
        $this->call([
            AdminUserSeeder::class,
        ]);
    }
}
