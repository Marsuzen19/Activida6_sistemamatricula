<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'courses';
    protected $primaryKey = 'id_curso';
    public $incrementing = true;

    protected $fillable = [
        'nombre_curso',
        'codigo_curso',
        'creditos',
        'descripcion',
    ];


    public function schedules(): HasMany
    {
        // 'id_curso' es la llave foránea dentro de la tabla 'schedules'
        return $this->hasMany(Schedule::class, 'id_curso');
    }
    

    /**
     * Un curso aparece en muchas matrículas.
     */
    
    public function enrollments(): HasMany
    {
        // 'id_curso' es la llave foránea dentro de la tabla 'enrollments'
        return $this->hasMany(Enrollment::class, 'id_curso');
    }
    
}

