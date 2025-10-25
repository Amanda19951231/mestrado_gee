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
        Schema::create('escopo_3_transportes', function (Blueprint $table) {
            $table->id('id_transporte');
            $table->string('tipo'); // Ex: upstream, downstream
            $table->string('tipo_transporte'); // Ex: rodoviário, aéreo, marítimo
            $table->string('tipo_calculo'); // Ex: 1,2,3,4
            $table->string('frota'); // Ex: rodoviário, aéreo, marítimo
            $table->string('descricao'); // Ex: rodoviário, aéreo, marítimo
            // $table->string('tipo_veiculo'); // Ex: rodoviário, aéreo, marítimo
            $table->unsignedBigInteger('id_veiculo'); // Se quiser permitir NULL
            $table->foreign('id_veiculo')->references('id_tipo_caminhao')->on('tipos_caminhao');
            $table->string('distancia'); // Ex: km
            $table->string('carga'); // Ex: ton
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escopo_3_transportes');
    }
};
