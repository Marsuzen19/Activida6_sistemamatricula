<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEnrollmentRequest extends FormRequest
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
            // El prefijo 'sometimes|required' permite que en Postman envíes solo lo que quieres cambiar
            'id_alumno'         => 'sometimes|required|integer|exists:students,id_alumno',
            'id_curso'          => 'sometimes|required|integer|exists:courses,id_curso',
            
            'id_profesor'       => 'sometimes|nullable|integer|exists:teachers,id_profesor',
            'id_horario'        => 'sometimes|nullable|integer|exists:schedules,id_horario',
            
            'semestre'          => 'sometimes|required|string|max:20',
            'fecha_matricula'   => 'sometimes|required|date|date_format:Y-m-d',
            
            'nota_final'        => 'sometimes|nullable|numeric|between:0,20',
            'estado'            => 'sometimes|required|string|in:cursando,aprobado,desaprobado,retirado',
        ];
    }
}
