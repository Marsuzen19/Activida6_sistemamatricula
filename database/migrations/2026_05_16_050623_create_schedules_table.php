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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id('id_horario');

            $table->foreignId('id_curso')
              ->constrained('courses', 'id_curso') //nombre de la tabla y primary key de la misma
              ->onDelete('cascade');
            $table->string('dia_semana', 20);
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('aula', 50);


            $table->timestamps(); // Crea created_at y updated_at
            $table->softDeletes(); //Crea el campo deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
