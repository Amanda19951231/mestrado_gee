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
        Schema::create('variaveis_combustao_estacionaria', function (Blueprint $table) {
    $table->id('id_variaveis_combustao');

    $table->string('combustivel')->nullable();
    $table->string('nome_combustivel')->nullable();
    $table->string('unidade')->nullable();

    $table->decimal('poder_calorifico_inferior_GJ_t', 15, 6)->nullable();
    $table->decimal('densidade_kg_unidade', 15, 6)->nullable();

    $table->string('referencia')->nullable();

    $table->decimal('CO2_kg_TJ', 15, 6)->nullable();
    $table->string('fonte')->nullable();
    $table->decimal('CH4_kg_TJ', 15, 6)->nullable();
    $table->decimal('N2O_kg_TJ', 15, 6)->nullable();

    $table->decimal('CO2_kg_un_convertida', 15, 6)->nullable();
    $table->decimal('CH4_kg_un_convertida', 15, 6)->nullable();
    $table->decimal('N2O_kg_un_convertida', 15, 6)->nullable();

    $table->string('setor')->nullable();
    $table->string('tipo_combustivel')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variaveis_combustao_estacionaria');
    }
};
