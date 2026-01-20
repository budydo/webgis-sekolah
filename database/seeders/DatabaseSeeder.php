<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Super User
        User::factory()->superUser()->create([
            'name' => 'Admin Super User',
            'email' => 'admin@webgis.local',
            'password' => bcrypt('password123'),
        ]);

        // Create Staff User
        User::factory()->staff()->create([
            'name' => 'Petugas Biasa',
            'email' => 'staff@webgis.local',
            'password' => bcrypt('password123'),
        ]);

        $this->call([
            SchoolSeeder::class,
        ]);
    }
}
