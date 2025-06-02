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
        Schema::create('familiares', function (Blueprint $table) {
            $table->id();
            $table->string('nom_par')->nullable();
            $table->string('dir_par')->nullable();
            $table->string('nom_hij')->nullable();
            $table->string('nom_hij1')->nullable();
            $table->string('nom_hij2')->nullable();
            $table->string('nom_pad')->nullable();
            $table->string('nom_mad')->nullable();
            $table->string('dir_pad')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('familiares');
    }
};
