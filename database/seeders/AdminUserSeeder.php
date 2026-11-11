<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Helpdesk',
            'email' => 'admin@helpdesk.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Contoh',
            'email' => 'user@helpdesk.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}