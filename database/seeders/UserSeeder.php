<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@swissmorris.com'],
            [
                'name' => 'Admin',
                'password' => 'swissmorris@01',
                'role' => 'admin',
                'status' => 1,
            ]
        );
    }
}
