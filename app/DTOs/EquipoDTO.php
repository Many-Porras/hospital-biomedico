<?php

namespace App\DTOs;

class EquipoDTO
{

    public $nombre;
    public $modelo;
    public $serie;
    public $area;
    public $tipo;
    public $fecha_adquisicion;
    public $estado;

    public function __construct($request)
    {

        $this->nombre=$request->nombre;
        $this->modelo=$request->modelo;
        $this->serie=$request->serie;
        $this->area=$request->area;
        $this->tipo=$request->tipo;
        $this->fecha_adquisicion=$request->fecha_adquisicion;
        $this->estado=$request->estado;

    }

}