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
        Schema::create('students', function (Blueprint $table) {
            $table->id('id_alumno');
            $table->string('nombre', 100);
            $table->string('apellidos', 100);
            $table->date('fecha_nacimiento');
            $table->string('dni', 8)->unique();
            $table->string('direccion', 255)->nullable();
            $table->string('telefono', 9)->nullable();
            $table->string('email', 100)->unique();
            $table->string('estado_matricula', 20)->default('inactivo');

            $table->timestamps(); // Crea created_at y updated_at
            $table->softDeletes(); //Crea el campo deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
