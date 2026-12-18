-- Tablas principales de Moodie para PostgreSQL 18

CREATE TABLE IF NOT EXISTS cursos (
    curso_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL
);

-- La cédula de 10 dígitos funciona como clave primaria
CREATE TABLE IF NOT EXISTS estudiantes (
    estudiante_id VARCHAR(10) PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    fecha_nacimiento DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS inscripciones (
    inscripcion_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    curso_id INT NOT NULL REFERENCES cursos(curso_id) ON DELETE CASCADE,
    estudiante_id VARCHAR(10) NOT NULL REFERENCES estudiantes(estudiante_id) ON UPDATE CASCADE ON DELETE CASCADE,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (curso_id, estudiante_id)
);

-- Datos de prueba iniciales
INSERT INTO cursos (nombre, descripcion, fecha_inicio, fecha_fin)
VALUES
    ('Desarrollo Web con PHP 8.4', 'Arquitectura MVC, PDO y APIs RESTful modernas.', '2026-03-01', '2026-05-30'),
    ('PostgreSQL Avanzado', 'Modelado relacional, índices, CTEs y optimización de consultas.', '2026-04-01', '2026-06-15'),
    ('Administración de Servidores Linux', 'Despliegue seguro con Debian, Nginx y PHP-FPM.', '2026-04-15', '2026-07-10')
ON CONFLICT DO NOTHING;

INSERT INTO estudiantes (estudiante_id, nombre, apellido, email, fecha_nacimiento)
VALUES
    ('0912345678', 'Ana', 'García', 'ana.garcia@gmail.com', '2000-05-14'),
    ('0923456789', 'Carlos', 'Mendoza', 'carlos.mendoza@hotmail.com', '1998-11-22'),
    ('0934567890', 'Lucía', 'Fernández', 'lucia.fernandez@outlook.com', '2001-02-08'),
    ('0945678901', 'Mateo', 'Rojas', 'mateo.rojas@yahoo.com', '1999-08-30')
ON CONFLICT DO NOTHING;

INSERT INTO inscripciones (curso_id, estudiante_id)
SELECT c.curso_id, e.estudiante_id
FROM cursos c
JOIN estudiantes e ON (
    (c.nombre = 'Desarrollo Web con PHP 8.4' AND e.estudiante_id = '0912345678') OR
    (c.nombre = 'Desarrollo Web con PHP 8.4' AND e.estudiante_id = '0923456789') OR
    (c.nombre = 'PostgreSQL Avanzado' AND e.estudiante_id = '0934567890')
)
ON CONFLICT DO NOTHING;
