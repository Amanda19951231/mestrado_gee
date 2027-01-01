<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PotencialGasesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $now = Carbon::now();

        $gases = [
            ['gas' => 'Dióxido de carbono (CO2)', 'sigla' => 'CO2', 'tipo' => '-', 'gwp' => 1, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'Metano (CH4)', 'sigla' => 'CH4', 'tipo' => '-', 'gwp' => 28, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'Óxido nitroso (N2O)', 'sigla' => 'N2O', 'tipo' => '-', 'gwp' => 265, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'HFC-23', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 12400, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-32', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 677, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-41', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 116, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-125', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 3170, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-134', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 1120, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-134a', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 1300, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-143', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 328, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-143a', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 4800, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-152', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 16, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-152a', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 138, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-161', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 4, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-227ea', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 3350, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-236cb', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 1210, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-236ea', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 1330, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-236fa', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 8060, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-245ca', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 716, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-245fa', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 858, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-365mfc', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 804, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'HFC-43-10mee', 'sigla' => '', 'tipo' => 'HFC', 'gwp' => 1650, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'Hexafluoreto de enxofre (SF6)', 'sigla' => 'SF6', 'tipo' => '-', 'gwp' => 23500, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'Trifluoreto de nitrogênio (NF3)', 'sigla' => 'NF3', 'tipo' => '-', 'gwp' => 16100, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'PFC-14', 'sigla' => '', 'tipo' => 'PFC', 'gwp' => 6630, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'PFC-116', 'sigla' => '', 'tipo' => 'PFC', 'gwp' => 11100, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'PFC-218', 'sigla' => '', 'tipo' => 'PFC', 'gwp' => 8900, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'PFC-318', 'sigla' => '', 'tipo' => 'PFC', 'gwp' => 9540, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'PFC-3-1-10', 'sigla' => '', 'tipo' => 'PFC', 'gwp' => 9200, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'PFC-4-1-12', 'sigla' => '', 'tipo' => 'PFC', 'gwp' => 8550, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'PFC-5-1-14', 'sigla' => '', 'tipo' => 'PFC', 'gwp' => 7910, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'PFC-9-1-18', 'sigla' => '', 'tipo' => 'PFC', 'gwp' => 7190, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'Trifluorometil pentafluoreto de enxofre (SF5CF3)', 'sigla' => '-', 'tipo' => '', 'gwp' => 17400, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'Perfluorociclopropano (c-C3F6)', 'sigla' => '', 'tipo' => '-', 'gwp' => 9200, 'referencial' => 'IPCC 2013', 'created_at' => $now, 'updated_at' => $now],

            // R- series (muitos). Vou inserir conforme a lista fornecida:
            ['gas' => 'R-400', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-401A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 18, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-401B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 15, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-401C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 21, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-402A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1902, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-402B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1205, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-403A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1780, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-403B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 3471, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-404A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 3943, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-405A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 4064, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-406A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1923, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2547, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1624, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407D', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1487, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407E', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1425, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407F', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1674, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407G', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1331, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407H', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1378, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-407I', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1337, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-408A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2430, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-409A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-409B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-410A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1924, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-410B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2048, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-411A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 15, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-411B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 4, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-412A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 445, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-413A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1945, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-414A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-414B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-415A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 25, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-415B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 104, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-416A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 767, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-417A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2127, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-417B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2742, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-417C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1643, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-418A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 3, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-419A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2688, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-419B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2161, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-420A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1144, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-421A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2385, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-421B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2890, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-422A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2847, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-422B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2290, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-422C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2794, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-422D', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2470, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-422E', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2350, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-423A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2274, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-424A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2212, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-425A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1431, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-426A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1371, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-427A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2024, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-428A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 3417, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-429A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 14, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-430A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 105, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-431A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 40, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-432A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            // Alguns R-433 e R-436 com 0 conforme a lista
            ['gas' => 'R-433A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-433B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-433C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-434A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 3075, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-435A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 28, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-436A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-436B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-436C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-437A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1639, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-438A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2059, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-439A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1828, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-440A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 156, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-441A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-442A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1754, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-443A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-444A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 88, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-444B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 295, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-445A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 117, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-446A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 460, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-447A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 571, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-447B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 714, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-448A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1273, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-449A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1282, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-449B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1296, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-449C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1146, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-450A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 546, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-451A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 133, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-451B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 146, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-452A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1945, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-452B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 675, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-452C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2018, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-453A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1636, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-454A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 237, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-454B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 466, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-454C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 146, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-455A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 146, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-456A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 626, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-457A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 138, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-458A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1564, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-459A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 460, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-459B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 142, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-460A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1912, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-460B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1242, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-460C', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 694, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-461A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2567, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-462A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 2060, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-463A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1377, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-464A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 1240, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-465A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 142, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-500', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 36, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-501', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-502', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-503', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 4972, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now], // 4.972 -> 4972
            ['gas' => 'R-504', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 326, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-505', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-506', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-507 ou R-507A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 3985, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-508A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 11607, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-508B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 11698, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-509 ou R-509A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 4984, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-510A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],

            ['gas' => 'R-511A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-512A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 196, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-513A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 572, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-513B', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 540, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-514A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 0, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-515A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 402, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
            ['gas' => 'R-516A', 'sigla' => '', 'tipo' => 'Composto', 'gwp' => 130, 'referencial' => 'IPCC 2013 e ASHRAE 2019', 'created_at' => $now, 'updated_at' => $now],
        ];

        // Insere em batches para evitar problemas de chunk muito grande
        foreach (array_chunk($gases, 50) as $chunk) {
            DB::table('potencial_gases')->insert($chunk);
        }
    }
}
