<?php

namespace Database\Seeders;

use App\Models\category;
use App\Models\Posts;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Adrian Pastrana',
            'email' => 'adrianpastrana@gmail.com',
            'password' => bcrypt('adrian123'),
        ]);
        category::factory(5)->create();
        Posts::factory(50)->create();
    }
}
