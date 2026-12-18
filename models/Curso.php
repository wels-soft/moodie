<?php

declare(strict_types=1);

class Curso
{
    public function __construct(private readonly PDO $db)
    {
    }

    // Trae los cursos ordenados del más reciente al más antiguo
    public function listar(): array
    {
        $sql = 'SELECT curso_id, nombre, descripcion, fecha_inicio, fecha_fin
                FROM cursos
                ORDER BY curso_id DESC';
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function obtener(int $id): ?array
    {
        $sql = 'SELECT curso_id, nombre, descripcion, fecha_inicio, fecha_fin
                FROM cursos
                WHERE curso_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $curso = $stmt->fetch();

        return $curso !== false ? $curso : null;
    }

    public function crear(array $data): int
    {
        $sql = 'INSERT INTO cursos (nombre, descripcion, fecha_inicio, fecha_fin)
                VALUES (:nombre, :descripcion, :fecha_inicio, :fecha_fin)
                RETURNING curso_id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => $data['fecha_fin'],
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function actualizar(int $id, array $data): bool
    {
        $sql = 'UPDATE cursos
                SET nombre = :nombre,
                    descripcion = :descripcion,
                    fecha_inicio = :fecha_inicio,
                    fecha_fin = :fecha_fin
                WHERE curso_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'],
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => $data['fecha_fin'],
        ]);

        return $stmt->rowCount() > 0;
    }

    public function eliminar(int $id): bool
    {
        $sql = 'DELETE FROM cursos WHERE curso_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
