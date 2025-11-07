<?php
// models/Inscripcion.php

require_once __DIR__ . '/../config/Database.php';

class Inscripcion {
    private $conn;
    private $table = 'inscripciones';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT i.*, 
                       CONCAT(u.nombre, ' ', u.apellido_paterno) as estudiante,
                       m.nombre as materia,
                       g.codigo as grupo_codigo
                FROM " . $this->table . " i
                JOIN estudiantes e ON i.estudiante_id = e.id
                JOIN usuarios u ON e.usuario_id = u.id
                JOIN grupos g ON i.grupo_id = g.id
                JOIN materias m ON g.materia_id = m.id
                ORDER BY i.fecha_inscripcion DESC";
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
                (estudiante_id, grupo_id, estado)
                VALUES (:estudiante_id, :grupo_id, :estado)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':estudiante_id' => $data['estudiante_id'],
            ':grupo_id' => $data['grupo_id'],
            ':estado' => $data['estado'] ?? 'inscrito'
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