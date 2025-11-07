<?php
// models/Estudiante.php

require_once __DIR__ . '/../config/Database.php';

class Estudiante {
    private $conn;
    private $table = 'estudiantes';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT e.*, u.nombre, u.apellido_paterno, u.email, c.nombre as carrera 
                FROM " . $this->table . " e
                JOIN usuarios u ON e.usuario_id = u.id
                LEFT JOIN carreras c ON e.carrera_id = c.id
                WHERE e.usuario_id IS NOT NULL
                ORDER BY u.apellido_paterno";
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
                (usuario_id, codigo_estudiante, carrera_id, nivel_actual, tipo_estudiante)
                VALUES (:usuario_id, :codigo_estudiante, :carrera_id, :nivel_actual, :tipo_estudiante)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':usuario_id' => $data['usuario_id'],
            ':codigo_estudiante' => $data['codigo_estudiante'],
            ':carrera_id' => $data['carrera_id'] ?? null,
            ':nivel_actual' => $data['nivel_actual'] ?? 1,
            ':tipo_estudiante' => $data['tipo_estudiante'] 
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
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id"; 
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>