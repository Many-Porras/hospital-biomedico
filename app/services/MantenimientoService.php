<?php

namespace App\Services;

use App\Repositories\MantenimientoRepository;

class MantenimientoService
{

    protected $repository;

    public function __construct(

    MantenimientoRepository $repository

    )

    {
        $this->repository=$repository;
    }


    public function listar()
    {
        return
        $this->repository
        ->listar();
    }


    public function guardar($dto)
    {
        $this->repository
        ->guardar($dto);
    }

}