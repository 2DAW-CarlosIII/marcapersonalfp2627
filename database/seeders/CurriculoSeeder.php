<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CicloFormativo;

class CurriculoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ciclos = CicloFormativo::pluck('id', 'codigo');

        $curriculos = [
            'ana.lopez@marcapersonalfp.test' => ['DAPW3', 'https://youtu.be/curriculo1'],
            'marcos.perez@marcapersonalfp.test' => ['DAPM3', 'https://youtu.be/curriculo2'],
            'laura.garcia@marcapersonalfp.test' => ['ASIR3', 'https://youtu.be/curriculo3'],
        ];

        foreach ($curriculos as $email => [$ciclo, $video]) {
            User::where('email', $email)->first()->curriculo()->create([
                'ciclo_id' => $ciclos[$ciclo],
                'video_curriculum' => $video,
            ]);
        }
    }
}
