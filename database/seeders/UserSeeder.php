<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fixit.test'],
            [
                'name' => 'Admin FixIT',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'teknisi@fixit.test'],
            [
                'name' => 'Budi Teknisi',
                'password' => Hash::make('password'),
                'role' => 'teknisi',
            ]
        );
    }
}
