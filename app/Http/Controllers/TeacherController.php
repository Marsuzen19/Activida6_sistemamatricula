<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(StoreTeacherRequest $request)
    {
        Teacher::create($request->validated());
        return redirect()->route('web.teachers.index')->with('success', 'Profesor registrado correctamente.');
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('teachers.edit', compact('teacher'));
    }

    public function update(UpdateTeacherRequest $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->update($request->validated());
        return redirect()->route('web.teachers.index')->with('success', 'Datos del profesor actualizados correctamente.');
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $nombreCompleto = $teacher->nombre . ' ' . $teacher->apellidos;
        $teacher->delete();
        return redirect()->route('web.teachers.index')->with('success', "El profesor [{$nombreCompleto}] ha sido eliminado.");
    }
}