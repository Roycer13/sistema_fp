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
        Schema::table('asistencias', function (Blueprint $table) {
    $table->timestamp('registrado_a')->nullable()->after('user_id'); // Hora exacta del evento
    $table->enum('tipo', ['ingreso', 'salida']); // Tipo de marcación
    $table->string('punto_acceso')->nullable(); // Ej. 'Entrada Principal'

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asistencias', function (Blueprint $table) {
            $table->dropColumn(['registrado_a', 'tipo', 'punto_acceso']);
        });
    }
};
