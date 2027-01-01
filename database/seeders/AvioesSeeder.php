<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AvioesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ESCOPO 3 AVIÕES - DADOS DE EMISSÕES

        DB::table('avioes')->insert([
            [
                'tipo' => 'civil',
                'descricao' => 'Curta distância (d ≤ 500 km)',
                'acrescimo_percentual' => 8,

                'fator_emissao_co2' => 0.1594200,
                'fator_emissao_ch4' => 0.0002200,
                'fator_emissao_n2o' => 0.0013400,

                'convertido_emissao_co2' => 0.1476111,
                'convertido_emissao_ch4' => 0.0000073,
                'convertido_emissao_n2o' => 0.0000047,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tipo' => 'civil',
                'descricao' => 'Média distância (500 < d ≤ 3.700 km)',
                'acrescimo_percentual' => 8,

                'fator_emissao_co2' => 0.1088100,
                'fator_emissao_ch4' => 0.0000100,
                'fator_emissao_n2o' => 0.0009200,

                'convertido_emissao_co2' => 0.1007500,
                'convertido_emissao_ch4' => 0.0000003,
                'convertido_emissao_n2o' => 0.0000032,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tipo' => 'civil',
                'descricao' => 'Longa distância (d > 3.700 km)',
                'acrescimo_percentual' => 8,

                'fator_emissao_co2' => 0.1529300,
                'fator_emissao_ch4' => 0.0000100,
                'fator_emissao_n2o' => 0.0012900,

                'convertido_emissao_co2' => 0.1416019,
                'convertido_emissao_ch4' => 0.0000003,
                'convertido_emissao_n2o' => 0.0000045,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'tipo' => 'carga',
                'descricao' => 'Curta distância (d ≤ 500 km)',
                'acrescimo_percentual' => 8,

                'fator_emissao_co2' => 2.7332100,
                'fator_emissao_ch4' => 0.0039310,
                'fator_emissao_n2o' => 0.0230100,

                'convertido_emissao_co2' => 2.5307500,
                'convertido_emissao_ch4' => 0.0001300,
                'convertido_emissao_n2o' => 0.0000804,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tipo' => 'carga',
                'descricao' => 'Média distância (500 < d ≤ 3.700 km)',
                'acrescimo_percentual' => 8,

                'fator_emissao_co2' => 0.9763900,
                'fator_emissao_ch4' => 0.0000780,
                'fator_emissao_n2o' => 0.0082200,

                'convertido_emissao_co2' => 0.9040648,
                'convertido_emissao_ch4' => 0.0000026,
                'convertido_emissao_n2o' => 0.0000287,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tipo' => 'carga',
                'descricao' => 'Longa distância (d > 3.700 km)',
                'acrescimo_percentual' => 8,

                'fator_emissao_co2' => 0.6432700,
                'fator_emissao_ch4' => 0.0000560,
                'fator_emissao_n2o' => 0.0054200,

                'convertido_emissao_co2' => 0.5956204,
                'convertido_emissao_ch4' => 0.0000019,
                'convertido_emissao_n2o' => 0.0000189,

                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
