<?php
// controllers/ProfesorController.php

require_once __DIR__ . '/../models/Profesor.php';
require_once __DIR__ . '/../utils/Response.php';

class ProfesorController {
    public function getAll() {
        $model = new Profesor();
        Response::success('Profesores obtenidos', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Profesor();
        $p = $model->getById($id);
        $p ? Response::success('Profesor encontrado', $p) : Response::error('No encontrado', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['usuario_id']) || !isset($input['codigo_profesor'])) {
            Response::error('Faltan campos: usuario_id, codigo_profesor', 400);
        }
        $model = new Profesor();
        if ($model->create($input)) {
            Response::success('Profesor registrado');
        } else {
            Response::error('Error al registrar profesor', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Profesor();
        if ($model->update($id, $input)) {
            Response::success('Profesor actualizado');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Profesor();
        if ($model->delete($id)) {
            Response::success('Profesor eliminado');
        } else {
            Response::error('Error al eliminar', 500);
        }
    }
}
?>