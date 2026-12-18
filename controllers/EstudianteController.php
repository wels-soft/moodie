<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/Estudiante.php';

class EstudianteController extends BaseController
{
    private Estudiante $estudianteModel;

    public function __construct(PDO $db)
    {
        $this->estudianteModel = new Estudiante($db);
    }

    public function index(): never
    {
        try {
            $estudiantes = $this->estudianteModel->listar();
            $this->jsonResponse(['data' => $estudiantes], 200);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al listar los estudiantes.'], 500);
        }
    }

    public function show(int $id): never
    {
        try {
            $estudiante = $this->estudianteModel->obtener($id);
            if ($estudiante === null) {
                $this->jsonResponse(['error' => 'Estudiante no encontrado.'], 404);
            }
            $this->jsonResponse(['data' => $estudiante], 200);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al obtener el estudiante.'], 500);
        }
    }

    public function store(): never
    {
        try {
            $data = $this->validatePayload($this->getJsonInput());
            $id = $this->estudianteModel->crear($data);
            $estudiante = $this->estudianteModel->obtener($id);

            $this->jsonResponse([
                'message' => 'Estudiante creado correctamente.',
                'data' => $estudiante,
            ], 201);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (PDOException $e) {
            if ($e->getCode() === '23505') {
                $this->jsonResponse(['error' => 'Ya existe un estudiante registrado con ese email.'], 409);
            }
            $this->jsonResponse(['error' => 'Error al crear el estudiante.'], 500);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al crear el estudiante.'], 500);
        }
    }

    public function update(int $id): never
    {
        try {
            $data = $this->validatePayload($this->getJsonInput());
            $updated = $this->estudianteModel->actualizar($id, $data);

            if (!$updated) {
                $this->jsonResponse(['error' => 'Estudiante no encontrado.'], 404);
            }

            $estudiante = $this->estudianteModel->obtener($id);
            $this->jsonResponse([
                'message' => 'Estudiante actualizado correctamente.',
                'data' => $estudiante,
            ], 200);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (PDOException $e) {
            if ($e->getCode() === '23505') {
                $this->jsonResponse(['error' => 'Ya existe otro estudiante registrado con ese email.'], 409);
            }
            $this->jsonResponse(['error' => 'Error al actualizar el estudiante.'], 500);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al actualizar el estudiante.'], 500);
        }
    }

    public function destroy(int $id): never
    {
        try {
            $deleted = $this->estudianteModel->eliminar($id);
            if (!$deleted) {
                $this->jsonResponse(['error' => 'Estudiante no encontrado.'], 404);
            }
            $this->jsonResponse(['message' => 'Estudiante eliminado correctamente.'], 200);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al eliminar el estudiante.'], 500);
        }
    }

    /**
     * @return array{nombre: string, apellido: string, email: string, fecha_nacimiento: string}
     */
    private function validatePayload(array $input): array
    {
        $nombre = trim((string) ($input['nombre'] ?? ''));
        $apellido = trim((string) ($input['apellido'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $fechaNacimiento = trim((string) ($input['fecha_nacimiento'] ?? ''));

        if ($nombre === '' || mb_strlen($nombre) > 100) {
            throw new InvalidArgumentException('El nombre es obligatorio y debe tener máximo 100 caracteres.');
        }
        if ($apellido === '' || mb_strlen($apellido) > 100) {
            throw new InvalidArgumentException('El apellido es obligatorio y debe tener máximo 100 caracteres.');
        }
        if ($email === '' || mb_strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('El email es obligatorio y debe tener un formato válido.');
        }
        if (!$this->isValidDate($fechaNacimiento)) {
            throw new InvalidArgumentException('La fecha de nacimiento es obligatoria (formato YYYY-MM-DD).');
        }

        return [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'email' => mb_strtolower($email),
            'fecha_nacimiento' => $fechaNacimiento,
        ];
    }
}
