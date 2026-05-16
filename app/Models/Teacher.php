<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'id_profesor';

    //protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'nombre',
        'apellidos',
        'especialidad',
    ];
    public function enrollments(): HasMany
    {
        // Un profesor tiene muchas matrículas
        // 'id_profesor' es la llave foránea dentro de la tabla enrollments
        return $this->hasMany(Enrollment::class, 'id_profesor');
    }
        
}
