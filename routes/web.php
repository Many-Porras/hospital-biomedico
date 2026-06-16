<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\ApiExternaController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource(
'equipos',
EquipoController::class
);

Route::resource(
'mantenimientos',
MantenimientoController::class
);

Route::get(
'/api-externa/equipos',
[

ApiExternaController::class,
'equiposExternos'
]
);

Route::get(
'/api-externa/mantenimientos',
[

ApiExternaController::class,
'mantenimientosExternos'
]

);
