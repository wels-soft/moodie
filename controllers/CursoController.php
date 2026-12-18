<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Curso.php';

class CursoController extends BaseController
{
    private Curso $cursoModel;

    public function __construct(PDO $db)
    {
        $this->cursoModel = new Curso($db);
    }

    public function index(): never
    {
        try {
            $cursos = $this->cursoModel->listar();
            $this->jsonResponse(['data' => $cursos], 200);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al listar los cursos.'], 500);
        }
    }

    public function show(int $id): never
    {
        try {
            $curso = $this->cursoModel->obtener($id);
            if ($curso === null) {
                $this->jsonResponse(['error' => 'Curso no encontrado.'], 404);
            }
            $this->jsonResponse(['data' => $curso], 200);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al obtener el curso.'], 500);
        }
    }

    public function store(): never
    {
        try {
            $data = $this->validatePayload($this->getJsonInput());
            $id = $this->cursoModel->crear($data);
            $curso = $this->cursoModel->obtener($id);

            $this->jsonResponse([
                'message' => 'Curso creado correctamente.',
                'data' => $curso,
            ], 201);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al crear el curso.'], 500);
        }
    }

    public function update(int $id): never
    {
        try {
            $data = $this->validatePayload($this->getJsonInput());
            $updated = $this->cursoModel->actualizar($id, $data);

            if (!$updated) {
                $this->jsonResponse(['error' => 'Curso no encontrado.'], 404);
            }

            $curso = $this->cursoModel->obtener($id);
            $this->jsonResponse([
                'message' => 'Curso actualizado correctamente.',
                'data' => $curso,
            ], 200);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al actualizar el curso.'], 500);
        }
    }

    public function destroy(int $id): never
    {
        try {
            $deleted = $this->cursoModel->eliminar($id);
            if (!$deleted) {
                $this->jsonResponse(['error' => 'Curso no encontrado.'], 404);
            }
            $this->jsonResponse(['message' => 'Curso eliminado correctamente.'], 200);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al eliminar el curso.'], 500);
        }
    }

    /**
     * @return array{nombre: string, descripcion: ?string, fecha_inicio: string, fecha_fin: string}
     */
    private function validatePayload(array $input): array
    {
        $nombre = trim((string) ($input['nombre'] ?? ''));
        $descripcion = isset($input['descripcion']) ? trim((string) $input['descripcion']) : null;
        $fechaInicio = trim((string) ($input['fecha_inicio'] ?? ''));
        $fechaFin = trim((string) ($input['fecha_fin'] ?? ''));

        if ($nombre === '' || mb_strlen($nombre) > 150) {
            throw new InvalidArgumentException('El nombre del curso es obligatorio y debe tener máximo 150 caracteres.');
        }
        if (!$this->isValidDate($fechaInicio) || !$this->isValidDate($fechaFin)) {
            throw new InvalidArgumentException('Las fechas de inicio y fin son obligatorias (formato YYYY-MM-DD).');
        }
        if ($fechaFin < $fechaInicio) {
            throw new InvalidArgumentException('La fecha de fin no puede ser anterior a la fecha de inicio.');
        }

        return [
            'nombre' => $nombre,
            'descripcion' => $descripcion === '' ? null : $descripcion,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
        ];
    }
}
