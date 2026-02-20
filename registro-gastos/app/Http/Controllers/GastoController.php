<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GastoController extends Controller
{
    public function index()
    {
        // Obtener gastos de la sesión o inicializar array vacío
        $gastos = session()->get('gastos', []);

        // Calcular total acumulado
        $total = array_sum(array_column($gastos, 'monto'));

        return view('gastos', compact('gastos', 'total'));
    }

    public function store(Request $request)
    {
        // Validaciones
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0.01'
        ]);

        // Obtener gastos actuales
        $gastos = session()->get('gastos', []);

        // Agregar nuevo gasto
        $gastos[] = [
            'descripcion' => $request->descripcion,
            'monto' => $request->monto
        ];

        // Guardar nuevamente en sesión
        session()->put('gastos', $gastos);

        return redirect()->route('gastos.index');
    }

    public function limpiar()
    {
        session()->forget('gastos');

        return redirect()->route('gastos.index');
    }

    public function eliminar($index)
{
    $gastos = session()->get('gastos', []);

    if (isset($gastos[$index])) {
        unset($gastos[$index]);

        // Reindexar array para evitar huecos
        $gastos = array_values($gastos);

        session()->put('gastos', $gastos);
    }

    return redirect()->route('gastos.index')
        ->with('success', 'Gasto eliminado correctamente');
}
}
