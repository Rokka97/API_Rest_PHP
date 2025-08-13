<?php
class Database {
    private $host = "localhost";          // Cambia esto si tu servidor de base de datos no es localhost
    private $db_name = "radareventosdb";  // Cambia esto al nombre de tu base de datos
    private $username = "root";           // Cambia esto al usuario de tu base de datos
    private $password = "";               // Cambia esto a la contraseña de tu base de datos
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo json_encode(["error" => "Error de conexion: " . $exception->getMessage()]);
        }
        return $this->conn;
    }
}
?>