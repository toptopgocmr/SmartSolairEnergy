<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@smartsolarenergyafrica.com'],
            [
                'name' => 'Admin SSEA',
                'phone' => '+225 00 00 00 00',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'actif' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'agent@smartsolarenergyafrica.com'],
            [
                'name' => 'Agent Terrain',
                'phone' => '+225 01 01 01 01',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'actif' => true,
            ]
        );
    }
}
