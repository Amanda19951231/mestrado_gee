<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelVariaeisCombustaoEstacionaria extends Model
{
    use HasFactory;

    protected $table = 'variaveis_combustao_estacionaria';
    protected $primaryKey = 'id_variaveis_combustao';
    public $timestamps = false;

    protected $fillable = [
        'combustivel',
        'nome_combustivel',
        'unidade',
        'poder_calorifico_inferior_GJ_t',
        'densidade_kg_unidade',
        'referencia',
        'CO2_kg_TJ',
        'fonte',
        'CH4_kg_TJ',
        'N2O_kg_TJ',
        'CO2_kg_un_convertida',
        'CH4_kg_un_convertida',
        'N2O_kg_un_convertida',
        'setor',
        'tipo_combustivel',
    ];
}
