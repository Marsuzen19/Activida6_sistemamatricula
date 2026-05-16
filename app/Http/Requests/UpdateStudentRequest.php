<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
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
        // Capturamos el ID del alumno que se está editando desde la URL de la ruta, se usa por los campos unicos
        $studentId = $this->route('student') ? $this->route('student')->id_alumno : null;
        return [
            'nombre'           => 'required|string|max:100',
            'apellidos'        => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date|before:today',      
            'dni'              => "required|string|size:8|unique:students,dni,{$studentId},id_alumno",
            'direccion'        => 'nullable|string|max:255',
            'telefono'         => 'nullable|string|max:9',
            'email'            => "required|email|max:100|unique:students,email,{$studentId},id_alumno",
            'estado_matricula' => 'nullable|string|in:activo,inactivo,egresado',
        ];
    }
}
