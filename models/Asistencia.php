<?php
// models/Asistencia.php

require_once __DIR__ . '/../config/Database.php';

class Asistencia {
    private $conn;
    private $table = 'asistencias';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT a.*, 
                       CONCAT(u.nombre, ' ', u.apellido_paterno) as estudiante,
                       g.codigo as grupo,
                       CONCAT(ur.nombre, ' ', ur.apellido_paterno) as registrado_por
                FROM " . $this->table . " a
                JOIN estudiantes e ON a.estudiante_id = e.id
                JOIN usuarios u ON e.usuario_id = u.id
                JOIN grupos g ON a.grupo_id = g.id
                LEFT JOIN usuarios ur ON a.registrado_por = ur.id
                ORDER BY a.fecha DESC, a.created_at DESC";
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
                (grupo_id, estudiante_id, fecha, estado, observaciones, registrado_por)
                VALUES (:grupo_id, :estudiante_id, :fecha, :estado, :observaciones, :registrado_por)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':grupo_id' => $data['grupo_id'],
            ':estudiante_id' => $data['estudiante_id'],
            ':fecha' => $data['fecha'],
            ':estado' => $data['estado'], // presente, ausente, etc.
            ':observaciones' => $data['observaciones'] ?? null,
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
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>