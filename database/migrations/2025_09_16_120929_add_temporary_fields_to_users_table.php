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
          Schema::table('users', function (Blueprint $table) {
            $table->timestamp('fecha_expiracion')->nullable();  // Fecha de expiración de la cuenta temporal
            $table->string('contraseña_temporal')->nullable();  // Contraseña temporal
            $table->boolean('temporal')->default(false); // Si la cuenta es temporal o no
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('fecha_expiracion');
            $table->dropColumn('contraseña_temporal');
            $table->dropColumn('temporal');
        });
    }
};
