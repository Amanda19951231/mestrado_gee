<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ListaCombustiveisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $combustiveis = [
            ['combustivel' => 'Acetileno', 'unidade' => 'kg', 'combustivel_fossil' => 'Acetileno', 'biocombustivel' => '-'],
            ['combustivel' => 'Alcatrão', 'unidade' => 'm³', 'combustivel_fossil' => 'Alcatrão', 'biocombustivel' => '-'],
            ['combustivel' => 'Asfaltos', 'unidade' => 'm³', 'combustivel_fossil' => 'Asfaltos', 'biocombustivel' => '-'],
            ['combustivel' => 'Bagaço de Cana', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Bagaço de cana'],
            ['combustivel' => 'Biodiesel (B100)', 'unidade' => 'Litros', 'combustivel_fossil' => '-', 'biocombustivel' => 'Biodiesel (B100)'],
            ['combustivel' => 'Biogás (outros)', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Biogás (outros)'],
            ['combustivel' => 'Biogás de aterro', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Biogás de aterro'],
            ['combustivel' => 'Biometano', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Biometano'],
            ['combustivel' => 'Biopropano (bioGLP)', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Biopropano (bioGLP)'],
            ['combustivel' => 'Caldo de Cana', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Caldo de Cana'],

            ['combustivel' => 'Carvão Metalúrgico Importado', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Metalúrgico Importado', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Metalúrgico Nacional', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Metalúrgico Nacional', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 3100 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 3100 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 3300 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 3300 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 3700 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 3700 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 4200 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 4200 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 4500 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 4500 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 4700 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 4700 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 5200 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 5200 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 5900 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 5900 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor 6000 kcal / kg', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor 6000 kcal / kg', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vapor sem Especificação', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Carvão Vapor sem Especificação', 'biocombustivel' => '-'],
            ['combustivel' => 'Carvão Vegetal', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Carvão Vegetal'],

            ['combustivel' => 'Coque de Carvão Mineral', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Coque de Carvão Mineral', 'biocombustivel' => '-'],
            ['combustivel' => 'Coque de Petróleo', 'unidade' => 'm³', 'combustivel_fossil' => 'Coque de Petróleo', 'biocombustivel' => '-'],
            ['combustivel' => 'Etano', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Etano', 'biocombustivel' => '-'],
            ['combustivel' => 'Etanol', 'unidade' => 'Litros', 'combustivel_fossil' => '-', 'biocombustivel' => 'Etanol Hidratado'],
            ['combustivel' => 'Gás de Coqueria', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Gás de Coqueria', 'biocombustivel' => '-'],
            ['combustivel' => 'Gás de Refinaria', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Gás de Refinaria', 'biocombustivel' => '-'],
            ['combustivel' => 'Gás Liquefeito de Petróleo (GLP)', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Gás Liquefeito de Petróleo (GLP)', 'biocombustivel' => '-'],
            ['combustivel' => 'Gás Natural Seco', 'unidade' => 'm³', 'combustivel_fossil' => 'Gás Natural Seco', 'biocombustivel' => '-'],
            ['combustivel' => 'Gás Natural Úmido', 'unidade' => 'm³', 'combustivel_fossil' => 'Gás Natural Úmido', 'biocombustivel' => '-'],

            ['combustivel' => 'Gasolina Automotiva (comercial)', 'unidade' => 'Litros', 'combustivel_fossil' => 'Gasolina Automotiva (pura)', 'biocombustivel' => 'Etanol Anidro'],
            ['combustivel' => 'Gasolina Automotiva (pura)', 'unidade' => 'Litros', 'combustivel_fossil' => 'Gasolina Automotiva (pura)', 'biocombustivel' => '-'],
            ['combustivel' => 'Gasolina de Aviação', 'unidade' => 'Litros', 'combustivel_fossil' => 'Gasolina de Aviação', 'biocombustivel' => '-'],

            ['combustivel' => 'Lenha Comercial', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Lenha Comercial'],
            ['combustivel' => 'Licor Negro (Lixívia)', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Licor Negro (Lixívia)'],
            ['combustivel' => 'Líquidos de Gás Natural (LGN)', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Líquidos de Gás Natural (LGN)', 'biocombustivel' => '-'],
            ['combustivel' => 'Lubrificantes', 'unidade' => 'Litros', 'combustivel_fossil' => 'Lubrificantes', 'biocombustivel' => '-'],
            ['combustivel' => 'Melaço', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Melaço'],
            ['combustivel' => 'Nafta', 'unidade' => 'm³', 'combustivel_fossil' => 'Nafta', 'biocombustivel' => '-'],
            ['combustivel' => 'Óleo Combustível', 'unidade' => 'Litros', 'combustivel_fossil' => 'Óleo Combustível', 'biocombustivel' => '-'],
            ['combustivel' => 'Óleo de Xisto', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Óleo de Xisto', 'biocombustivel' => '-'],

            ['combustivel' => 'Óleo Diesel (comercial)', 'unidade' => 'Litros', 'combustivel_fossil' => 'Óleo Diesel (puro)', 'biocombustivel' => 'Biodiesel (B100)'],
            ['combustivel' => 'Óleo Diesel (puro)', 'unidade' => 'Litros', 'combustivel_fossil' => 'Óleo Diesel (puro)', 'biocombustivel' => '-'],
            ['combustivel' => 'Óleos Residuais', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Óleos Residuais', 'biocombustivel' => '-'],
            ['combustivel' => 'Outros Produtos de Petróleo', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Outros Produtos de Petróleo', 'biocombustivel' => '-'],
            ['combustivel' => 'Parafina', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Parafina', 'biocombustivel' => '-'],
            ['combustivel' => 'Petróleo Bruto', 'unidade' => 'm³', 'combustivel_fossil' => 'Petróleo Bruto', 'biocombustivel' => '-'],
            ['combustivel' => 'Querosene de Aviação', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Querosene de Aviação', 'biocombustivel' => '-'],
            ['combustivel' => 'Querosene Iluminante', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Querosene Iluminante', 'biocombustivel' => '-'],
            ['combustivel' => 'Resíduos Industriais', 'unidade' => 'TJ', 'combustivel_fossil' => 'Resíduos Industriais', 'biocombustivel' => '-'],

            ['combustivel' => 'Resíduos Municipais (fração biomassa)', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Resíduos Municipais (fração biomassa)'],
            ['combustivel' => 'Resíduos Municipais (fração não-biomassa)', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Resíduos Municipais (fração não-biomassa)', 'biocombustivel' => '-'],
            ['combustivel' => 'Resíduos Vegetais', 'unidade' => 'Toneladas', 'combustivel_fossil' => '-', 'biocombustivel' => 'Resíduos Vegetais'],
            ['combustivel' => 'Solventes', 'unidade' => 'Litros', 'combustivel_fossil' => 'Solventes', 'biocombustivel' => '-'],
            ['combustivel' => 'Turfa', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Turfa', 'biocombustivel' => '-'],
            ['combustivel' => 'Xisto Betuminoso e Areias Betuminosas', 'unidade' => 'Toneladas', 'combustivel_fossil' => 'Xisto Betuminoso e Areias Betuminosas', 'biocombustivel' => '-'],
        ];

        DB::table('lista_combustiveis')->insert($combustiveis);
    }
}
