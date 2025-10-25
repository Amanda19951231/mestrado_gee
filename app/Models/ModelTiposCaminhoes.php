<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
class ModelTiposCaminhoes extends Model
{
    use HasFactory;

    protected $table = 'tipos_caminhao';
    
    protected $primaryKey = 'id_tipo_caminhao';

    protected $fillable = [
        'nome',
    ];
}
