<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('formulario');
})->name('formulario');

Route::post('/procesar-contacto', function (Request $request) {
    $datos = $request->validate([
        'nombre' => 'required|string|max:100',
        'telefono' => 'required|string|max:30',
        'direccion' => 'required|string|max:255',
        'email' => 'required|email|max:100',
        'estado_civil' => 'required|string'
    ]);

    return redirect()->route('resultado')->with('contacto', $datos);
})->name('procesar');

Route::get('/resultado', function () {
    if (!session()->has('contacto')) {
        return redirect()->route('formulario');
    }

    return view('resultado', [
        'contacto' => session('contacto')
    ]);
})->name('resultado');
