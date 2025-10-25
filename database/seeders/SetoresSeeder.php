<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SetoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // SETORES
        $setores = [
            ['setor' => 'PDI'],
            ['setor' => 'Almoxarifado'],
            ['setor' => 'Frotas'],
            ['setor' => 'TI'],
        ];

        DB::table('setores')->insert($setores);
    }
}
