<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Asyarani',
                'email' => 'admin@puscata.ac.id',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'Eryll',
                'email' => 'petugas1@puscata.ac.id',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ],
            [
                'name' => 'Zuyaa',
                'email' => 'petugas2@puscata.ac.id',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}