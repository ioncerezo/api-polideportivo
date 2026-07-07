<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('tipoDeActividad', 50);
            $table->string('complejo', 100);
            $table->foreignId('profesorId')->constrained('profesores')->onDelete('cascade');
            $table->string('diasDeLaSemana', 255);
            $table->time('horaInicio');
            $table->integer('plazas')->default(0);
            $table->integer('minutosDuracion')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
