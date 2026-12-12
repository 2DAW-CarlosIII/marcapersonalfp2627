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
        Schema::create('modulos_formativos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ciclo_formativo_id')->constrained('ciclos_formativos');
            $table->string('nombre', 100);
            $table->string('codigo', 6);
            $table->integer('horas_totales');
            $table->string('curso_escolar', 20)->nullable();
            $table->string('centro', 100)->nullable();
            $table->foreignId('docente_id')->nullable()->constrained('users');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modulos_formativos');
    }
};
