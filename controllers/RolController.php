<?php
// controllers/RolController.php

require_once __DIR__ . '/../models/Rol.php';
require_once __DIR__ . '/../utils/Response.php';

class RolController {
    public function getAll() {
        $model = new Rol();
        Response::success('Roles obtenidos', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Rol();
        $r = $model->getById($id);
        $r ? Response::success('Rol encontrado', $r) : Response::error('No encontrado', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['nombre'])) {
            Response::error('Falta el nombre del rol', 400);
        }
        $model = new Rol();
        if ($model->create($input)) {
            Response::success('Rol creado');
        } else {
            Response::error('Error al crear rol', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Rol();
        if ($model->update($id, $input)) {
            Response::success('Rol actualizado');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Rol();
        if ($model->delete($id)) {
            Response::success('Rol eliminado');
        } else {
            Response::error('No se puede eliminar: está en uso o no existe', 500);
        }
    }
}
?>