<?php

namespace App\Http\Controllers;

use App\Models\Aprendizaje;
use App\Models\Empleado;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\AprendizajeRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class AprendizajeController extends Controller
{
    public function index(Request $request): View
    {
        $aprendizajes = Aprendizaje::with('estudiante', 'empleado')->paginate();
        return view('aprendizaje.index', compact('aprendizajes'))
            ->with('i', ($request->input('page', 1) - 1) * $aprendizajes->perPage());
    }

    public function create(): View
    {
        $aprendizaje = new Aprendizaje();
        $estudiantes = Estudiante::all();
        $empleados   = Empleado::all();
        return view('aprendizaje.create', compact('aprendizaje', 'estudiantes', 'empleados'));
    }

    public function store(AprendizajeRequest $request): RedirectResponse
    {
        Aprendizaje::create($request->validated());
        return Redirect::route('aprendizajes.index')
            ->with('success', 'Registro de aprendizaje creado exitosamente.');
    }

    public function show(Aprendizaje $aprendizaje): View
    {
        $aprendizaje->load('estudiante', 'empleado');
        return view('aprendizaje.show', compact('aprendizaje'));
    }

    public function edit(Aprendizaje $aprendizaje): View
    {
        $estudiantes = Estudiante::all();
        $empleados   = Empleado::all();
        return view('aprendizaje.edit', compact('aprendizaje', 'estudiantes', 'empleados'));
    }

    public function update(AprendizajeRequest $request, Aprendizaje $aprendizaje): RedirectResponse
    {
        $aprendizaje->update($request->validated());
        return Redirect::route('aprendizajes.index')
            ->with('success', 'Registro de aprendizaje actualizado exitosamente.');
    }

    public function destroy(Aprendizaje $aprendizaje): RedirectResponse
    {
        $aprendizaje->delete();
        return Redirect::route('aprendizajes.index')
            ->with('success', 'Registro de aprendizaje eliminado exitosamente.');
    }
}
