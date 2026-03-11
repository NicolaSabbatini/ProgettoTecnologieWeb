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
        Schema::create('medici', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_utente');
            $table->string('ruolo');
            $table->string('specializzazione');
            $table->foreign('id_utente')->references('id')->on('utenti')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meds');
    }
};
