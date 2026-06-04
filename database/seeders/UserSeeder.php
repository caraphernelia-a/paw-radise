<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin account
        User::updateOrCreate(
            ['email' => 'admin@pawradise.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Seed users who are customer names in the screenshots
        $customers = [
            'Abel', 'Nanda', 'Rizky', 'Dewi', 'Caca',
            'Budi', 'Ani', 'Eko', 'Farhan', 'Gita', 'Hadi', 'Indah'
        ];

        foreach ($customers as $name) {
            User::updateOrCreate(
                ['email' => strtolower($name) . '@example.com'],
                [
                    'name' => $name,
                    'password' => Hash::make('password123'),
                    'role' => 'customer',
                ]
            );
        }
    }
}
