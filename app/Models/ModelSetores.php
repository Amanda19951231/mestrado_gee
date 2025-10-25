<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelSetores extends Model
{
    use HasFactory;

    // Nome da tabela (opcional se seguir padrão plural "setores")
    protected $table = 'setores';

    protected $primaryKey = 'id_setor';

    // Campos que podem ser preenchidos via create / update
    protected $fillable = [
        'setor',
    ];
}
