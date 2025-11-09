<?php
// controllers/ModalidadController.php

require_once __DIR__ . '/../models/Modalidad.php';
require_once __DIR__ . '/../utils/Response.php';

class ModalidadController {
    public function getAll() {
        $model = new Modalidad();
        Response::success('Modalidades obtenidas', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) {
            Response::error('ID inválido', 400);
        }
        $model = new Modalidad();
        $m = $model->getById($id);
        if ($m) {
            Response::success('Modalidad encontrada', $m);
        } else {
            Response::error('No encontrada', 404);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['nombre'])) {
            Response::error('Falta el campo obligatorio: nombre', 400);
        }
        $model = new Modalidad();
        if ($model->create($input)) {
            Response::success('Modalidad creada');
        } else {
            Response::error('Error al crear modalidad', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) {
            Response::error('ID inválido', 400);
        }
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) {
            Response::error('Datos no válidos', 400);
        }
        $model = new Modalidad();
        if ($model->update($id, $input)) {
            Response::success('Modalidad actualizada');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) {
            Response::error('ID inválido', 400);
        }
        $model = new Modalidad();
        if ($model->delete($id)) {
            Response::success('Modalidad desactivada');
        } else {
            Response::error('Error al desactivar', 500);
        }
    }
}
?>