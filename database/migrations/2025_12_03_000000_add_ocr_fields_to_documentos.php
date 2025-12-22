<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->date('fecha_contrato_ocr')->nullable()->after('contrato');
            $table->date('fecha_fin_contrato')->nullable()->after('fecha_contrato_ocr');
            $table->json('ocr_meta')->nullable()->after('fecha_fin_contrato');
        });
    }

    public function down(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->dropColumn(['fecha_contrato_ocr', 'fecha_fin_contrato', 'ocr_meta']);
        });
    }
};
