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
        Schema::create('disturbi_paziente', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_paziente');
            $table->unsignedBigInteger('id_disturbo');
            $table->foreign('id_paziente')->references('id')->on('pazienti')->onDelete('cascade');
            $table->foreign('id_disturbo')->references('id')->on('disturbi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disturbi_paziente');
    }
};
