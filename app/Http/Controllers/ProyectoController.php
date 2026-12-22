<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProyectoRequest;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProyectoController extends Controller
{

    public function index(Request $request): View
    {
        $consulta = Proyecto::orderBy('nombre');

        if ($request->filled('docente')) {
            $consulta->where('docente_id', $request->integer('docente'));
        }

        return view('proyectos.index', ['proyectos' => $consulta->with(['docente', 'participantes'])->get()]);
    }

    public function show(int $id): View
    {
        $proyecto = Proyecto::with(['docente', 'participantes'])->findOrFail($id);

        return view('proyectos.show', [
            'proyecto' => $proyecto,
            'id' => $id,
        ]);
    }

    public function create(): View
    {
        return view('proyectos.create');
    }

    public function store(ProyectoRequest $request)
    {
        $datos = $request->validated();
        // ...
        return redirect()->route('proyectos.index')
            ->with('mensaje', "Proyecto «{$datos['nombre']}» creado.");
    }

    public function edit(int $id): View
    {
        $proyecto = Proyecto::findOrFail($id);

        return view('proyectos.edit', [
            'proyecto' => $proyecto,
            'id' => $id,
        ]);
    }

    public function update(ProyectoRequest $request, int $id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $datos = $request->validated();
        // ...
        return redirect()->route('proyectos.show', ['id' => $id])
            ->with('mensaje', "Proyecto «{$datos['nombre']}» actualizado.");
    }
}
