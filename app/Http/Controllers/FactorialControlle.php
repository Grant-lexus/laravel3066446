<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FactorialControlle extends Controller
{
    public function factorialvista(){
        return view('factorial');
    }

    public function calcularFactorial(Request $request){
        $numero = $request->input('numero');
        $factorial = null;

      
        if ($numero >= 0 && $numero <= 10) {
            $factorial = 1;
            for ($i = 1; $i <= $numero; $i++) {
                $factorial *= $i;
            }
        } else {
            $factorial = 'Error: el número debe ser mayor o igual a 0';
        }

        return view('factorial', ['factorial' => $factorial, 'numero' => $numero]);
    }
}

