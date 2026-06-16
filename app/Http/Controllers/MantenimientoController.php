<?php

namespace App\Http\Controllers;
use App\Services\MantenimientoService;
use App\DTOs\MantenimientoDTO;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{

    protected $service;


    public function __construct(
        MantenimientoService $service
    )
    {
        $this->service = $service;
    }


    public function index()
    {

        $mantenimientos =
        $this->service
        ->listar();

        return view(
            'mantenimientos.index',
            compact('mantenimientos')
        );

    }


    public function create()
    {
        return view(
            'mantenimientos.create'
        );
    }


    public function store(
        Request $request
    )
    {

        $dto =
        new MantenimientoDTO($request);

        $this->service
        ->guardar($dto);

        return redirect()

        ->route(
            'mantenimientos.index'
        )

        ->with(
            'success',
            'Mantenimiento registrado'
        );

    }


}