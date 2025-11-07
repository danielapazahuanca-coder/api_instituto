<?php
// controllers/AuthController.php

require_once 'models/Usuario.php';
require_once 'utils/Response.php';

class AuthController {
    private $usuario;

    public function __construct() {
        $this->usuario = new Usuario();
    }

    public function login() {
        $input = json_decode(file_get_contents("php://input"));

        if (!isset($input->email) || !isset($input->password)) {
            Response::error("Email and password are required", 400);
            return;
        }

        $user = $this->usuario->findByEmail($input->email);

        if ($user && password_verify($input->password, $user['password'])) {
            // Excluir la contraseña de la respuesta
            unset($user['password']);
            Response::success("Login successful", $user);
        } else {
            Response::error("Invalid credentials", 401);
        }
    }
}
?>