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
        Schema::create('huellas', function (Blueprint $table) {
             $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('huellas_id')->unique();  // ID de la huella (desde AS608)
            $table->boolean('authorized')->default(false);
             $table->timestamp('ultimo_acceso')->nullable();
        $table->string('ultimos_dias')->nullable(); // opcional
            $table->timestamps();


            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('huellas');
    }
};
