<?php
// models/Pago.php

require_once __DIR__ . '/../config/Database.php';

class Pago {
    private $conn;
    private $table = 'pagos';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT p.*, 
                       CONCAT(u.nombre, ' ', u.apellido_paterno) as estudiante,
                       cp.nombre as concepto,
                       pa.nombre as periodo,
                       CONCAT(ur.nombre, ' ', ur.apellido_paterno) as registrado_por
                FROM " . $this->table . " p
                JOIN estudiantes e ON p.estudiante_id = e.id
                JOIN usuarios u ON e.usuario_id = u.id
                JOIN conceptos_pago cp ON p.concepto_pago_id = cp.id
                LEFT JOIN periodos_academicos pa ON p.periodo_academico_id = pa.id
                LEFT JOIN usuarios ur ON p.registrado_por = ur.id
                ORDER BY p.fecha_emision DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " 
                (estudiante_id, concepto_pago_id, periodo_academico_id, monto, 
                 fecha_emision, fecha_vencimiento, metodo_pago, numero_recibo, estado, registrado_por)
                VALUES 
                (:estudiante_id, :concepto_pago_id, :periodo_academico_id, :monto,
                 :fecha_emision, :fecha_vencimiento, :metodo_pago, :numero_recibo, :estado, :registrado_por)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':estudiante_id' => $data['estudiante_id'],
            ':concepto_pago_id' => $data['concepto_pago_id'],
            ':periodo_academico_id' => $data['periodo_academico_id'] ?? null,
            ':monto' => $data['monto'],
            ':fecha_emision' => $data['fecha_emision'],
            ':fecha_vencimiento' => $data['fecha_vencimiento'] ?? null,
            ':metodo_pago' => $data['metodo_pago'] ?? 'efectivo',
            ':numero_recibo' => $data['numero_recibo'] ?? null,
            ':estado' => $data['estado'] ?? 'pendiente',
            ':registrado_por' => $data['registrado_por'] ?? null
        ]);
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
            $params[":$key"] = $value;
        }
        $sql = "UPDATE " . $this->table . " SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $sql = "UPDATE " . $this->table . " SET estado = 'anulado' WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>