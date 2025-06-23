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
            $table->date('fecha_asistencia')->nullable()->after('user_id');
            $table->date('hora_entrada')->nullable();
            $table->date('hora_salida')->nullable();
            $table->date('observacion')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asistencias', function (Blueprint $table) {
            $table->dropColumn(['fecha_asistencia', 'hora_entrada', 'hora_salida', 'observacion']);
        });
    }
};
