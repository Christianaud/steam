<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class PlateformesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('plateformes')->insert([
            ['nom' => 'PC'],
            ['nom' => 'PlayStation 4'],
    ['nom' => 'PlayStation 5'],
    ['nom' => 'Xbox One'],
    ['nom' => 'Xbox Series X/S'],
    ['nom' => 'Nintendo Switch'],
    ['nom' => 'Android'],
    ['nom' => 'iOS'],
    ['nom' => 'MacOS'],
    ['nom' => 'Linux'],
    ['nom' => 'Web'],
        ]);
    }
}
