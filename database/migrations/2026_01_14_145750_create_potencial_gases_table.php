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
        Schema::create('potencial_gases', function (Blueprint $table) {
            $table->id('id_potencial_gas');
            $table->string('gas', 255);
            $table->string('sigla', 255)->nullable();
            $table->string('tipo', 255);
            $table->decimal('gwp', 10, 5);
            $table->string('referencial', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('potencial_gases');
    }
};
