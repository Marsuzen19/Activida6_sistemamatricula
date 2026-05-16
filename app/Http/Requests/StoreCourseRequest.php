<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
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
            'nombre_curso' => 'required|string|max:100',
            //'codigo_curso' => 'required|string|max:20|unique:courses,codigo_curso',//ocultado para que no de error en la web
            'creditos'     => 'required|integer|min:1|max:10', 
            'descripcion'  => 'nullable|string',
        ];
    }
}
