<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Konser',
                'email' => 'admin@konser.com',
                'password' => 'password123',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Tiket',
                'email' => 'petugas@konser.com',
                'password' => 'password123',
                'role' => 'petugas',
            ],
            [
                'name' => 'Event Organizer',
                'email' => 'event@konser.com',
                'password' => 'password123',
                'role' => 'event',
            ],
            [
                'name' => 'Pengguna Konser',
                'email' => 'user@konser.com',
                'password' => 'password123',
                'role' => 'user',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                ]
            );
        }
    }
}