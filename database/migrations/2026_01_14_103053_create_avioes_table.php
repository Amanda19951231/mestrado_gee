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
        Schema::create('avioes', function (Blueprint $table) {
            $table->id('id_aviao');
            $table->string('tipo', 255);
            $table->string('descricao', 255);
            $table->integer('acrescimo_percentual');
            $table->decimal('fator_emissao_co2', 10, 7);
            $table->decimal('fator_emissao_ch4', 10, 7);
            $table->decimal('fator_emissao_n2o', 10, 7);
            $table->decimal('convertido_emissao_co2', 10, 7);
            $table->decimal('convertido_emissao_ch4', 10, 7);
            $table->decimal('convertido_emissao_n2o', 10, 7);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avioes');
    }
};
