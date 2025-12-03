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
        Schema::table('huellas', function (Blueprint $table) {
        $table->string('finger_label')->nullable();
        $table->integer('template_quality')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('huellas', function (Blueprint $table) {
        $table->dropColumn(['finger_label', 'template_quality']);
    });
    }
};
