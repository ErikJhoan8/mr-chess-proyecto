<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Empleado;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\PagoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class PagoController extends Controller
{
    public function index(Request $request): View
    {
        $pagos = Pago::with('estudiante', 'empleado')->paginate();
        return view('pago.index', compact('pagos'))
            ->with('i', ($request->input('page', 1) - 1) * $pagos->perPage());
    }

    public function create(): View
    {
        $pago        = new Pago();
        $estudiantes = Estudiante::all();
        $empleados   = Empleado::all();
        return view('pago.create', compact('pago', 'estudiantes', 'empleados'));
    }

    public function store(PagoRequest $request): RedirectResponse
    {
        Pago::create($request->validated());
        return Redirect::route('pagos.index')
            ->with('success', 'Pago registrado exitosamente.');
    }

    public function show(Pago $pago): View
    {
        $pago->load('estudiante', 'empleado');
        return view('pago.show', compact('pago'));
    }

    public function edit(Pago $pago): View
    {
        $estudiantes = Estudiante::all();
        $empleados   = Empleado::all();
        return view('pago.edit', compact('pago', 'estudiantes', 'empleados'));
    }

    public function update(PagoRequest $request, Pago $pago): RedirectResponse
    {
        $pago->update($request->validated());
        return Redirect::route('pagos.index')
            ->with('success', 'Pago actualizado exitosamente.');
    }

    public function destroy(Pago $pago): RedirectResponse
    {
        $pago->delete();
        return Redirect::route('pagos.index')
            ->with('success', 'Pago eliminado exitosamente.');
    }
}
