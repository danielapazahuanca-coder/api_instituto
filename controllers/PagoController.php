<?php
// controllers/PagoController.php

require_once __DIR__ . '/../models/Pago.php';
require_once __DIR__ . '/../utils/Response.php';

class PagoController {
    public function getAll() {
        $model = new Pago();
        Response::success('Pagos obtenidos', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Pago();
        $p = $model->getById($id);
        $p ? Response::success('Pago encontrado', $p) : Response::error('No encontrado', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['estudiante_id']) || !isset($input['concepto_pago_id']) || !isset($input['monto']) || !isset($input['fecha_emision'])) {
            Response::error('Faltan campos: estudiante_id, concepto_pago_id, monto, fecha_emision', 400);
        }
        $model = new Pago();
        if ($model->create($input)) {
            Response::success('Pago registrado');
        } else {
            Response::error('Error al registrar pago', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new Pago();
        if ($model->update($id, $input)) {
            Response::success('Pago actualizado');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new Pago();
        if ($model->delete($id)) {
            Response::success('Pago anulado');
        } else {
            Response::error('Error al anular', 500);
        }
    }
}
?>