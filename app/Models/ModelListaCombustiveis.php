<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelListaCombustiveis extends Model
{

    protected $table = 'lista_combustiveis';
    protected $primaryKey = 'id_combustivel';

    protected $fillable = [
        'combustivel',
        'unidade',
        'combustivel_fossil',
        'biocombustivel',
    ];

    public function listas_combustiveis(){
        return $this->hasMany(ModelCombustaoEstacionaria::class, 'id_combustivel', 'id_combustivel');
    }
}
