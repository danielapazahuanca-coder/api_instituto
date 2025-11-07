<?php
// controllers/UsuarioController.php

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../utils/Response.php';

class UsuarioController {
    public function getAll() {
        $model = new Usuario();
        Response::success('Usuarios obtenidos', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Usuario();
        $u = $model->getById($id);
        $u ? Response::success('Usuario encontrado', $u) : Response::error('No encontrado', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['rol_id']) || !isset($input['nombre']) || !isset($input['apellido_paterno']) || !isset($input['ci']) || !isset($input['email']) || !isset($input['password'])) {
            Response::error('Faltan campos obligatorios: rol_id, nombre, apellido_paterno, ci, email, password', 400);
        }
        $model = new Usuario();
        if ($model->create($input)) {
            Response::success('Usuario creado');
        } else {
            Response::error('Error al crear usuario', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Usuario();
        if ($model->update($id, $input)) {
            Response::success('Usuario actualizado');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Usuario();
        if ($model->delete($id)) {
            Response::success('Usuario desactivado');
        } else {
            Response::error('Error al desactivar', 500);
        }
    }
}
?>