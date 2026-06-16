<?php

namespace App\Services;

use App\Repositories\EquipoRepository;

class EquipoService
{

    protected $repository;

    public function __construct(

    EquipoRepository $repository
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


    public function actualizar($id,$dto)
    {
        $this->repository
        ->actualizar($id,$dto);
    }


    public function eliminar($id)
    {
        $this->repository
        ->eliminar($id);
    }

}