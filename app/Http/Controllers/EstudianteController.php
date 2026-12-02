<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\EstudianteRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class EstudianteController extends Controller
{
    public function index(Request $request): View
    {
        $estudiantes = Estudiante::paginate();
        return view('estudiante.index', compact('estudiantes'))
            ->with('i', ($request->input('page', 1) - 1) * $estudiantes->perPage());
    }

    public function create(): View
    {
        $estudiante = new Estudiante();
        return view('estudiante.create', compact('estudiante'));
    }

    public function store(EstudianteRequest $request): RedirectResponse
    {
        Estudiante::create($request->validated());
        return Redirect::route('estudiantes.index')
            ->with('success', 'Estudiante registrado exitosamente.');
    }

    public function show(Estudiante $estudiante): View
    {
        return view('estudiante.show', compact('estudiante'));
    }

    public function edit(Estudiante $estudiante): View
    {
        return view('estudiante.edit', compact('estudiante'));
    }

    public function update(EstudianteRequest $request, Estudiante $estudiante): RedirectResponse
    {
        $estudiante->update($request->validated());
        return Redirect::route('estudiantes.index')
            ->with('success', 'Estudiante actualizado exitosamente.');
    }

    public function destroy(Estudiante $estudiante): RedirectResponse
    {
        $estudiante->delete();
        return Redirect::route('estudiantes.index')
            ->with('success', 'Estudiante eliminado exitosamente.');
    }
}
