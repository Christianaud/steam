<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usagers')->insert([
        [
            'email' => 'admin',
            'password' => Hash::make('Admin1234'),
            'is_admin' => true,
            'avatar' => 'admin.png',
        ],
        [
            'email' => 'user1',
            'password' => Hash::make('User1234'),
            'is_admin' => false,
            'avatar' => 'user1.png',
        ],
    ]);
    }
}
