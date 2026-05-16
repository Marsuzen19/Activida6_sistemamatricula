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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id('id_matricula');

            $table->foreignId('id_alumno')->constrained('students', 'id_alumno')->onDelete('cascade');
            $table->foreignId('id_curso')->constrained('courses', 'id_curso')->onDelete('cascade');
            $table->foreignId('id_profesor')->nullable()->constrained('teachers', 'id_profesor')->onDelete('set null');
            $table->foreignId('id_horario')->nullable()->constrained('schedules', 'id_horario')->onDelete('set null');
            $table->string('semestre', 20);
            $table->date('fecha_matricula');
            $table->decimal('nota_final', 4, 2)->nullable();
            $table->string('estado', 20)->default('cursando');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
    
};
