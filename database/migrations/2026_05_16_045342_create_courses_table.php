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
        Schema::create('courses', function (Blueprint $table) {
            $table->id('id_curso');

            $table->string('nombre_curso', 100);
            $table->string('codigo_curso', 20)->unique();
            $table->integer('creditos');
            $table->text('descripcion')->nullable();

            $table->timestamps(); // Crea created_at y updated_at
            $table->softDeletes();  //Crea el campo deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
