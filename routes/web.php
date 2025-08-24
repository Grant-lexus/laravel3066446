<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;
use App\Http\Controllers\AdivinarController;
use App\Http\Controllers\FactorialControlle;
use App\Http\Controllers\CalificacionesController;
use App\Http\Controllers\EjerciciodificilController;
use App\Http\Controllers\MultiplicacionController;
use App\Http\Controllers\BonusController6;


Route::get('/a', function () {
    return view('welcome');
});

Route::get('calcular', [OperacionesController::class, 'calcularFormulario'])->name('calcular.formulario');
Route::post('calcular', [OperacionesController::class, 'calcularOperacion'])->name('calcular.operaciones');

Route::get('sobamelalampara', [AdivinarController::class,'adivinameElNumero'])->name('aladin.formulario'); 
Route::post('sobamelalampara2', [AdivinarController::class,'operacionAdivinar'])->name('aladin.operacion');

Route::get('factorial', [FactorialControlle::class ,'factorialvista'])->name('factorial.vista');
Route::post('factorial', [FactorialControlle::class ,'calcularFactorial'])->name('factorial.calcular');


Route::get('Notas', [CalificacionesController::class, 'mostrarFormulario'])->name('Nota.vista');
Route::post('Notas', [CalificacionesController::class, 'procesarNotas'])->name('Operaciones.Notas');

Route::get('TablaMultiplicar', [MultiplicacionController::class, 'tablaMultiplicar'])->name('TablaMultiplicar.vista');
Route::post('TablaMultiplicar', [MultiplicacionController::class, 'procesarMultiplicar'])->name('TablaMultiplicar.procesar');

Route::get('Ejerciciodificil', [EjerciciodificilController::class, 'VistaDificil'])->name('vista.dificil');
Route::post('Ejerciciodificil', [EjerciciodificilController::class, 'ProcesarDificil'])->name('procesar.dificil');

Route::get('Bonus', [BonusController6::class, 'vistaBonus'])->name('vista.bonus');
Route::post('Bonus', [BonusController6::class, 'calcularBonus'])->name('calcular.bonus');
