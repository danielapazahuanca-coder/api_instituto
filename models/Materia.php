<?php
// models/Materia.php

require_once __DIR__ . '/../config/Database.php';

class Materia {
    private $conn;
    private $table = 'materias';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM " . $this->table . " WHERE estado = 'activo' ORDER BY nombre";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id AND estado = 'activo' LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " 
                (codigo, nombre, descripcion, creditos, horas_teoricas, horas_practicas, tipo)
                VALUES (:codigo, :nombre, :descripcion, :creditos, :horas_teoricas, :horas_practicas, :tipo)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':codigo' => $data['codigo'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null,
            ':creditos' => $data['creditos'],
            ':horas_teoricas' => $data['horas_teoricas'] ?? 0,
            ':horas_practicas' => $data['horas_practicas'] ?? 0,
            ':tipo' => $data['tipo'] ?? 'obligatoria'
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
        $sql = "UPDATE " . $this->table . " SET estado = 'inactivo' WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>