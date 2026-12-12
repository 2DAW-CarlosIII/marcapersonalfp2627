<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Elena Ruiz', 'nombre' => 'Elena', 'apellidos' => 'Ruiz',
            'email' => 'elena.ruiz@marcapersonalfp.test', 'password' => 'docente-secreta',
        ]);
        User::factory(3)->create();                // los otros tres docentes

        User::factory()->create([
            'name' => 'Ana López', 'nombre' => 'Ana', 'apellidos' => 'López',
            'email' => 'ana.lopez@marcapersonalfp.test', 'password' => 'ana-secreta',
        ]);
        User::factory(5)->create();                // más alumnos
    }
}
