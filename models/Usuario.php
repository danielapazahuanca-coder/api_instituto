<?php
// models/Usuario.php

require_once __DIR__ . '/../config/Database.php';

class Usuario {
    private $conn;
    private $table = 'usuarios';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

        public function getAll() {
            $sql = "SELECT 
                        u.id, 
                        u.rol_id,
                        r.nombre AS rol_nombre, 
                        u.nombre, 
                        u.apellido_paterno, 
                        u.apellido_materno, 
                        u.ci, 
                        u.email, 
                        u.telefono, 
                        u.estado, 
                        u.created_at 
                    FROM " . $this->table . " u
                    INNER JOIN roles r ON u.rol_id = r.id
                    WHERE u.estado != 'eliminado'
                    ORDER BY u.apellido_paterno, u.nombre";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        }

    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id AND estado != 'eliminado' LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($data) {
        // Hashear contraseña
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO " . $this->table . " 
                (rol_id, nombre, apellido_paterno, apellido_materno, ci, email, telefono, celular, 
                 direccion, fecha_nacimiento, genero, password, estado)
                VALUES 
                (:rol_id, :nombre, :apellido_paterno, :apellido_materno, :ci, :email, :telefono, :celular,
                 :direccion, :fecha_nacimiento, :genero, :password, :estado)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':rol_id' => $data['rol_id'],
            ':nombre' => $data['nombre'],
            ':apellido_paterno' => $data['apellido_paterno'],
            ':apellido_materno' => $data['apellido_materno'] ?? null,
            ':ci' => $data['ci'],
            ':email' => $data['email'],
            ':telefono' => $data['telefono'] ?? null,
            ':celular' => $data['celular'] ?? null,
            ':direccion' => $data['direccion'] ?? null,
            ':fecha_nacimiento' => $data['fecha_nacimiento'] ?? null,
            ':genero' => $data['genero'] ?? 'M',
            ':password' => $data['password'],
            ':estado' => $data['estado'] ?? 'activo'
        ]);
    }

    public function update($id, $data) {
        // Si se envía contraseña, hashearla
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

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

    public function findByEmail($email) {
        $sql = "SELECT id, rol_id, nombre, apellido_paterno, ci, email, password, estado 
                FROM " . $this->table . " WHERE email = :email AND estado = 'activo' LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>