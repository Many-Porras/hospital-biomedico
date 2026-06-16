<?php

namespace App\Http\Controllers;
use App\Services\EquipoService;
use App\DTOs\EquipoDTO;
use Illuminate\Http\Request;

class EquipoController extends Controller
{

    protected $service;

    public function __construct(
        EquipoService $service
    )
    {
        $this->service=$service;
    }


    public function index()
    {
        $equipos=
        $this->service
        ->listar();

        return view(
            'equipos.index',
            compact('equipos')
        );

    }



    public function listarJson()
    {
        $equipos=
        $this->service
        ->listar();

        return response()
        ->json(
            $equipos
        );

    }


    public function store(Request $request)
    {

        $dto=
        new EquipoDTO($request);
        $this->service
        ->guardar($dto);

        return redirect()
        ->back();

    }


    public function update(
        Request $request,
        $id
    )
    {

        $dto=
        new EquipoDTO($request);
        $this->service
        ->actualizar($id,$dto);

        return redirect()
        ->back();

    }


    public function destroy($id)
    {

        $this->service
        ->eliminar($id);
        return redirect()
        ->back();

    }

}