<?php

namespace App\Http\Controllers;

use App\Http\Requests\CicloFormativoRequest;
use App\Models\CicloFormativo;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CicloFormativoController extends Controller
{

    public function index(Request $request): View
    {
        $consulta = CicloFormativo::orderBy('nombre');

        if ($request->filled('texto')) {
            $consulta->where('nombre', 'like', '%' . $request->input('texto') . '%')->orWhere('descripcion', 'like', '%' . $request->input('texto') . '%');
        }

        $consulta->with('familia');

        return view('ciclos-formativos.index', ['ciclosFormativos' => $consulta->get()]);
    }

    public function show(int $id): View
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);

        return view('ciclos-formativos.show', [
            'cicloFormativo' => $cicloFormativo,
        ]);
    }

    public function create(): View
    {
        return view('ciclos-formativos.create');
    }

    public function store(CicloFormativoRequest $request)
    {
        $datos = $request->validated();
        // Hasta el Bloque 6 no hay base de datos: se valida y se redirige, sin guardar nada.
        return redirect()->route('ciclos-formativos.index')
            ->with('mensaje', "Ciclo formativo «{$datos['nombre']}» creado.");
    }

    public function edit(int $id): View
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);

        return view('ciclos-formativos.edit', [
            'cicloFormativo' => $cicloFormativo,
        ]);
    }

    public function update(CicloFormativoRequest $request, int $id)
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);
        $datos = $request->validated();
        // Hasta el Bloque 6 no hay base de datos: se valida y se redirige, sin guardar nada.
        return redirect()->route('ciclos-formativos.show', ['id' => $id])
            ->with('mensaje', "Ciclo formativo «{$datos['nombre']}» actualizado.");
    }

}
