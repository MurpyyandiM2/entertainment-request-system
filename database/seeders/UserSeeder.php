<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel users dulu agar tidak duplikat saat dijalankan ulang
        User::truncate();

        $users = [
            [
                'name' => 'System Administrator',
                'username' => 'admin',
                'password' => Hash::make('123456'),
                'role' => 'Admin',
                'department' => 'Executive Office',
            ],
            [
                'name' => 'Murpyyandi Muslih',
                'username' => 'murphy',
                'password' => Hash::make('123456'),
                'role' => 'staff',
                'department' => 'Finance',
            ],
            [
                'name' => 'Axel',
                'username' => 'axel',
                'password' => Hash::make('123456'),
                'role' => 'staff',
                'department' => 'Legran',
            ],
            [
                'name' => 'Budi Santoso',
                'username' => 'budi',
                'password' => Hash::make('123456'),
                'role' => 'Head of Department',
                'department' => 'Finance',
            ],
            [
                'name' => 'Dewi Lestari',
                'username' => 'dewi',
                'password' => Hash::make('123456'),
                'role' => 'Head of Department',
                'department' => 'Legran',
            ],
            [
                'name' => 'Handrianto Tjiptogarsono',
                'username' => 'handrianto',
                'password' => Hash::make('123456'),
                'role' => 'Financial Controller',
                'department' => 'Finance',
            ],
            [
                'name' => 'General Manager',
                'username' => 'gm',
                'password' => Hash::make('123456'),
                'role' => 'General Manager',
                'department' => 'Executive Office',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}