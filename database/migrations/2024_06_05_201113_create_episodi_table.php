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
        Schema::create('episodi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_disturbo');
            $table->dateTime('data_e_ora');
            $table->integer('durata');
            $table->integer('intensità');
            $table->foreign('id_disturbo')->references('id')->on('disturbi_paziente')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('episodi');
    }
};
