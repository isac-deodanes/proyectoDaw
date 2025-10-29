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
        Schema::create('notas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('materia_id')->constrained()->onDelete('cascade');

        // Columnas para las 4 calificaciones fijas.
        // Las hacemos "nullable" para que se puedan guardar de una en una.
        $table->decimal('actividad_1', 5, 2)->nullable();
        $table->decimal('actividad_2', 5, 2)->nullable();
        $table->decimal('examen_1', 5, 2)->nullable();
        $table->decimal('examen_2', 5, 2)->nullable();

        $table->timestamps();

        // Creamos una restricción única para que no se pueda duplicar
        // la planilla de un alumno en una misma materia.
        $table->unique(['user_id', 'materia_id']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
