<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'enrollments';
    protected $primaryKey = 'id_matricula';
    public $incrementing = true;

    protected $fillable = [
        'id_alumno',
        'id_curso',
        'id_profesor',
        'id_horario',
        'semestre',
        'fecha_matricula',
        'nota_final',
        'estado',
    ];
    /**
     * Una matrícula pertenece a un Alumno.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'id_alumno');
    }

    /**
     * Una matrícula pertenece a un Curso.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'id_curso');
    }

    /**
     * Una matrícula puede tener un Profesor asignado.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'id_profesor');
    }

    /**
     * Una matrícula puede estar amarrada a un Horario específico.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'id_horario');
    }
}
