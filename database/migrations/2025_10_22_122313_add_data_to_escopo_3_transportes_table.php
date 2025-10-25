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
        Schema::table('escopo_3_transportes', function (Blueprint $table) {
            //
            $table->date('data')->nullable()->after('carga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('escopo_3_transportes', function (Blueprint $table) {
            //
            $table->dropColumn('data');
        });
    }
};
