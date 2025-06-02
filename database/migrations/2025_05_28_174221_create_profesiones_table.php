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
        Schema::create('profesiones', function (Blueprint $table) {
            $table->id();
            $table->string('profesion');
            $table->string('cargo');
            $table->string('grado_aca');
            $table->string('descripcion');
            $table->date('gestion');
            $table->string('instituto');
            $table->string('ciudad_pais');
            $table->string('folio_g')->nullable();
            //otros grados academicos
            $table->string('titulo1')->nullable();
            $table->string('descripcion1')->nullable();
            $table->date('gestion1')->nullable();
            $table->string('instituto1')->nullable();
            $table->string('ciudad_pais1')->nullable();
            $table->string('folio_g1')->nullable();

            $table->string('titulo2')->nullable();
            $table->string('descripcion2')->nullable();
            $table->date('gestion2')->nullable();
            $table->string('instituto2')->nullable();
            $table->string('ciudad_pais2')->nullable();
            $table->string('folio_g2')->nullable();

            $table->date('xp_desde')->nullable();
            $table->date('xp_hasta')->nullable();
            $table->string('xp_cargo')->nullable();
            $table->string('xp_nom_empre')->nullable();
            $table->string('motivo')->nullable();
            $table->string('xp_folio')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profesiones');
    }
};
