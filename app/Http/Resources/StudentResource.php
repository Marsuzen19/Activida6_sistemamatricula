<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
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
            'id'               => $this->id_alumno,
            'nombre'           => $this->nombre,
            'apellidos'        => $this->apellidos,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'dni'              => $this->dni,
            'direccion'        => $this->direccion,
            'telefono'         => $this->telefono,
            'email'            => $this->email,
            'estado_matricula' => $this->estado_matricula,
        ];
    }
}
