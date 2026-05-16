<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(StoreStudentRequest $request)
    {
        Student::create($request->validated());
        return redirect()->route('web.students.index')->with('success', 'Alumno registrado correctamente.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());
        return redirect()->route('web.students.index')->with('success', 'Datos del alumno actualizados correctamente.');
    }

    public function destroy(Student $student)
    {
        $nombreCompleto = $student->nombre . ' ' . $student->apellidos;
        $student->delete();
        return redirect()->route('web.students.index')->with('success', "El estudiante [{$nombreCompleto}] ha sido eliminado correctamente.");
    }
}