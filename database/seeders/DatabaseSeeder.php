<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Lista de seeders que serão executados quando tu rodar `php artisan db:seed`
        $this->call([
            NiveisSeeder::class,
            SetoresSeeder::class,
            TiposCaminhaoSeeder::class,
            TiposCaminhoesAnalisesSeeder::class,
            VariaveisEnergiasCombustiveisSeeder::class,
            AvioesSeeder::class,
            ListaCombustiveisSeeder::class,
            VariaveisCombustaoEstacionariaSeeder::class,
            // adiciona outros seeders aqui conforme for criando:
            // EmpresasSeeder::class,
            // ProdutosSeeder::class,
            // PermissoesSeeder::class,
        ]);
    }
}
