<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModelTiposCaminhoesAnalises extends Model
{
    
    use HasFactory;

    // tabela e PK customizados
    protected $table = 'tipos_caminhoes_analises';
    protected $primaryKey = 'id_tipo_analise';
    public $incrementing = true;
    protected $keyType = 'int';

    // permite preenchimento em massa — ajuste se preferir $fillable específico
    protected $guarded = [];

    // casts para preservar precisão dos DECIMALs
    protected $casts = [
        'fator_emissao_defra_tkm' => 'decimal:5',
        'fator_consumo_litro_tkm' => 'decimal:5',
        'oleo_diesel_co2'         => 'decimal:6',
        'oleo_diesel_ch4'         => 'decimal:8',
        'oleo_diesel_n2o'         => 'decimal:8',
        'biodiesel_co2'           => 'decimal:6',
        'biodiesel_ch4'           => 'decimal:8',
        'biodiesel_n2o'           => 'decimal:8',
        'fator_emissao_defra_km'  => 'decimal:5',
        'fator_consumo_litro_km'  => 'decimal:5',
        'carga_media_t'           => 'decimal:2',
        'id_veiculo'              => 'integer',
    ];

    // relationship com o veículo / tipo de caminhão
    public function veiculo()
    {
        // assumindo que o model do tipo de caminhão se chama TipoCaminhao
        return $this->belongsTo(ModelTiposCaminhoes::class, 'id_veiculo', 'id_tipo_caminhao');
    }
}
