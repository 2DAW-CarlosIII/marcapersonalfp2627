<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamiliaProfesionalRequest;
use App\Models\FamiliaProfesional;
use Illuminate\View\View;
use Illuminate\Http\Request;

class FamiliaProfesionalController extends Controller
{

    public function index(Request $request): View
    {
        $consulta = FamiliaProfesional::orderBy('nombre');

        if ($request->filled('texto')) {
            $consulta->where('nombre', 'like', '%' . $request->input('texto') . '%')->orWhere('descripcion', 'like', '%' . $request->input('texto') . '%');
        }

        $consulta->withCount('ciclos');

        return view('familias-profesionales.index', ['familiasProfesionales' => $consulta->get()]);
    }

    public function show(int $id): View
    {
        $familiaProfesional = FamiliaProfesional::findOrFail($id);

        return view('familias-profesionales.show', [
            'familiaProfesional' => $familiaProfesional
        ]);
    }

    public function create(): View
    {
        return view('familias-profesionales.create');
    }

    public function store(FamiliaProfesionalRequest $request)
    {
        $datos = $request->validated();
        // Hasta el Bloque 6 no hay base de datos: se valida y se redirige, sin guardar nada.
        return redirect()->route('familias-profesionales.index')
            ->with('mensaje', "Familia profesional «{$datos['nombre']}» creada.");
    }

    public function edit(int $id): View
    {
        $familiaProfesional = FamiliaProfesional::findOrFail($id);

        return view('familias-profesionales.edit', [
            'familiaProfesional' => $familiaProfesional,
        ]);
    }

    public function update(FamiliaProfesionalRequest $request, int $id)
    {
        abort_unless(isset($this->familiasProfesionales[$id]), 404);
        $datos = $request->validated();
        // Hasta el Bloque 6 no hay base de datos: se valida y se redirige, sin guardar nada.
        return redirect()->route('familias-profesionales.show', ['id' => $id])
            ->with('mensaje', "Familia profesional «{$datos['nombre']}» actualizada.");
    }
}
