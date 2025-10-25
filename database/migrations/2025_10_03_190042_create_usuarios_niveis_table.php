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
        Schema::create('usuarios_niveis', function (Blueprint $table) {
            $table->id('id_usuario_nivel');
            $table->unsignedBigInteger('id_usuario'); // Aqui o tipo fica compatível
            $table->foreign('id_usuario')->references('id')->on('users'); // Relacionamento ok
            $table->unsignedBigInteger('id_setor'); // Se quiser permitir NULL
            $table->foreign('id_setor')->references('id_setor')->on('setores');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios_niveis');
    }
};
