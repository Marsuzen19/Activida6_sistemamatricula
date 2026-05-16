<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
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
        //$courseId = $this->route('course') ? $this->route('course')->id_curso : null;//ocultado para que no de error en la pagina web

        return [
            'nombre_curso' => 'sometimes|required|string|max:100',
            
            // 2. Le decimos a la regla unique que ignore el registro actual usando su ID
            //'codigo_curso' => 'sometimes|required|string|max:20|unique:courses,codigo_curso,' . $courseId . ',id_curso',// ocultado para que no de error en la web
            
            'creditos'     => 'sometimes|required|integer|min:1|max:10',
            'descripcion'  => 'nullable|string',
        ];
    }
}
