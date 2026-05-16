<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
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
            // 1. ID Principal de la Matrícula
            'id'              => $this->id_matricula, 

            'alumno'          => new StudentResource($this->whenLoaded('student')),
            'curso'           => new CourseResource($this->whenLoaded('course')),
            'profesor'        => new TeacherResource($this->whenLoaded('teacher')),
            'horario'         => new ScheduleResource($this->whenLoaded('schedule')),

            'semestre'        => $this->semestre,
            'fecha_matricula' => $this->fecha_matricula,
            'nota_final'      => $this->nota_final !== null ? (float) $this->nota_final : null,
            'estado'          => $this->estado,
        ];
    }
}
