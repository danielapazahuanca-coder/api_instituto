<?php
// models/Nota.php

require_once __DIR__ . '/../config/Database.php';

class Nota {
    private $conn;
    private $table = 'notas';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT n.*, 
                       CONCAT(u.nombre, ' ', u.apellido_paterno) as estudiante,
                       ev.nombre as evaluacion,
                       g.codigo as grupo
                FROM " . $this->table . " n
                JOIN estudiantes e ON n.estudiante_id = e.id
                JOIN usuarios u ON e.usuario_id = u.id
                JOIN evaluaciones ev ON n.evaluacion_id = ev.id
                JOIN grupos g ON ev.grupo_id = g.id
                ORDER BY n.fecha_registro DESC";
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
                (evaluacion_id, estudiante_id, puntaje, observaciones)
                VALUES (:evaluacion_id, :estudiante_id, :puntaje, :observaciones)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':evaluacion_id' => $data['evaluacion_id'],
            ':estudiante_id' => $data['estudiante_id'],
            ':puntaje' => $data['puntaje'] ?? null,
            ':observaciones' => $data['observaciones'] ?? null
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