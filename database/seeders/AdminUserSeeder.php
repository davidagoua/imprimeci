<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@imprimeci.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'actif' => true,
        ]);

        User::create([
            'name' => 'Commercial Test',
            'email' => 'commercial@imprimeci.com',
            'password' => Hash::make('password'),
            'role' => 'commercial',
            'actif' => true,
        ]);
    }
}
