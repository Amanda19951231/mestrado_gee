<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelAvioes extends Model
{
    //REGISTROS DE VIAGENS DE AVIÕES PARA CÁLCULO DE EMISSÕES NO ESCOPO 3 DA EMPRESA
    protected $table = 'avioes';

    protected $primaryKey = 'id_aviao';

    protected $fillable = [
        'tipo',
        'descricao',
        'acrescimo_percentual',
        'fator_emissao_co2',
        'fator_emissao_ch4',
        'fator_emissao_n2o',
        'convertido_emissao_co2',
        'convertido_emissao_ch4',
        'convertido_emissao_n2o',
    ];
}
