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
        Schema::create('escopo_3_avioes', function (Blueprint $table) {
            $table->id('id_escopo_aviao');
            $table->date('data');
            $table->unsignedBigInteger('id_setor')->nullable(); // Se quiser permitir NULL
            $table->foreign('id_setor')->references('id_setor')->on('setores');
            $table->unsignedBigInteger('id_aviao'); // Se quiser permitir NULL
            $table->foreign('id_aviao')->references('id_aviao')->on('avioes');
            $table->string('registro', 255);
            $table->string('descricao', 255);
            $table->string('n_passageiro', 255);
            $table->string('km', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escopo_3_avioes');
    }
};
