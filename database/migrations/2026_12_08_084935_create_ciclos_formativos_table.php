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
        Schema::create('ciclos_formativos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('familia_profesional_id')->constrained('familias_profesionales');
            $table->string('nombre', 100);
            $table->string('codigo', 4)->unique();
            $table->enum('grado', ['basico', 'medio', 'superior']);
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->unique(['familia_profesional_id', 'codigo'], 'ciclos_formativos_codigo_unico_por_familia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ciclos_formativos');
    }
};
