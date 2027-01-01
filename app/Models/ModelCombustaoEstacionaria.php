<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelCombustaoEstacionaria extends Model
{
    use HasFactory;

    protected $table = 'combustao_estacionaria';

    protected $primaryKey = 'id_combustao_estacionaria';

    public $timestamps = false;

    protected $fillable = [
        'descricao',
        'data',
        'id_combustivel',
        'registro_fonte',
        'quantidade',
    ];

    protected $casts = [
        'data' => 'date:Y-m-d',
        'quantidade' => 'decimal:4',
    ];

    public function listas_combustiveis()
    {
        return $this->belongsTo(
            ModelListaCombustiveis::class,
            'id_combustivel',
            'id_combustivel'
        );
    }
}
