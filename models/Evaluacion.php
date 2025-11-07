<?php
// models/Evaluacion.php

require_once __DIR__ . '/../config/Database.php';

class Evaluacion {
    private $conn;
    private $table = 'evaluaciones';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $sql = "SELECT e.*, 
                       m.nombre as materia,
                       g.codigo as grupo,
                       te.nombre as tipo_evaluacion
                FROM " . $this->table . " e
                JOIN grupos g ON e.grupo_id = g.id
                JOIN materias m ON g.materia_id = m.id
                JOIN tipos_evaluacion te ON e.tipo_evaluacion_id = te.id
                ORDER BY e.fecha DESC, e.hora_inicio";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " 
                (grupo_id, tipo_evaluacion_id, nombre, descripcion, fecha, hora_inicio, 
                 duracion_minutos, puntaje_maximo, porcentaje)
                VALUES 
                (:grupo_id, :tipo_evaluacion_id, :nombre, :descripcion, :fecha, :hora_inicio,
                 :duracion_minutos, :puntaje_maximo, :porcentaje)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':grupo_id' => $data['grupo_id'],
            ':tipo_evaluacion_id' => $data['tipo_evaluacion_id'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null,
            ':fecha' => $data['fecha'],
            ':hora_inicio' => $data['hora_inicio'] ?? null,
            ':duracion_minutos' => $data['duracion_minutos'] ?? null,
            ':puntaje_maximo' => $data['puntaje_maximo'],
            ':porcentaje' => $data['porcentaje']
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
        $sql = "UPDATE " . $this->table . " SET estado = 'cancelado' WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>