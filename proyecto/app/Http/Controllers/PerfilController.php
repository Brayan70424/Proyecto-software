<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarPerfilRequest;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    // Muestra el perfil del usuario autenticado
    public function show(Request $request)
    {
        $usuario = $request->user();

        return view('perfil', [
            'usuario' => $usuario,
            'completadas' => $usuario->tareas()->where('estado', 'Completada')->count(),
        ]);
    }

    // Guarda los cambios de nombre y correo (solo del propio usuario)
    public function update(ActualizarPerfilRequest $request)
    {
        $request->user()->update($request->safe()->only(['nombre', 'correo']));

        return redirect()
            ->route('perfil')
            ->with('exito', 'Cambios guardados.');
    }
}
