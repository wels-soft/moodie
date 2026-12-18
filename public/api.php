<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/CursoController.php';
require_once __DIR__ . '/../controllers/EstudianteController.php';
require_once __DIR__ . '/../controllers/InscripcionController.php';

function sendApiError(string $message, int $statusCode): never
{
    http_response_code($statusCode);
    echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

function parseIntId(?string $rawId): ?int
{
    if ($rawId === null || $rawId === '') {
        return null;
    }

    $id = filter_var($rawId, FILTER_VALIDATE_INT);
    if ($id === false || $id <= 0) {
        sendApiError('El identificador proporcionado no es válido.', 400);
    }

    return $id;
}

try {
    $db = Database::getConnection();
} catch (Throwable) {
    sendApiError('No se pudo establecer conexión con la base de datos.', 500);
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$resource = '';
$rawId = null;

// Soporta rutas tipo /api.php/cursos/1 o parámetros ?accion=cursos&id=1
$pathInfo = trim((string) ($_SERVER['PATH_INFO'] ?? ''), '/');
if ($pathInfo !== '') {
    $segments = explode('/', $pathInfo);
    $resource = strtolower($segments[0] ?? '');
    if (isset($segments[1]) && $segments[1] !== '') {
        $rawId = trim($segments[1]);
    }
} elseif (isset($_GET['accion'])) {
    $resource = strtolower(trim((string) $_GET['accion']));
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $rawId = trim((string) $_GET['id']);
    }
}

$controller = match ($resource) {
    'cursos' => new CursoController($db),
    'estudiantes' => new EstudianteController($db),
    'inscripciones' => new InscripcionController($db),
    default => null,
};

if ($controller === null) {
    sendApiError('Recurso no encontrado. Use cursos, estudiantes o inscripciones.', 404);
}

// Estudiantes usa cédula (texto de 10 dígitos); cursos e inscripciones usan ID numérico
$id = $controller instanceof EstudianteController ? $rawId : parseIntId($rawId);

switch ($method) {
    case 'GET':
        if ($id !== null) {
            if ($controller instanceof InscripcionController) {
                sendApiError('Operación no soportada para inscripciones individuales.', 400);
            }
            $controller->show($id);
        }
        $controller->index();

    case 'POST':
        $controller->store();

    case 'PUT':
        if ($id === null) {
            sendApiError('Se requiere un ID para actualizar el recurso.', 400);
        }
        if ($controller instanceof InscripcionController) {
            sendApiError('Las inscripciones no admiten actualización.', 400);
        }
        $controller->update($id);

    case 'DELETE':
        if ($id === null) {
            sendApiError('Se requiere un ID para eliminar el recurso.', 400);
        }
        $controller->destroy($id);

    default:
        sendApiError('Método HTTP no permitido.', 405);
}
