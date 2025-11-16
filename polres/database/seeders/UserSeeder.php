<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::create([
            'username' => 'admin',
            'password' => Hash::make('123456'),
            'role'     => 'admin',
        ]);

        // Pegawai dummy
        User::create([
            'username' => 'pegawai1',
            'password' => Hash::make('123456'),
            'role'     => 'pegawai',
        ]);

        User::create([
            'username' => 'pegawai2',
            'password' => Hash::make('123456'),
            'role'     => 'pegawai',
        ]);
    }
}
