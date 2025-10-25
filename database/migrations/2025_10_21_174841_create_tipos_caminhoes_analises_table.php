<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tipos_caminhoes_analises', function (Blueprint $table) {
            $table->id('id_tipo_analise');
            // $table->string('tipo'); // Tipo de caminhão
            $table->unsignedBigInteger('id_veiculo')->unique(); // Se quiser permitir NULL
            $table->foreign('id_veiculo')->references('id_tipo_caminhao')->on('tipos_caminhao');
            $table->decimal('fator_emissao_defra_tkm', 8, 5);
            $table->decimal('fator_consumo_litro_tkm', 8, 5);
            $table->decimal('oleo_diesel_co2', 8, 6);
            $table->decimal('oleo_diesel_ch4', 10, 8);
            $table->decimal('oleo_diesel_n2o', 10, 8);
            $table->decimal('biodiesel_co2', 8, 6);
            $table->decimal('biodiesel_ch4', 10, 8);
            $table->decimal('biodiesel_n2o', 10, 8);
            $table->decimal('fator_emissao_defra_km', 8, 5);
            $table->decimal('fator_consumo_litro_km', 8, 5);
            $table->decimal('carga_media_t', 5, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_caminhoes_analises');
    }
};
