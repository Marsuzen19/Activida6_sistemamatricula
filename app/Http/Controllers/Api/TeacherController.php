<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Http\Resources\TeacherResource;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return TeacherResource::collection($teachers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeacherRequest $request)
    {
        $teacher = Teacher::create($request->validated());
        return new TeacherResource($teacher);
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        // $teacher = Teacher::findOrFail($id);
        return new TeacherResource($teacher);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        // $teacher = Teacher::findOrFail($id);
        $teacher->update($request->validated());
        return new TeacherResource($teacher);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        // $teacher = Teacher::findOrFail($id);
        $nombreProfesor = $teacher->nombre . ' ' . $teacher->apellidos;
        $idEliminado = $teacher->id_profesor;
        
        $teacher->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Profesor/a {$nombreProfesor} se elimino correctamente",
            'id_eliminado' => $idEliminado
        ], 200);
    }
}
