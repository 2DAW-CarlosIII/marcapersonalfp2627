<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProyectoSeeder::class,
            FamiliaProfesionalSeeder::class,
            CicloFormativoSeeder::class,
            ModuloFormativoSeeder::class,
            CurriculoSeeder::class,
        ]);
    }
}
