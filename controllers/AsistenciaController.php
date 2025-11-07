<?php
// controllers/AsistenciaController.php

require_once __DIR__ . '/../models/Asistencia.php';
require_once __DIR__ . '/../utils/Response.php';

class AsistenciaController {
    public function getAll() {
        $model = new Asistencia();
        Response::success('Asistencias obtenidas', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Asistencia();
        $a = $model->getById($id);
        $a ? Response::success('Asistencia encontrada', $a) : Response::error('No encontrada', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['grupo_id']) || !isset($input['estudiante_id']) || !isset($input['fecha']) || !isset($input['estado'])) {
            Response::error('Faltan campos: grupo_id, estudiante_id, fecha, estado', 400);
        }
        $model = new Asistencia();
        if ($model->create($input)) {
            Response::success('Asistencia registrada');
        } else {
            Response::error('Error al registrar asistencia', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Asistencia();
        if ($model->update($id, $input)) {
            Response::success('Asistencia actualizada');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Asistencia();
        if ($model->delete($id)) {
            Response::success('Asistencia eliminada');
        } else {
            Response::error('Error al eliminar', 500);
        }
    }
}
?>