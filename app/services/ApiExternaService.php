<?php

namespace App\Services;

use App\Repositories\ApiExternaRepository;

class ApiExternaService
{

    protected $repository;

    public function __construct(

    ApiExternaRepository $repository

    )

    {
        $this->repository=$repository;
    }


    public function equiposExternos()
    {

        $data=
        $this->repository
        ->equiposExternos();

        return collect($data)
        ->map(function($item){

            return [

                'id'=>$item['id'],
                'nombre'=>$item['name'],
                'codigo'=>$item['email'],
                'area'=>$item['company']['name']
            ];

        });

    }



    public function mantenimientosExternos()
    {

        $data=
        $this->repository
        ->mantenimientosExternos();

        return collect($data)
        ->map(function($item){
            return [

                'id'=>$item['id'],
                'tipo'=>$item['title'],
                'descripcion'=>$item['body'],
                'tecnico'=>$item['userId']

            ];

        });

    }

}