<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class MantenimientoRepository
{

    public function guardar($dto)
    {

        DB::statement(
            "CALL sp_insert_mantenimiento(
            ?,?,?,?,?,?)",

            [

                $dto->equipo_id,
                $dto->tipo,
                $dto->fecha,
                $dto->tecnico,
                $dto->descripcion,
                $dto->proxima_fecha

            ]

        );

    }


    public function listar()
    {

        return DB::select(

        "
        SELECT
        m.*,
        e.nombre
        FROM mantenimientos m
        INNER JOIN equipos e
        ON e.id=m.equipo_id
        "

        );

    }

}