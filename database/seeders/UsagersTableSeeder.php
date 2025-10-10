<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsagersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usagers')->insert([
        [
            'login' => 'adminuser',
            'email' => 'admin@example.com',
            'password' => Hash::make('Admin1234'),
            'is_admin' => true,
            'avatar' => 'admin.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'prof_dave',
            'email' => 'prof_dave@example.com', // ou null
            'password' => Hash::make('prof123'),
            'is_admin' => false,
            'avatar' => 'avatars/prof1.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'prof_marie',
            'email' => 'prof_marie@example.com', // ou null
            'password' => Hash::make('prof234'),
            'is_admin' => false,
            'avatar' => 'avatars/prof2.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'etud_jean',
            'email' => 'etud_jean@example.com', // ou null
            'password' => Hash::make('etud123'),
            'is_admin' => false,
            'avatar' => 'avatars/etudiant1.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'etud_sophie',
            'email' => 'etud_sophie@example.com', // ou null
            'password' => Hash::make('etud234'),
            'is_admin' => false,
            'avatar' => 'avatars/etudiant2.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    }
}
