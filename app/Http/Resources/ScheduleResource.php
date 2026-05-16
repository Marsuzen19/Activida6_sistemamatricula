<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleResource extends JsonResource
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

            'id'          => $this->id_horario, // 1. ID Principal
            'curso'       => new CourseResource($this->whenLoaded('course')),

            'dia_semana'  => $this->dia_semana,
            'hora_inicio' => $this->hora_inicio,
            'hora_fin'    => $this->hora_fin,
            'aula'        => $this->aula,
        ];
    }
}
