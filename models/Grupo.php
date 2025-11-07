<?php
// models/Grupo.php

require_once __DIR__ . '/../config/Database.php';

class Grupo {
    private $conn;
    private $table = 'grupos';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT g.*, m.nombre as materia, 
                       CONCAT(u.nombre, ' ', u.apellido_paterno) as profesor,
                       pa.nombre as periodo
                FROM " . $this->table . " g
                JOIN materias m ON g.materia_id = m.id
                LEFT JOIN usuarios u ON g.profesor_id = u.id
                JOIN periodos_academicos pa ON g.periodo_academico_id = pa.id
                ORDER BY pa.nombre DESC, m.nombre";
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
                (codigo, materia_id, periodo_academico_id, profesor_id, cupo_maximo, aula, horario)
                VALUES (:codigo, :materia_id, :periodo_academico_id, :profesor_id, :cupo_maximo, :aula, :horario)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':codigo' => $data['codigo'],
            ':materia_id' => $data['materia_id'],
            ':periodo_academico_id' => $data['periodo_academico_id'],
            ':profesor_id' => $data['profesor_id'] ?? null,
            ':cupo_maximo' => $data['cupo_maximo'],
            ':aula' => $data['aula'] ?? null,
            ':horario' => $data['horario'] ?? null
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
        $sql = "UPDATE " . $this->table . " SET estado = 'cancelado' WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>