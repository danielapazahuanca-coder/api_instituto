<?php
// controllers/GrupoController.php

require_once __DIR__ . '/../models/Grupo.php';
require_once __DIR__ . '/../utils/Response.php';

class GrupoController {
    public function getAll() {
        $model = new Grupo();
        Response::success('Grupos obtenidos', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Grupo();
        $g = $model->getById($id);
        $g ? Response::success('Grupo encontrado', $g) : Response::error('No encontrado', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['codigo']) || !isset($input['materia_id']) || !isset($input['periodo_academico_id']) || !isset($input['cupo_maximo'])) {
            Response::error('Faltan campos: codigo, materia_id, periodo_academico_id, cupo_maximo', 400);
        }
        $model = new Grupo();
        if ($model->create($input)) {
            Response::success('Grupo creado');
        } else {
            Response::error('Error al crear grupo', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Grupo();
        if ($model->update($id, $input)) {
            Response::success('Grupo actualizado');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Grupo();
        if ($model->delete($id)) {
            Response::success('Grupo cancelado');
        } else {
            Response::error('Error al cancelar', 500);
        }
    }
}
?>