<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdivinarController extends Controller
{
    public function adivinameElNumero(){

        if (!session()->has('numero')) {
            session(['numero' => rand(1, 70)]);
        }
        return view('adivinar');

}
public function operacionAdivinar(Request $request){
    $numero = session('numero');
    $respuesta = $request->input('respuesta');
    if($numero > $respuesta){
        session()->flash('mensaje', 'El número es mayor');
        return redirect()->route('aladin.formulario');
    }
    else if($numero < $respuesta){
        session()->flash('mensaje', 'El número es menor');
        session()->forget('numero');
        return redirect()->route('aladin.formulario');
    }
    else{

    }   
           return redirect()->route('aladin.formulario');
        session()->flash('mensaje', 'El número es correcto'); 
}
}


