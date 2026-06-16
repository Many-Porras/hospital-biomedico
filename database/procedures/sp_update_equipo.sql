CREATE OR REPLACE PROCEDURE
sp_update_equipo(
p_id INT,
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

UPDATE equipos
SET
nombre=p_nombre,
modelo=p_modelo,
serie=p_serie,
area=p_area,
tipo=p_tipo,
fecha_adquisicion=p_fecha,
estado=p_estado,
updated_at=CURRENT_TIMESTAMP
WHERE id=p_id;

END;
$$;