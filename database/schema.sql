-- Esquema de base de datos para Moodie (PostgreSQL 18)
-- Base de datos: moodie_db

CREATE TABLE IF NOT EXISTS cursos (
    curso_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS estudiantes (
    estudiante_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    fecha_nacimiento DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS inscripciones (
    inscripcion_id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    curso_id INT NOT NULL REFERENCES cursos(curso_id) ON DELETE CASCADE,
    estudiante_id INT NOT NULL REFERENCES estudiantes(estudiante_id) ON DELETE CASCADE,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (curso_id, estudiante_id)
);

-- Datos semilla de prueba
INSERT INTO cursos (nombre, descripcion, fecha_inicio, fecha_fin)
VALUES
    ('Desarrollo Web con PHP 8.4', 'Arquitectura MVC, PDO y APIs RESTful modernas.', '2026-03-01', '2026-05-30'),
    ('PostgreSQL Avanzado', 'Modelado relacional, índices, CTEs y optimización de consultas.', '2026-04-01', '2026-06-15'),
    ('Administración de Servidores Linux', 'Despliegue seguro con Debian, Nginx y PHP-FPM.', '2026-04-15', '2026-07-10')
ON CONFLICT DO NOTHING;

INSERT INTO estudiantes (nombre, apellido, email, fecha_nacimiento)
VALUES
    ('Ana', 'García', 'ana.garcia@example.com', '2000-05-14'),
    ('Carlos', 'Mendoza', 'carlos.mendoza@example.com', '1998-11-22'),
    ('Lucía', 'Fernández', 'lucia.fernandez@example.com', '2001-02-08'),
    ('Mateo', 'Rojas', 'mateo.rojas@example.com', '1999-08-30')
ON CONFLICT DO NOTHING;

INSERT INTO inscripciones (curso_id, estudiante_id)
SELECT c.curso_id, e.estudiante_id
FROM cursos c
JOIN estudiantes e ON (
    (c.nombre = 'Desarrollo Web con PHP 8.4' AND e.email = 'ana.garcia@example.com') OR
    (c.nombre = 'Desarrollo Web con PHP 8.4' AND e.email = 'carlos.mendoza@example.com') OR
    (c.nombre = 'PostgreSQL Avanzado' AND e.email = 'lucia.fernandez@example.com')
)
ON CONFLICT DO NOTHING;
