<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposCaminhaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            'Van - classe I (até 1,305 toneladas)',
            'Van - classe II (1,305 a 1,74 toneladas)',
            'Van - classe III (1,74 a 3,5 toneladas)',
            'Van - média (até 3,5 toneladas)',
            'Caminhão - rígido (3,5 a 7,5 toneladas)',
            'Caminhão - rígido (7,5 a 17 toneladas)',
            'Caminhão - rígido (acima de 17 toneladas)',
            'Caminhão - rígido (média)',
            'Caminhão - articulado (3,5 a 33 toneladas)',
            'Caminhão - articulado (acima de 33 toneladas)',
            'Caminhão - articulado (média)',
            'Caminhão - caminhão (média)',
            'Caminhão refrigerado - rígido (3,5 a 7,5 toneladas)',
            'Caminhão refrigerado - rígido (7,5 a 17 toneladas)',
            'Caminhão refrigerado - rígido (acima de 17 toneladas)',
            'Caminhão refrigerado - rígido (média)',
            'Caminhão refrigerado - articulado (3,5 a 33 toneladas)',
            'Caminhão refrigerado - articulado (acima de 33 toneladas)',
            'Caminhão refrigerado - articulado (média)',
            'Caminhão refrigerado - caminhão (média)',
        ];

        foreach ($tipos as $tipo) {
            DB::table('tipos_caminhao')->insert([
                'nome' => $tipo,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
