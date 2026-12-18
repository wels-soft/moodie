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

    public function show(string $id): never
    {
        try {
            $this->assertValidCedula($id);
            $estudiante = $this->estudianteModel->obtener($id);
            if ($estudiante === null) {
                $this->jsonResponse(['error' => 'Estudiante no encontrado.'], 404);
            }
            $this->jsonResponse(['data' => $estudiante], 200);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al obtener el estudiante.'], 500);
        }
    }

    public function store(): never
    {
        try {
            $input = $this->getJsonInput();
            $cedula = trim((string) ($input['estudiante_id'] ?? ''));
            $this->assertValidCedula($cedula);

            $data = $this->validatePayload($input);
            $data['estudiante_id'] = $cedula;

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
                $this->jsonResponse(['error' => 'Ya existe un estudiante registrado con esa cédula o correo.'], 409);
            }
            $this->jsonResponse(['error' => 'Error al crear el estudiante.'], 500);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al crear el estudiante.'], 500);
        }
    }

    public function update(string $id): never
    {
        try {
            $input = $this->getJsonInput();
            $cedulaActual = trim((string) ($input['cedula_actual'] ?? $id));
            $nuevaCedula = trim((string) ($input['nueva_cedula'] ?? $input['estudiante_id'] ?? $cedulaActual));

            $this->assertValidCedula($cedulaActual);
            $this->assertValidCedula($nuevaCedula);

            $data = $this->validatePayload($input);
            $data['estudiante_id'] = $nuevaCedula;

            $updated = $this->estudianteModel->actualizar($cedulaActual, $data);

            if (!$updated) {
                $this->jsonResponse(['error' => 'Estudiante no encontrado.'], 404);
            }

            $estudiante = $this->estudianteModel->obtener($nuevaCedula);
            $this->jsonResponse([
                'message' => 'Estudiante actualizado correctamente.',
                'data' => $estudiante,
            ], 200);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (PDOException $e) {
            if ($e->getCode() === '23505') {
                $this->jsonResponse(['error' => 'Ya existe otro estudiante registrado con esa cédula o correo.'], 409);
            }
            $this->jsonResponse(['error' => 'Error al actualizar el estudiante.'], 500);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al actualizar el estudiante.'], 500);
        }
    }

    public function destroy(string $id): never
    {
        try {
            $this->assertValidCedula($id);
            $deleted = $this->estudianteModel->eliminar($id);
            if (!$deleted) {
                $this->jsonResponse(['error' => 'Estudiante no encontrado.'], 404);
            }
            $this->jsonResponse(['message' => 'Estudiante eliminado correctamente.'], 200);
        } catch (InvalidArgumentException $e) {
            $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (Throwable) {
            $this->jsonResponse(['error' => 'Error al eliminar el estudiante.'], 500);
        }
    }

    // Valida que la cédula tenga 10 dígitos numéricos
    private function assertValidCedula(string $cedula): void
    {
        if (preg_match('/^\d{10}$/', $cedula) !== 1) {
            throw new InvalidArgumentException('La cédula es obligatoria y debe tener exactamente 10 dígitos numéricos.');
        }
    }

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
            throw new InvalidArgumentException('El correo es obligatorio y debe tener un formato válido.');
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
