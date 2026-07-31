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
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@rfp.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'department' => 'IT',
        ]);

        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@rfp.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
            'department' => 'Engineering',
        ]);
    }
}
