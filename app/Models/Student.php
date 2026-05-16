<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Importamos SoftDeletes
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory, SoftDeletes; 
    // 1. Le decimos a Laravel cuál es la clave primaria personalizada
    protected $primaryKey = 'id_alumno';

    protected $keyType = 'int';
    public $incrementing = true;

    // 2. Definimos los campos que se pueden llenar 
    protected $fillable = [
        'nombre',
        'apellidos',
        'fecha_nacimiento',
        'dni',
        'direccion',
        'telefono',
        'email',
        'estado_matricula',
    ];

    public function enrollments()
    {
        // El primer parámetro es el modelo relacionado.
        // El segundo parámetro es la llave foránea dentro de la tabla 'enrollments'.
        return $this->hasMany(Enrollment::class, 'id_alumno');
    }
}
