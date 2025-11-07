<?php
// controllers/PeriodoAcademicoController.php

require_once __DIR__ . '/../models/PeriodoAcademico.php';
require_once __DIR__ . '/../utils/Response.php';

class PeriodoAcademicoController {
    public function getAll() {
        $model = new PeriodoAcademico();
        Response::success('Períodos académicos obtenidos', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new PeriodoAcademico();
        $p = $model->getById($id);
        $p ? Response::success('Período encontrado', $p) : Response::error('No encontrado', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['nombre']) || !isset($input['anio']) || !isset($input['tipo']) || !isset($input['fecha_inicio']) || !isset($input['fecha_fin'])) {
            Response::error('Faltan campos: nombre, anio, tipo, fecha_inicio, fecha_fin', 400);
        }
        $model = new PeriodoAcademico();
        if ($model->create($input)) {
            Response::success('Período académico creado');
        } else {
            Response::error('Error al crear período', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new PeriodoAcademico();
        if ($model->update($id, $input)) {
            Response::success('Período actualizado');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new PeriodoAcademico();
        if ($model->delete($id)) {
            Response::success('Período finalizado');
        } else {
            Response::error('Error al finalizar período', 500);
        }
    }
}
?>