<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo; 
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'schedules';

    protected $primaryKey = 'id_horario';
    public $incrementing = true;

    protected $fillable = [
        'id_curso',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'aula',
    ];

    public function course(): BelongsTo
    {
        // 'id_curso' es la llave foránea dentro de la tabla 'schedules'
        return $this->belongsTo(Course::class, 'id_curso');
    }

    /* Un horario puede estar asignado en muchas matrículas
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'id_horario');
    }
}
