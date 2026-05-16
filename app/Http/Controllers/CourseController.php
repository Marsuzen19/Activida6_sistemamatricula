<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;

class CourseController extends Controller
{
    /**
     * Muestra la tabla de cursos.
     */
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    /**
     * Formulario para crear un curso.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Guardar el curso en la BD con código automático.
     */
    public function store(StoreCourseRequest $request)
    {
        // 💡 CORREGIDO: Extraemos los datos que ya fueron validados por el StoreCourseRequest
        $validated = $request->validated();

        // Generamos el código automático para cumplir con el NOT NULL de la BD
        $validated['codigo_curso'] = 'CUR-' . rand(1000, 9999);

        Course::create($validated);

        return redirect()->route('web.courses.index')->with('success', 'Curso creado correctamente.');
    }

    /**
     * Formulario para editar un curso (Buscando por ID explícito).
     */
    public function edit($id)
    {
        $course = Course::findOrFail($id);
        
        return view('courses.edit', compact('course'));
    }

    /**
     * Actualizar los datos del curso (Buscando por ID explícito).
     */
    public function update(UpdateCourseRequest $request, $id)
    {
        $course = Course::findOrFail($id);

        // 💡 CORREGIDO: Usamos directamente los datos limpios y validados por UpdateCourseRequest
        $course->update($request->validated());

        return redirect()->route('web.courses.index')->with('success', 'Curso actualizado correctamente.');
    }

    /**
     * Eliminar un curso (Buscando por ID explícito).
     */
    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $nombre = $course->nombre_curso;
        
        $course->delete();

        return redirect()->route('web.courses.index')->with('success', "El curso [{$nombre}] fue eliminado.");
    }
}