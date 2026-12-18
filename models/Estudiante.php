<?php

declare(strict_types=1);

class Estudiante
{
    public function __construct(private readonly PDO $db)
    {
    }

    // Lista estudiantes ordenados alfabéticamente por apellido y nombre
    public function listar(): array
    {
        $sql = 'SELECT estudiante_id, nombre, apellido, email, fecha_nacimiento
                FROM estudiantes
                ORDER BY apellido ASC, nombre ASC';
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function obtener(string $id): ?array
    {
        $sql = 'SELECT estudiante_id, nombre, apellido, email, fecha_nacimiento
                FROM estudiantes
                WHERE estudiante_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $estudiante = $stmt->fetch();

        return $estudiante !== false ? $estudiante : null;
    }

    public function crear(array $data): string
    {
        $sql = 'INSERT INTO estudiantes (estudiante_id, nombre, apellido, email, fecha_nacimiento)
                VALUES (:estudiante_id, :nombre, :apellido, :email, :fecha_nacimiento)
                RETURNING estudiante_id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'estudiante_id' => $data['estudiante_id'],
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'email' => $data['email'],
            'fecha_nacimiento' => $data['fecha_nacimiento'],
        ]);

        return (string) $stmt->fetchColumn();
    }

    public function actualizar(string $id, array $data): bool
    {
        $sql = 'UPDATE estudiantes
                SET nombre = :nombre,
                    apellido = :apellido,
                    email = :email,
                    fecha_nacimiento = :fecha_nacimiento
                WHERE estudiante_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'email' => $data['email'],
            'fecha_nacimiento' => $data['fecha_nacimiento'],
        ]);

        return $stmt->rowCount() > 0;
    }

    public function eliminar(string $id): bool
    {
        $sql = 'DELETE FROM estudiantes WHERE estudiante_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
