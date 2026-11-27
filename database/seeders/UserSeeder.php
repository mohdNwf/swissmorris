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
            ['email' => 'admin@watch.test'],
            [
                'name' => 'Admin',
                'password' => '12345678',
                'role' => 'admin',
                'status' => 1,
            ]
        );
    }
}
