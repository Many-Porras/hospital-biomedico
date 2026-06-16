<?php

namespace App\Http\Controllers;
use App\Services\ApiExternaService;

class ApiExternaController extends Controller
{

    protected $service;

    public function __construct(

    ApiExternaService $service

    )

    {
        $this->service=$service;
    }


    public function equiposExternos()
    {

        return response()
        ->json(
        $this->service
        ->equiposExternos()
        );

    }



    public function mantenimientosExternos()

    {

        return response()
        ->json(
        $this->service
        ->mantenimientosExternos()
        );

    }

}