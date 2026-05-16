<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /*return parent::toArray($request);*/
        return [
            'id'           => $this->id_curso, 
            'nombre'       => $this->nombre_curso, 
            'codigo'       => $this->codigo_curso, 
            'creditos'     => $this->creditos,
            'descripcion'  => $this->descripcion,
        ];
    }
}
