<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Crear tabla familiares
        Schema::create('familiares', function (Blueprint $table) {
            $table->id();
            $table->string('nom_par')->nullable();
            $table->string('dir_par')->nullable();
            $table->string('nom_pad')->nullable();
            $table->string('nom_mad')->nullable();
            $table->string('dir_pad');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('familiares');
    }
};
