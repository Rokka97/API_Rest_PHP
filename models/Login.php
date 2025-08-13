<?php
require_once __DIR__ . '/../config/database.php';

class Login {
    private $db;    
    private $conn;
    private $table = "usuarios";

    public function __construct($conexion) {
        $this->db = $conexion;
    }

       // Función para manejar el login (POST LOGIN)
    public function login($data) {
        try {
            if (!isset($data->email, $data->password)) {
                return [ "error" => "Faltan campos requeridos para login"];
            }

            $query = "SELECT id, nombre, email, password, rol FROM " . $this->table . " WHERE email = :email";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $data->email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($data->password, $user['password'])) {
                $userId = $user['id'];
                $rol = $user['rol'];
                $nombre = $user['nombre'];
                $token = AuthHelper::generateToken($userId, $rol, $nombre); // Generar token JWT
                return [
                    "success" => true,
                    "message" => "Login exitoso",
                    "data" => [
                        "token" => $token,
                        "usuario" => [
                            "id" => $userId,
                            "nombre" => $nombre,
                            "rol" => $rol,
                            "email" => $user['email']
                        ]
                    ]
                ];
            } else {
                return [ "error" => "Credenciales inválidas"];
            }
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage()];
        }
    }

}
