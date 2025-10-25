<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelEscopo3Transporte extends Model
{
    use HasFactory;

    protected $table = 'escopo_3_transportes';
    
    protected $primaryKey = 'id_transporte';

    protected $fillable = [
        'tipo',
        'tipo_transporte',
        'tipo_calculo',
        'frota',
        'descricao',
        'id_veiculo',
        'distancia',
        'carga',
        'data',
    ];
}
