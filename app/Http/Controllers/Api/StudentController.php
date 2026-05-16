<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return StudentResource::collection($students);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());
        return new StudentResource($student);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //$student = Student::findOrFail($id); //lo quito porque ya hace la busqueda automatica dentro de la funcion
        return new StudentResource($student);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        //$student = Student::findOrFail($id); //lo quito porque ya hace la busqueda automatica dentro de la funcion
        $student->update($request->validated());
        return new StudentResource($student);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //extraigo el nombre del alumno para mostrarlo en el mensaje de eliminacion
        $nombreAlumno = $student->nombre . ' ' . $student->apellidos;
        $idEliminado = $student->id_alumno;
        //$student = Student::findOrFail($id); //lo quito porque ya hace la busqueda automatica dentro de la funcion
        $student->delete();
        return response()->json([
            'status' =>'success',
            'message'=>"El estudiante [{$nombreAlumno}] ha sido eliminado correctamente.",
            'id_eliminado' => $idEliminado
        ], 200);
    }
}
