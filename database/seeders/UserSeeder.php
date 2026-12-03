<?php

namespace Database\Seeders;

use App\Models\ModelUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        ModelUser::where('role', 'pengunjung')->delete();

        $users = [
            [
                'name' => 'Administrator SmartKebun',
                'email' => 'admin@smartkebun.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Wilayah SmartKebun',
                'email' => 'petugas@smartkebun.id',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
            ],
        ];

        foreach ($users as $user) {
            ModelUser::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}