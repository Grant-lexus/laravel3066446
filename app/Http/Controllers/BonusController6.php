<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BonusController6 extends Controller
{
    public function vistaBonus()
    {
        return view('bonus');
    }

    public function calcularBonus(Request $request)
    {
        // Validación primero
        $request->validate([
            'cantidad' => 'required|numeric|min:1'
        ]);

        $cantidad = $request->input('cantidad');

        $mayores = 0;
        $menores = 0;
        $iguales = 0;
        $numeros = [];

        for ($i = 0; $i < $cantidad; $i++) {
            $numero = rand(-225, 450);
            $numeros[] = $numero;

            if ($numero > 0) {
                $mayores++;
            } elseif ($numero < 0) {
                $menores++;
            } else {
                $iguales++;
            }
        }

        return view('bonus', compact('numeros', 'mayores', 'menores', 'iguales'));
    }
}
