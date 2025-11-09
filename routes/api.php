<?php
// routes/api.php

function loadController($name) {
    $file = __DIR__ . "/../controllers/{$name}Controller.php";
    if (file_exists($file)) {
        require_once $file;
        return true;
    }
    return false;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$patterns = [
    '/^\/[^\/]+\/api\//',
    '/^\/api\//'          
];
$path = preg_replace($patterns, '', $uri);
$segments = explode('/', trim($path, '/'));

$resource = $segments[0] ?? null;
$id = $segments[1] ?? null;

if ($resource === 'login' && $method === 'POST') {
    require_once __DIR__ . '/../controllers/AuthController.php';
    $controller = new AuthController();
    $controller->login();
    return;
}

switch ($resource) {
    case 'carreras':
        if (!loadController('Carrera')) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Controlador no encontrado']);
            return;
        }
        $ctrl = new CarreraController();

        if ($id) {
            if ($method === 'GET') {
                $ctrl->getById($id);
            } elseif ($method === 'PUT') {
                $ctrl->update($id);
            } elseif ($method === 'DELETE') {
                $ctrl->delete($id);
            } else {
                Response::error('Método no permitido', 405);
            }
        } else {
            if ($method === 'GET') {
                $ctrl->getAll();
            } elseif ($method === 'POST') {
                $ctrl->create();
            } else {
                Response::error('Método no permitido', 405);
            }
        }
        break;
    case 'usuarios':
        if (!loadController('Usuario')) break;
        $ctrl = new UsuarioController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'estudiantes':
        if (!loadController('Estudiante')) break;
        $ctrl = new EstudianteController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'profesores':
        if (!loadController('Profesor')) break;
        $ctrl = new ProfesorController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'materias':
        if (!loadController('Materia')) break;
        $ctrl = new MateriaController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'grupos':
        if (!loadController('Grupo')) break;
        $ctrl = new GrupoController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;
            case 'inscripciones':
        if (!loadController('Inscripcion')) break;
        $ctrl = new InscripcionController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'notas':
        if (!loadController('Nota')) break;
        $ctrl = new NotaController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'asistencias':
        if (!loadController('Asistencia')) break;
        $ctrl = new AsistenciaController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'pagos':
        if (!loadController('Pago')) break;
        $ctrl = new PagoController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;
            case 'roles':
        if (!loadController('Rol')) break;
        $ctrl = new RolController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'periodos_academicos':
        if (!loadController('PeriodoAcademico')) break;
        $ctrl = new PeriodoAcademicoController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'conceptos_pago':
        if (!loadController('ConceptoPago')) break;
        $ctrl = new ConceptoPagoController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;

    case 'evaluaciones':
        if (!loadController('Evaluacion')) break;
        $ctrl = new EvaluacionController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;
            case 'modalidad':
        if (!loadController('Modalidad')) break;
        $ctrl = new ModalidadController();
        if ($id) {
            if ($method === 'GET') $ctrl->getById($id);
            elseif ($method === 'PUT') $ctrl->update($id);
            elseif ($method === 'DELETE') $ctrl->delete($id);
            else Response::error('Método no permitido', 405);
        } else {
            if ($method === 'GET') $ctrl->getAll();
            elseif ($method === 'POST') $ctrl->create();
            else Response::error('Método no permitido', 405);
        }
        break;
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Endpoint not found']);
}