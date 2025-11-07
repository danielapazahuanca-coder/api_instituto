<?php
// models/PeriodoAcademico.php

require_once __DIR__ . '/../config/Database.php';

class PeriodoAcademico {
    private $conn;
    private $table = 'periodos_academicos';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM " . $this->table . " ORDER BY anio DESC, tipo";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " 
                (nombre, anio, tipo, fecha_inicio, fecha_fin, fecha_inicio_inscripciones, fecha_fin_inscripciones)
                VALUES (:nombre, :anio, :tipo, :fecha_inicio, :fecha_fin, :fecha_inicio_inscripciones, :fecha_fin_inscripciones)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':nombre' => $data['nombre'],
            ':anio' => $data['anio'],
            ':tipo' => $data['tipo'], 
            ':fecha_inicio' => $data['fecha_inicio'],
            ':fecha_fin' => $data['fecha_fin'],
            ':fecha_inicio_inscripciones' => $data['fecha_inicio_inscripciones'] ?? null,
            ':fecha_fin_inscripciones' => $data['fecha_fin_inscripciones'] ?? null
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

    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function delete($id) {
        $sql = "UPDATE " . $this->table . " SET estado = 'finalizado' WHERE id = :id"; 
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>