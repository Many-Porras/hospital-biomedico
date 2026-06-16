CREATE TABLE mantenimientos(
id SERIAL PRIMARY KEY,
equipo_id INT NOT NULL,
tipo VARCHAR(50),
fecha DATE,
tecnico VARCHAR(100),
descripcion TEXT,
proxima_fecha DATE,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP,
CONSTRAINT fk_equipo
FOREIGN KEY(equipo_id)
REFERENCES equipos(id)
);