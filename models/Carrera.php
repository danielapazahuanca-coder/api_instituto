<?php
// models/Carrera.php

require_once __DIR__ . '/../config/Database.php';// Vamos a refactorizar la conexión

class Carrera {
    private $conn;
    private $table = 'carreras';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener todas las carreras
    public function getAll($activo = true) {
        $sql = "SELECT id, codigo, nombre,modalidad_id, duracion_semestres, creditos_totales, estado, created_at 
                FROM " . $this->table;
        if ($activo) {
            $sql .= " WHERE estado = 'activo'";
        }
        $sql .= " ORDER BY nombre";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Obtener una carrera por ID
    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Crear carrera
    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " 
                (modalidad_id, codigo, nombre, descripcion, duracion_semestres, creditos_totales, 
                 requisitos, perfil_egreso, campo_laboral, costo_inscripcion, costo_mensual, estado)
                VALUES 
                (:modalidad_id, :codigo, :nombre, :descripcion, :duracion_semestres, :creditos_totales,
                 :requisitos, :perfil_egreso, :campo_laboral, :costo_inscripcion, :costo_mensual, :estado)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':modalidad_id' => $data['modalidad_id'],
            ':codigo' => $data['codigo'],
            ':nombre' => $data['nombre'],
            ':descripcion' => $data['descripcion'] ?? null,
            ':duracion_semestres' => $data['duracion_semestres'],
            ':creditos_totales' => $data['creditos_totales'] ?? null,
            ':requisitos' => $data['requisitos'] ?? null,
            ':perfil_egreso' => $data['perfil_egreso'] ?? null,
            ':campo_laboral' => $data['campo_laboral'] ?? null,
            ':costo_inscripcion' => $data['costo_inscripcion'] ?? null,
            ':costo_mensual' => $data['costo_mensual'] ?? null,
            ':estado' => $data['estado'] ?? 'activo'
        ]);
    }

    // Actualizar carrera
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

    // Eliminar lógico (cambiar estado a 'inactivo')
    public function delete($id) {
        $sql = "UPDATE " . $this->table . " SET estado = 'inactivo' WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>