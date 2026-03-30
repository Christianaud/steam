<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call([
        UsagersTableSeeder::class,
        ProfsTableSeeder::class,
        GroupesTableSeeder::class,
        EtudiantsTableSeeder::class,
        TypesTableSeeder::class,
        CategoriesTableSeeder::class,
        GenresTableSeeder::class,
        ModesTableSeeder::class,
        PlateformesTableSeeder::class,
        JeuxTableSeeder::class, 
        CategoriesJeuxTableSeeder::class,
        GenresJeuxTableSeeder::class,
        ModesJeuxTableSeeder::class,
        PlateformesJeuxTableSeeder::class,
        JeuxProfsTableSeeder::class,
        JeuxEtudiantsTableSeeder::class,
        MediasTableSeeder::class,
        CommentairesTableSeeder::class, 
        NotesTableSeeder::class,
    ]);
    }
}
