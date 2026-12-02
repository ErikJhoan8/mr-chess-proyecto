<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\EmpleadoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class EmpleadoController extends Controller
{
    public function index(Request $request): View
    {
        $empleados = Empleado::paginate();
        return view('empleado.index', compact('empleados'))
            ->with('i', ($request->input('page', 1) - 1) * $empleados->perPage());
    }

    public function create(): View
    {
        $empleado = new Empleado();
        return view('empleado.create', compact('empleado'));
    }

    public function store(EmpleadoRequest $request): RedirectResponse
    {
        Empleado::create($request->validated());
        return Redirect::route('empleados.index')
            ->with('success', 'Empleado registrado exitosamente.');
    }

    public function show(Empleado $empleado): View
    {
        return view('empleado.show', compact('empleado'));
    }

    public function edit(Empleado $empleado): View
    {
        return view('empleado.edit', compact('empleado'));
    }

    public function update(EmpleadoRequest $request, Empleado $empleado): RedirectResponse
    {
        $empleado->update($request->validated());
        return Redirect::route('empleados.index')
            ->with('success', 'Empleado actualizado exitosamente.');
    }

    public function destroy(Empleado $empleado): RedirectResponse
    {
        $empleado->delete();
        return Redirect::route('empleados.index')
            ->with('success', 'Empleado eliminado exitosamente.');
    }
}
