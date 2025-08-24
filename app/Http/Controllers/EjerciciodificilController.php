<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EjerciciodificilController extends Controller
{
    public function VistaDificil()
    {
        return view('Sprintview');
    }

    public function ProcesarDificil(Request $request){
        $numeros = [];

        for ($i = 0; $i < 20; $i++) {
            $numeros[] = rand(1, 70);
    }

        $imparesmult8 = 0;
        $sumapares =0;
        $cantidadPares = 0;
        $mayorMult7 = null;
        $contarEspecificos = [6 => 0, 11 => 0, 17 => 0];


        foreach ($numeros as $n) {
            if ($n % 2 !== 0 && $n % 8 == 0) {
                $imparesmult8 ++;;
            }

            if($n % 2 == 0){
                $sumapares += $n;
                $cantidadPares++;
            }

            if ($n % 7 == 0) {
                if ($mayorMult7 === null || $n > $mayorMult7) {
                    $mayorMult7 = $n;
                }
            }

            if (in_array($n, [6, 11, 17])) {
                $contarEspecificos[$n]++;
            }
        }

        $promedioPares = $sumapares > 0 ? $sumapares / $cantidadPares : 0;
        return view('Sprintview',[
            'numeros' => $numeros,
            'imparesmult8' => $imparesmult8,
            'promedioPares'=> $promedioPares,
            'mayorMult7' => $mayorMult7,
            'contarEspecificos'=>$contarEspecificos
        ]);


    }
}