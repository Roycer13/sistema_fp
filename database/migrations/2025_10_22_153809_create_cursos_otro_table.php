<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cursos_otro', function (Blueprint $table) {
            $table->id();

            // FK correcta hacia profesiones.id
            $table->unsignedBigInteger('profesiones_id');

            // Campos solicitados
            $table->string('ano_mes', 7)->nullable();         // Formato sugerido YYYY-MM
            $table->string('nombre_evento');                  // Requerido desde la app
            $table->string('duracion')->nullable();
            $table->string('n_folio')->nullable();
            $table->string('documento')->nullable();          // Ruta del PDF (storage)
            $table->timestamps();

            // Índices y FK
            $table->index('profesiones_id', 'c_otro_prof_id_idx');
            $table->foreign('profesiones_id', 'c_otro_prof_id_fk')
                ->references('id')->on('profesiones')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('cursos_otro', function (Blueprint $table) {
            $table->dropForeign('c_otro_prof_id_fk');
            $table->dropIndex('c_otro_prof_id_idx');
        });

        Schema::dropIfExists('cursos_otro');
    }
};
