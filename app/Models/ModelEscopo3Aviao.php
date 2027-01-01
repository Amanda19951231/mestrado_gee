<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelEscopo3Aviao extends Model
{
    // DADOS DE EMISSÕES DE AVIÕES PARA CÁLCULO DE ESCOPO 3 DA EMPRESA
    protected $table = 'escopo_3_avioes';

    protected $primaryKey = 'id_escopo_aviao';

    protected $fillable = [
        'data',
        'id_setor',
        'id_aviao',
        'id_escopo_aviao',
        'registro',
        'descricao',
        'n_passageiro',
        'km',
    ];
}
