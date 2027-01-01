<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelPotencialGases extends Model
{
    //
    protected $table = 'potencial_gases';

    protected $primaryKey = 'id_potencial_gas';

    protected $fillable = [
        'gas',
        'sigla',
        'tipo',
        'gwp',
        'referencial',
    ];
}
