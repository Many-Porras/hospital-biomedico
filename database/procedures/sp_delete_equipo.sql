CREATE OR REPLACE PROCEDURE
sp_delete_equipo(
p_id INT
)
LANGUAGE plpgsql
AS $$
BEGIN

UPDATE equipos
SET
is_deleted=true,
updated_at=CURRENT_TIMESTAMP
WHERE id=p_id;

END;
$$;