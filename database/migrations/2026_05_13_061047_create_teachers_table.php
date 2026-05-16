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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id('id_profesor');

            $table->string('nombre', 100);
            $table->string('apellidos', 100);
            $table->string('especialidad', 150)->nullable();

            $table->timestamps(); // Crea created_at y updated_at
            $table->softDeletes(); //Crea el campo deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
