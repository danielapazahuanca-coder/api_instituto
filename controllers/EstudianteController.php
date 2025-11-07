<?php
// controllers/EstudianteController.php

require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../utils/Response.php';

class EstudianteController {
    public function getAll() {
        $model = new Estudiante();
        Response::success('Estudiantes obtenidos', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Estudiante();
        $e = $model->getById($id);
        $e ? Response::success('Estudiante encontrado', $e) : Response::error('No encontrado', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['usuario_id']) || !isset($input['codigo_estudiante']) || !isset($input['tipo_estudiante'])) {
            Response::error('Faltan campos: usuario_id, codigo_estudiante, tipo_estudiante', 400);
        }
        $model = new Estudiante();
        if ($model->create($input)) {
            Response::success('Estudiante registrado');
        } else {
            Response::error('Error al registrar estudiante', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Estudiante();
        if ($model->update($id, $input)) {
            Response::success('Estudiante actualizado');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Estudiante();
        if ($model->delete($id)) {
            Response::success('Estudiante eliminado');
        } else {
            Response::error('Error al eliminar', 500);
        }
    }
}
?>