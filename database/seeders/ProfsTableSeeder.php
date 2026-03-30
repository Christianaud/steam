<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profs')->insert([
        [ 'nom' => 'Smith', 'prenom' => 'Dave', 'created_at' => now(), 'updated_at' => now()],
        [ 'nom' => 'Dupont', 'prenom' => 'Marie', 'created_at' => now(), 'updated_at' => now()],
        [ 'nom' => 'Rioux', 'prenom' => 'Maxime', 'created_at' => now(), 'updated_at' => now()],
        [ 'nom' => 'Brouillette', 'prenom' => 'David', 'created_at' => now(), 'updated_at' => now()],
        [ 'nom' => 'Faucher', 'prenom' => 'Maxime', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
