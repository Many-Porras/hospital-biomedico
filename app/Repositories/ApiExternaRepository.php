<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Http;

class ApiExternaRepository
{

    public function equiposExternos()
    {

        return Http::get(
        'https://jsonplaceholder.typicode.com/users'
        )->json();

    }



    public function mantenimientosExternos()
    {

        return Http::get(
        'https://jsonplaceholder.typicode.com/posts'
        )->json();

    }

}