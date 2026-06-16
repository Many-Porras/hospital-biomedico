<?php

namespace App\DTOs;

class MantenimientoDTO
{

    public $equipo_id;
    public $tipo;
    public $fecha;
    public $tecnico;
    public $descripcion;
    public $proxima_fecha;

    public function __construct($request)
    {

        $this->equipo_id=$request->equipo_id;
        $this->tipo=$request->tipo;
        $this->fecha=$request->fecha;
        $this->tecnico=$request->tecnico;
        $this->descripcion=$request->descripcion;
        $this->proxima_fecha=$request->proxima_fecha;

    }

}