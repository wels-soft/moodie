<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Inscripcion.php';

class InscripcionController extends BaseController
{
    private Inscripcion $inscripcionModel;

    public function __construct(PDO $db)
    {
        $this->inscripcionModel = new Inscripcion($db);
    }

    public function index(): never
    {
        try {
            $inscripciones = $this->inscripcionModel->listar();
            $this->jsonResponse(['data' => $inscripciones], 200);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al listar las inscripciones.'], 500);
        }
    }

    public function store(): never
    {
        try {
            $input = $this->getJsonInput();
            $cursoId = filter_var($input['curso_id'] ?? null, FILTER_VALIDATE_INT);
            $estudianteId = filter_var($input['estudiante_id'] ?? null, FILTER_VALIDATE_INT);

            if ($cursoId === false || $cursoId <= 0 || $estudianteId === false || $estudianteId <= 0) {
                throw new InvalidArgumentException('Debe seleccionar un curso y un estudiante válidos.');
            }

            $id = $this->inscripcionModel->inscribir($cursoId, $estudianteId);

            $this->jsonResponse([
                'message' => 'Inscripción registrada correctamente.',
                'data' => ['inscripcion_id' => $id],
            ], 201);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (RuntimeException $e) {
            $code = in_array($e->getCode(), [404, 409], true) ? $e->getCode() : 500;
            $this->jsonResponse(['error' => $e->getMessage()], $code);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al registrar la inscripción.'], 500);
        }
    }

    public function destroy(int $id): never
    {
        try {
            $deleted = $this->inscripcionModel->desinscribir($id);
            if (!$deleted) {
                $this->jsonResponse(['error' => 'Inscripción no encontrada.'], 404);
            }
            $this->jsonResponse(['message' => 'Inscripción eliminada correctamente.'], 200);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al eliminar la inscripción.'], 500);
        }
    }
}
