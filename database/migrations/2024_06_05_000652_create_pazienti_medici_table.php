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
        Schema::create('pazienti_medici', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_paziente');
            $table->unsignedBigInteger('id_medico');
            $table->foreign('id_paziente')->references('id')->on('pazienti')->onDelete('cascade');
            $table->foreign('id_medico')->references('id')->on('medici')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pazienti_medici');
    }
};
