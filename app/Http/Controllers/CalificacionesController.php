<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalificacionesController extends Controller
{
    public function mostrarFormulario()
    {
        return view('Notas');
    }

    public function procesarNotas(Request $request)
    {
        $notas = $request->input('Notas');
        $intentos = session('intentos', 0) + 1;
        session(['intentos' => $intentos]);

        if (count($notas) !== 5 || collect($notas)->contains(function ($nota) {
            return $nota < 0 || $nota > 5;
        })) {
            return back()->with('error', 'Todas las notas deben estar entre 0 y 5.');
        }

        $promedio = round(array_sum($notas) / count($notas), 2);
        $aprobado = $promedio >= 3;


        return view('Notas', compact('notas', 'promedio', 'aprobado', 'intentos'));
    }
}
