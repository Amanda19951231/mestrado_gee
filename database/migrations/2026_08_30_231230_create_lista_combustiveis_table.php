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
        Schema::create('lista_combustiveis', function (Blueprint $table) {
            $table->id('id_combustivel');
            $table->string('combustivel');
            $table->string('unidade');
            $table->string('combustivel_fossil')->default('-');
            $table->string('biocombustivel')->default('-');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lista_combustiveis');
    }
};
