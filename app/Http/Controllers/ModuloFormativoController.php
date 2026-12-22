<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModuloFormativoRequest;
use App\Models\ModuloFormativo;
use Illuminate\View\View;
use Illuminate\Http\Request;

class ModuloFormativoController extends Controller
{

    public function index(Request $request): View
    {
        $consulta = ModuloFormativo::orderBy('nombre');

        if ($request->filled('texto')) {
            $consulta->where('nombre', 'like', '%' . $request->input('texto') . '%')->orWhere('descripcion', 'like', '%' . $request->input('texto') . '%');
        }

        $consulta->with('ciclo');

        return view('modulos-formativos.index', ['modulosFormativos' => $consulta->get()]);
    }

    public function show(int $id): View
    {
        $moduloFormativo = ModuloFormativo::findOrFail($id);

        return view('modulos-formativos.show', [
            'moduloFormativo' => $moduloFormativo,
        ]);
    }

    public function create(): View
    {
        return view('modulos-formativos.create');
    }

    public function store(ModuloFormativoRequest $request)
    {
        $datos = $request->validated();
        // Hasta el Bloque 6 no hay base de datos: se valida y se redirige, sin guardar nada.
        return redirect()->route('modulos-formativos.index')
            ->with('mensaje', "Módulo formativo «{$datos['nombre']}» creado.");
    }

    public function edit(int $id): View
    {
        $moduloFormativo = ModuloFormativo::findOrFail($id);

        return view('modulos-formativos.edit', [
            'moduloFormativo' => $moduloFormativo,
        ]);
    }

    public function update(ModuloFormativoRequest $request, int $id)
    {
        abort_unless(isset($this->modulosFormativos[$id]), 404);
        $datos = $request->validated();
        // Hasta el Bloque 6 no hay base de datos: se valida y se redirige, sin guardar nada.
        return redirect()->route('modulos-formativos.show', ['id' => $id])
            ->with('mensaje', "Módulo formativo «{$datos['nombre']}» actualizado.");
    }
}
