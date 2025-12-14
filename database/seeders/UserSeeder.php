<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User staff
        User::updateOrCreate(
            ['email' => 'staff@gmail.com'],
            [
                'name' => 'staff',
                'no_hp' => '081234567890',
                'role' => 'staff',
                'password' => Hash::make('staffID'),
            ]
        );

        // User admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'admin',
                'no_hp' => '081234567891',
                'role' => 'admin',
                'password' => Hash::make('adminID'),
            ]
        );
    }
}
