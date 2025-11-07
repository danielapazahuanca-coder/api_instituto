<?php
// controllers/ConceptoPagoController.php

require_once __DIR__ . '/../models/ConceptoPago.php';
require_once __DIR__ . '/../utils/Response.php';

class ConceptoPagoController {
    public function getAll() {
        $model = new ConceptoPago();
        Response::success('Conceptos de pago obtenidos', $model->getAll());
    }

    public function getById($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new ConceptoPago();
        $c = $model->getById($id);
        $c ? Response::success('Concepto encontrado', $c) : Response::error('No encontrado', 404);
    }

    public function create() {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['nombre']) || !isset($input['monto_base']) || !isset($input['tipo'])) {
            Response::error('Faltan campos: nombre, monto_base, tipo', 400);
        }
        $model = new ConceptoPago();
        if ($model->create($input)) {
            Response::success('Concepto de pago creado');
        } else {
            Response::error('Error al crear concepto', 500);
        }
    }

    public function update($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) Response::error('Datos no válidos', 400);
        $model = new ConceptoPago();
        if ($model->update($id, $input)) {
            Response::success('Concepto actualizado');
        } else {
            Response::error('Error al actualizar', 500);
        }
    }

    public function delete($id) {
        if (!is_numeric($id)) Response::error('ID inválido', 400);
        $model = new ConceptoPago();
        if ($model->delete($id)) {
            Response::success('Concepto desactivado');
        } else {
            Response::error('Error al desactivar', 500);
        }
    }
}
?>