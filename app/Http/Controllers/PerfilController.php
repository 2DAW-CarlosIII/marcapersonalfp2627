<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;

class PerfilController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(?int $id = null) :View
    {
        $usuario = $id === null
            ? auth()->user()
            : User::with(['curriculo', 'proyectos'])->findOrFail($id);

        return view('perfil', ['id' => $id, 'usuario' => $usuario]);
    }
}
