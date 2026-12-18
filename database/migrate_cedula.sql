-- Migra estudiante_id de INT a VARCHAR(10) conservando las inscripciones existentes

BEGIN;

-- Quita la clave foránea para poder cambiar el tipo en ambas tablas
ALTER TABLE inscripciones
    DROP CONSTRAINT IF EXISTS inscripciones_estudiante_id_fkey;

-- Quita el autoincremental antes de convertir a texto
ALTER TABLE estudiantes
    ALTER COLUMN estudiante_id DROP IDENTITY IF EXISTS;

-- Rellena con ceros a la izquierda para mantener formato de 10 dígitos
ALTER TABLE estudiantes
    ALTER COLUMN estudiante_id TYPE VARCHAR(10)
    USING LPAD(estudiante_id::TEXT, 10, '0');

ALTER TABLE inscripciones
    ALTER COLUMN estudiante_id TYPE VARCHAR(10)
    USING LPAD(estudiante_id::TEXT, 10, '0');

-- Restaura la relación actualizando y borrando en cascada
ALTER TABLE inscripciones
    ADD CONSTRAINT inscripciones_estudiante_id_fkey
    FOREIGN KEY (estudiante_id)
    REFERENCES estudiantes(estudiante_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE;

COMMIT;
