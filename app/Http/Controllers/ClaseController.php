<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use App\Models\Empleado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\ClaseRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ClaseController extends Controller
{
    public function index(Request $request): View
    {
        $clases = Clase::with('empleado')->paginate();
        return view('clase.index', compact('clases'))
            ->with('i', ($request->input('page', 1) - 1) * $clases->perPage());
    }

    public function create(): View
    {
        $clase     = new Clase();
        $empleados = Empleado::all();
        return view('clase.create', compact('clase', 'empleados'));
    }

    public function store(ClaseRequest $request): RedirectResponse
    {
        Clase::create($request->validated());
        return Redirect::route('clases.index')
            ->with('success', 'Clase registrada exitosamente.');
    }

    public function show(Clase $clase): View
    {
        $clase->load('empleado');
        return view('clase.show', compact('clase'));
    }

    public function edit(Clase $clase): View
    {
        $empleados = Empleado::all();
        return view('clase.edit', compact('clase', 'empleados'));
    }

    public function update(ClaseRequest $request, Clase $clase): RedirectResponse
    {
        $clase->update($request->validated());
        return Redirect::route('clases.index')
            ->with('success', 'Clase actualizada exitosamente.');
    }

    public function destroy(Clase $clase): RedirectResponse
    {
        $clase->delete();
        return Redirect::route('clases.index')
            ->with('success', 'Clase eliminada exitosamente.');
    }
}
