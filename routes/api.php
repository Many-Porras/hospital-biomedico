<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\ApiExternaController;


Route::get(
'/equipos',
[

EquipoController::class,
'listarJson'
]
);


Route::get(
'/mantenimientos',
[
MantenimientoController::class,
'listarJson'
]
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
