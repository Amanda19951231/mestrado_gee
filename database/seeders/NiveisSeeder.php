<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NiveisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // NÍVEIS
        $niveis = [
            ['nivel' => 'CRUD'],
            ['nivel' => 'CRU'],
            ['nivel' => 'CR'],
            ['nivel' => 'R'],
            ['nivel' => 'Sem acesso'],
        ];

        DB::table('niveis')->insert($niveis);
    }
}
