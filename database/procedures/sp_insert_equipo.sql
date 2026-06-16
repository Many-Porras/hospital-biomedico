CREATE OR REPLACE PROCEDURE
sp_insert_equipo(
p_nombre VARCHAR,
p_modelo VARCHAR,
p_serie VARCHAR,
p_area VARCHAR,
p_tipo VARCHAR,
p_fecha DATE,
p_estado VARCHAR
)

LANGUAGE plpgsql

AS $$
BEGIN

INSERT INTO equipos(
nombre,
modelo,
serie,
area,
tipo,
fecha_adquisicion,
estado
)

VALUES(
p_nombre,
p_modelo,
p_serie,
p_area,
p_tipo,
p_fecha,
p_estado
);

END;
$$;