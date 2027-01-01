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
        Schema::create('variaveis_energias_combustiveis', function (Blueprint $table) {
            $table->id('id_variaveis');
            $table->string('ano'); // exemplo: 2006, 2006e, 2006d
            $table->string('parametro'); // exemplo: FE do SIN, % etanol na gasolina
            $table->string('unidade'); // exemplo: tCO2/MWh, %
            $table->decimal('jan', 10, 6)->nullable();
            $table->decimal('fev', 10, 6)->nullable();
            $table->decimal('mar', 10, 6)->nullable();
            $table->decimal('abr', 10, 6)->nullable();
            $table->decimal('mai', 10, 6)->nullable();
            $table->decimal('jun', 10, 6)->nullable();
            $table->decimal('jul', 10, 6)->nullable();
            $table->decimal('ago', 10, 6)->nullable();
            $table->decimal('set', 10, 6)->nullable();
            $table->decimal('out', 10, 6)->nullable();
            $table->decimal('nov', 10, 6)->nullable();
            $table->decimal('dez', 10, 6)->nullable();
            $table->decimal('media_anual', 10, 6)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variaveis_energias_combustiveis');
    }
};
