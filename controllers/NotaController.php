<?php
// controllers/NotaController.php

require_once __DIR__ . '/../models/Nota.php';
require_once __DIR__ . '/../utils/Response.php';

class NotaController {
    public function getAll() {
        $model = new Nota();
        Response::success('Notas obtenidas', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Nota();
        $n = $model->getById($id);
        $n ? Response::success('Nota encontrada', $n) : Response::error('No encontrada', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['evaluacion_id']) || !isset($input['estudiante_id'])) {
            Response::error('Faltan campos: evaluacion_id, estudiante_id', 400);
        }
        $model = new Nota();
        if ($model->create($input)) {
            Response::success('Nota registrada');
        } else {
            Response::error('Error al registrar nota', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Nota();
        if ($model->update($id, $input)) {
            Response::success('Nota actualizada');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Nota();
        if ($model->delete($id)) {
            Response::success('Nota eliminada');
        } else {
            Response::error('Error al eliminar', 500);
        }
    }
}
?>