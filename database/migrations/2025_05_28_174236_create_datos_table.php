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
        Schema::create('datos', function (Blueprint $table) {
            $table->id();
            $table->string('foto');
            $table->string('grado');
            $table->string('especialidad')->nullable();
            $table->string('nombres');
            $table->string('apellido_pat');
            $table->string('apellido_mat')->nullable();
            $table->date('fecha_nac');
            $table->string('provincia');
            $table->string('canton');
            $table->string('departamento');
            $table->date('fecha_egres')->nullable();
            $table->string('inst_egres')->nullable();
            $table->string('carnet');
            $table->string('carnet_mil')->nullable();
            $table->string('seguro');
            $table->string('tipo_sangre');
            $table->string('alergias');
            $table->string('estado_civil');
            $table->string('apellido_casada')->nullable();
            $table->string('domicilio');
            $table->string('celular');
            $table->string('email');
            $table->string('contacto_emer');
            $table->string('celular_emer');

            $table->unsignedBigInteger('id_asistencias')->nullable();
            $table->unsignedBigInteger('id_eventos')->nullable();
            $table->unsignedBigInteger('id_documentos')->nullable();
            $table->unsignedBigInteger('id_finansas')->nullable();
            $table->unsignedBigInteger('id_familiares')->nullable();
            $table->unsignedBigInteger('id_profesiones')->nullable();

            $table->foreign('id_asistencias')->references('id')->on('asistencias')->onDelete('cascade');
            $table->foreign('id_eventos')->references('id')->on('eventos')->onDelete('cascade');
            $table->foreign('id_documentos')->references('id')->on('documentos')->onDelete('cascade');
            $table->foreign('id_finansas')->references('id')->on('finansas')->onDelete('cascade');
            $table->foreign('id_familiares')->references('id')->on('familiares')->onDelete('cascade');
            $table->foreign('id_profesiones')->references('id')->on('profesiones')->onDelete('cascade');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('datos');
    }
};
