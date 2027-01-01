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
        Schema::create('combustao_estacionaria', function (Blueprint $table) {
            $table->id('id_combustao_estacionaria');
            $table->text('descricao')->nullable();
            $table->date('data')->nullable();
            $table->string('registro_fonte')->nullable();
            $table->decimal('quantidade', 15, 4)->nullable();
            $table->unsignedBigInteger('id_combustivel'); // Se quiser permitir NULL
            $table->foreign('id_combustivel')->references('id_combustivel')->on('lista_combustiveis');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('combustao_estacionaria');
    }
};
