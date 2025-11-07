<?php
// controllers/CarreraController.php

require_once __DIR__ . '/../models/Carrera.php';
require_once __DIR__ . '/../utils/Response.php';

class CarreraController {

    public function getAll() {
        $model = new Carrera();
        $carreras = $model->getAll();
        Response::success('Carreras obtenidas', $carreras);
    }

    public function getById($id) {
        if (!is_numeric($id)) {
            Response::error('ID inválido', 400);
        }
        $model = new Carrera();
        $carrera = $model->getById($id);
        if ($carrera) {
            Response::success('Carrera encontrada', $carrera);
        } else {
            Response::error('Carrera no encontrada', 404);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['codigo']) || !isset($input['nombre']) || !isset($input['modalidad_id'])) {
            Response::error('Datos incompletos: se requieren codigo, nombre y modalidad_id', 400);
        }

        $model = new Carrera();
        if ($model->create($input)) {
            Response::success('Carrera creada exitosamente');
        } else {
            Response::error('Error al crear la carrera', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) {
            Response::error('ID inválido', 400);
        }
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) {
            Response::error('No se recibieron datos para actualizar', 400);
        }

        $model = new Carrera();
        if ($model->update($id, $input)) {
            Response::success('Carrera actualizada');
        } else {
            Response::error('No se pudo actualizar la carrera', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) {
            Response::error('ID inválido', 400);
        }
        $model = new Carrera();
        if ($model->delete($id)) {
            Response::success('Carrera desactivada');
        } else {
            Response::error('Error al desactivar carrera', 500);
        }
    }
}
?>