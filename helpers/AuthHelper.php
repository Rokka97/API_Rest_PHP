<?php

require_once __DIR__ . '/../vendor/autoload.php';
use Firebase\JWT\JWT;

class AuthHelper {
    private static $key = "claveSegura"; // Cambia esto por una clave segura

    public static function generateToken($userId, $userRole, $userName) {
        $payload = [
            "iss" => "http://localhost/api", // Emisor
            "aud" => "http://localhost/api", // Audiencia
            "iat" => time(),             // Fecha de emisión
            "exp" => time() + 3600,      // Expiración (1 hora)
            "data" => [
                "data" => [
                "id_usuario" => $userId,
                "rol" => $userRole, // 'administrador', 'realizador', 'asistente'
                "nombre" => $userName
                ]
            ]
        ];

        return JWT::encode($payload, self::$key, 'HS256');
    }

    public static function verifyToken($token) {
        try {
            $decoded = JWT::decode($token, new Firebase\JWT\Key(self::$key, 'HS256'));
            return ["success" => true, "data" => $decoded];
        } catch (Exception $e) {
            return ["success" => false, "error" => "Token inválido: " . $e->getMessage()];
        }
    }
}
?>