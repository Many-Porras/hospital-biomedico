<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class EquipoRepository
{

    public function listar()
    {

        return DB::select(
            "SELECT * FROM fn_listar_equipos()"
        );

    }


    public function guardar($dto)
    {

        DB::statement(
            "CALL sp_insert_equipo(
            ?,?,?,?,?,?,?)",

            [

                $dto->nombre,
                $dto->modelo,
                $dto->serie,
                $dto->area,
                $dto->tipo,
                $dto->fecha_adquisicion,
                $dto->estado

            ]

        );

    }


    public function actualizar($id,$dto)
    {

        DB::statement(
            "CALL sp_update_equipo(
            ?,?,?,?,?,?,?,?)",

            [

                $id,
                $dto->nombre,
                $dto->modelo,
                $dto->serie,
                $dto->area,
                $dto->tipo,
                $dto->fecha_adquisicion,
                $dto->estado

            ]

        );

    }


    public function eliminar($id)
    {

        DB::statement(
            "CALL sp_delete_equipo(?)",

            [

                $id

            ]

        );

    }

}