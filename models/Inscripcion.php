<?php

declare(strict_types=1);

class Inscripcion
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function listar(): array
    {
        $sql = 'SELECT
                    i.inscripcion_id,
                    i.curso_id,
                    i.estudiante_id,
                    i.fecha_inscripcion,
                    c.nombre AS curso_nombre,
                    e.nombre AS estudiante_nombre,
                    e.apellido AS estudiante_apellido,
                    e.email AS estudiante_email
                FROM inscripciones i
                INNER JOIN cursos c ON c.curso_id = i.curso_id
                INNER JOIN estudiantes e ON e.estudiante_id = i.estudiante_id
                ORDER BY i.inscripcion_id DESC';
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function inscribir(int $cursoId, string $estudianteId): int
    {
        $sql = 'INSERT INTO inscripciones (curso_id, estudiante_id)
                VALUES (:curso_id, :estudiante_id)
                RETURNING inscripcion_id';
        $stmt = $this->db->prepare($sql);

        try {
            $stmt->execute([
                'curso_id' => $cursoId,
                'estudiante_id' => $estudianteId,
            ]);

            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            // 23505 = duplicado, 23503 = curso o estudiante inexistente
            if ($e->getCode() === '23505') {
                throw new RuntimeException('El estudiante ya está inscrito en este curso.', 409, $e);
            }
            if ($e->getCode() === '23503') {
                throw new RuntimeException('El curso o estudiante especificado no existe.', 404, $e);
            }
            throw $e;
        }
    }

    public function desinscribir(int $inscripcionId): bool
    {
        $sql = 'DELETE FROM inscripciones WHERE inscripcion_id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $inscripcionId]);

        return $stmt->rowCount() > 0;
    }
}
