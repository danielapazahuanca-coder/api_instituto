<?php
// controllers/EvaluacionController.php

require_once __DIR__ . '/../models/Evaluacion.php';
require_once __DIR__ . '/../utils/Response.php';

class EvaluacionController {
    public function getAll() {
        $model = new Evaluacion();
        Response::success('Evaluaciones obtenidas', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Evaluacion();
        $e = $model->getById($id);
        $e ? Response::success('Evaluación encontrada', $e) : Response::error('No encontrada', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['grupo_id']) || !isset($input['tipo_evaluacion_id']) || !isset($input['nombre']) || !isset($input['fecha']) || !isset($input['puntaje_maximo']) || !isset($input['porcentaje'])) {
            Response::error('Faltan campos: grupo_id, tipo_evaluacion_id, nombre, fecha, puntaje_maximo, porcentaje', 400);
        }
        $model = new Evaluacion();
        if ($model->create($input)) {
            Response::success('Evaluación creada');
        } else {
            Response::error('Error al crear evaluación', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Evaluacion();
        if ($model->update($id, $input)) {
            Response::success('Evaluación actualizada');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Evaluacion();
        if ($model->delete($id)) {
            Response::success('Evaluación cancelada');
        } else {
            Response::error('Error al cancelar', 500);
        }
    }
}
?>