<?php

namespace App\Http\Controllers;

use App\Models\AsistenciaTarea;
use App\Models\Clase;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\AsistenciaTareaRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AsistenciaTareaController extends Controller
{
    public function index(Request $request): View
    {
        $asistenciaTareas = AsistenciaTarea::with('estudiante', 'clase')->paginate();
        return view('asistencia-tarea.index', compact('asistenciaTareas'))
            ->with('i', ($request->input('page', 1) - 1) * $asistenciaTareas->perPage());
    }

    public function create(): View
    {
        $asistenciaTarea = new AsistenciaTarea();
        $estudiantes     = Estudiante::all();
        $clases          = Clase::all();
        return view('asistencia-tarea.create', compact('asistenciaTarea', 'estudiantes', 'clases'));
    }

    public function store(AsistenciaTareaRequest $request): RedirectResponse
    {
        AsistenciaTarea::create($request->validated());
        return Redirect::route('asistencia-tareas.index')
            ->with('success', 'Asistencia registrada exitosamente.');
    }

    public function show(AsistenciaTarea $asistenciaTarea): View
    {
        $asistenciaTarea->load('estudiante', 'clase');
        return view('asistencia-tarea.show', compact('asistenciaTarea'));
    }

    public function edit(AsistenciaTarea $asistenciaTarea): View
    {
        $estudiantes = Estudiante::all();
        $clases      = Clase::all();
        return view('asistencia-tarea.edit', compact('asistenciaTarea', 'estudiantes', 'clases'));
    }

    public function update(AsistenciaTareaRequest $request, AsistenciaTarea $asistenciaTarea): RedirectResponse
    {
        $asistenciaTarea->update($request->validated());
        return Redirect::route('asistencia-tareas.index')
            ->with('success', 'Asistencia actualizada exitosamente.');
    }

    public function destroy(AsistenciaTarea $asistenciaTarea): RedirectResponse
    {
        $asistenciaTarea->delete();
        return Redirect::route('asistencia-tareas.index')
            ->with('success', 'Registro eliminado exitosamente.');
    }
}
