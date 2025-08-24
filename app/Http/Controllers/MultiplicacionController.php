<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MultiplicacionController extends Controller
{
   public function tablaMultiplicar(){
        return view('TablaMultiplicar');
    }

public function procesarMultiplicar(Request $request)
{
    $request->validate([
        'numero' => 'required|integer|min:0|max:10'
    ]);

    $numero = $request->input('numero');
    $multiplicacion = 1;

    for ($i = 1; $i <= $numero; $i++) {
        $multiplicacion *= $i;
    }

    return view('TablaMultiplicar', [
        'Multiplicacion' => $multiplicacion,
        'numero' => $numero
    ]);
}

}
