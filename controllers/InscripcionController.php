<?php
// controllers/InscripcionController.php

require_once __DIR__ . '/../models/Inscripcion.php';
require_once __DIR__ . '/../utils/Response.php';

class InscripcionController {
    public function getAll() {
        $model = new Inscripcion();
        Response::success('Inscripciones obtenidas', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Inscripcion();
        $i = $model->getById($id);
        $i ? Response::success('Inscripción encontrada', $i) : Response::error('No encontrada', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['estudiante_id']) || !isset($input['grupo_id'])) {
            Response::error('Faltan campos: estudiante_id, grupo_id', 400);
        }
        $model = new Inscripcion();
        if ($model->create($input)) {
            Response::success('Inscripción registrada');
        } else {
            Response::error('Error al registrar inscripción', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Inscripcion();
        if ($model->update($id, $input)) {
            Response::success('Inscripción actualizada');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Inscripcion();
        if ($model->delete($id)) {
            Response::success('Inscripción eliminada');
        } else {
            Response::error('Error al eliminar', 500);
        }
    }
}
?>