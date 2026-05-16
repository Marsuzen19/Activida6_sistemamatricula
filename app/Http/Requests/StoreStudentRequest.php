<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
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
            'nombre'           => 'required|string|max:100',
            'apellidos'        => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date|before:today',      
            'dni'              => 'required|string|size:8|unique:students,dni',
            'direccion'        => 'nullable|string|max:255',
            'telefono'         => 'nullable|string|max:9',
            'email'            => 'required|email|max:100|unique:students,email',
            'estado_matricula' => 'nullable|string|in:activo,inactivo,egresado',
        ];
    }
}
