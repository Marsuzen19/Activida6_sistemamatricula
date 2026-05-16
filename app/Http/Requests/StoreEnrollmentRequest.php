<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEnrollmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id_alumno'         => 'required|integer|exists:students,id_alumno',
            'id_curso'          => 'required|integer|exists:courses,id_curso',
            
            'id_profesor'       => 'nullable|integer|exists:teachers,id_profesor',
            'id_horario'        => 'nullable|integer|exists:schedules,id_horario',
            
            'semestre'          => 'required|string|max:20', 
            'fecha_matricula'   => 'required|date|date_format:Y-m-d', 
            
            'nota_final'        => 'nullable|numeric|between:0,20', 
            
            'estado'            => 'sometimes|string|in:cursando,aprobado,desaprobado,retirado',
        ];
    }
}
