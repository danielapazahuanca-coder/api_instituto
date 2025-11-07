<?php
// models/Profesor.php

require_once __DIR__ . '/../config/Database.php';

class Profesor {
    private $conn;
    private $table = 'profesores';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT p.*, u.nombre, u.apellido_paterno, u.email 
                FROM " . $this->table . " p
                JOIN usuarios u ON p.usuario_id = u.id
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
                (usuario_id, codigo_profesor, especialidad, grado_academico, experiencia_anios, tipo_contrato)
                VALUES (:usuario_id, :codigo_profesor, :especialidad, :grado_academico, :experiencia_anios, :tipo_contrato)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':usuario_id' => $data['usuario_id'],
            ':codigo_profesor' => $data['codigo_profesor'],
            ':especialidad' => $data['especialidad'] ?? null,
            ':grado_academico' => $data['grado_academico'] ?? null,
            ':experiencia_anios' => $data['experiencia_anios'] ?? null,
            ':tipo_contrato' => $data['tipo_contrato'] ?? 'hora_clase'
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