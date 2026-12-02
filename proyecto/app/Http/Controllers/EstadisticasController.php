<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EstadisticasController extends Controller
{
    private const ESTADOS = ['Pendiente', 'En progreso', 'Completada'];

    // Cuenta las tareas del usuario autenticado según su estado
    public function index(Request $request)
    {
        $porEstado = $request->user()->tareas()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $conteos = [];
        foreach (self::ESTADOS as $estado) {
            $conteos[$estado] = (int) ($porEstado[$estado] ?? 0);
        }

        $total = array_sum($conteos);

        return view('estadisticas', [
            'conteos' => $conteos,
            'total' => $total,
            'tasa' => $total > 0 ? (int) round($conteos['Completada'] / $total * 100) : 0,
        ]);
    }
}
