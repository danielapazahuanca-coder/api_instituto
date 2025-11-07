<?php
// controllers/MateriaController.php

require_once __DIR__ . '/../models/Materia.php';
require_once __DIR__ . '/../utils/Response.php';

class MateriaController {
    public function getAll() {
        $model = new Materia();
        Response::success('Materias obtenidas', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Materia();
        $m = $model->getById($id);
        $m ? Response::success('Materia encontrada', $m) : Response::error('No encontrada', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['codigo']) || !isset($input['nombre']) || !isset($input['creditos'])) {
            Response::error('Faltan campos: codigo, nombre, creditos', 400);
        }
        $model = new Materia();
        if ($model->create($input)) {
            Response::success('Materia creada');
        } else {
            Response::error('Error al crear materia', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Materia();
        if ($model->update($id, $input)) {
            Response::success('Materia actualizada');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Materia();
        if ($model->delete($id)) {
            Response::success('Materia desactivada');
        } else {
            Response::error('Error al desactivar', 500);
        }
    }
}
?>