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
        Schema::create('terapie', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_paziente');
            $table->string('nome');
            $table->string('descrizione');
            $table->integer('modifiche')->default(0);
            $table->boolean('visto')->default(true);
            $table->foreign('id_paziente')->references('id')->on('pazienti')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terapie');
    }
};
