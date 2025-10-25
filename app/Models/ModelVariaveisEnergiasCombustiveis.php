<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelVariaveisEnergiasCombustiveis extends Model
{
    use HasFactory;

    protected $table = 'variaveis_energias_combustiveis';
    protected $primaryKey = 'id_variaveis';
    public $timestamps = true;

    protected $fillable = [
        'ano',
        'parametro',
        'unidade',
        'jan',
        'fev',
        'mar',
        'abr',
        'mai',
        'jun',
        'jul',
        'ago',
        'set',
        'out',
        'nov',
        'dez',
        'media_anual',
    ];
}
