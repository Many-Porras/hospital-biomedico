CREATE OR REPLACE FUNCTION
fn_listar_equipos()
RETURNS TABLE(
id int,
nombre varchar,
modelo varchar,
serie varchar,
area varchar,
tipo varchar,
fecha_adquisicion date,
estado varchar
)

AS $$
BEGIN
RETURN QUERY

SELECT
e.id,
e.nombre,
e.modelo,
e.serie,
e.area,
e.tipo,
e.fecha_adquisicion,
e.estado

FROM equipos e
WHERE
e.is_deleted=false;

END;
$$
