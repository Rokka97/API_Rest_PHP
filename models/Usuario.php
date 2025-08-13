<?php
class Usuario {
    private $conn;
    private $table = "usuarios";

    // Propiedades de los usuarios
    public $id_usuario;
    public $nombre;
    public $contraseña;
    public $email;
    public $telefono;
    public $fecha_registro;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todos los Usuarios (GET)
    public function getAll() {
        try {
            $query = "SELECT * FROM " . $this->table;
            $stmt  = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage()];
        }
    }

    // Obtener un Usuario por ID (GET con id)
    public function getById($id_usuario) {
        try {
            if (!is_numeric($id_usuario) || $id_usuario <= 0) {
                return [ "error" => "ID inválido", "id" => $id_usuario];
            }

            $query = "SELECT * FROM " . $this->table . " WHERE id_usuario = :id LIMIT 1";
            $stmt  = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($result) {
                return $result;
            }
            return [ "error" => "No se encontró el Usuario con el ID proporcionado", "id_proporcionado" => $id_usuario];
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage(), "id_proporcionado" => $id_usuario];
        }
    }

    // Crear un nuevo Usuario (POST)
    public function create($data) {
        try {
            $query = "INSERT INTO " . $this->table . " 
                (nombre, password, email, telefono) 
                VALUES (:nombre, :password, :email, :telefono)";
            $stmt = $this->conn->prepare($query);

            // Validar y asignar valores
            if (!isset($data->nombre, $data->password, $data->email, $data->telefono)) {
                return [ "error" => "Faltan campos requeridos", "data" => $data];
            }

            $stmt->bindParam(':nombre', $data->nombre);
            $stmt->bindParam(':password', $data->password);
            $stmt->bindParam(':email', $data->email);
            $stmt->bindParam(':telefono', $data->telefono);
            // Ejecutar la consulta
            if ($stmt->execute()) {
                return [ "message" => "Usuario creado exitosamente", "id" => $this->conn->lastInsertId()];
            }
            return [ "error" => "No se pudo crear el Usuario"];
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage(), "data" => $data];
        }
    }
     // Función para manejar el login (POST LOGIN)
    public function login($data) {
        try {
            if (!isset($data->email, $data->password)) {
                return [ "error" => "Faltan campos requeridos para login"];
            }

            $query = "SELECT id_usuario, rol FROM " . $this->table . " WHERE email = :email AND password = :password";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $data->email);
            $stmt->bindParam(':password', $data->password);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $userId = $user['id_usuario'];
                $rol = isset($user['rol']) ? $user['rol'] : 'usuario';
                $token = AuthHelper::generateToken($userId, $rol); // Generar token JWT
                return [ "success" => true, "message" => "Login exitoso", "data" => ["token" => $token]];
            } else {
                return [ "error" => "Credenciales inválidas"];
            }
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage()];
        }
    }

    // Actualizar un Usuario existente (PUT)
    public function update($id_usuario, $data) {
        try {
            // Validar el ID del usuario
            if (!is_numeric($id_usuario) || $id_usuario <= 0) {
                return [ "error" => "ID inválido", "id" => $id_usuario];
            }

            // Validar que todos los campos necesarios estén presentes
            if (!isset($data->nombre, $data->password, $data->email, $data->telefono, $data->fecha_registro, $data->rol)) {
                return [ "error" => "Faltan campos requeridos para actualizar el usuario", "data" => $data];
            }

            // Consulta SQL fija para actualizar el usuario
            $query = "UPDATE " . $this->table . " 
                      SET nombre = :nombre, 
                          password = :password, 
                          email = :email, 
                          telefono = :telefono, 
                          fecha_registro = :fecha_registro, 
                          rol = :rol 
                      WHERE id_usuario = :id_usuario";

            $stmt = $this->conn->prepare($query);

            // Vincular los parámetros
            $stmt->bindParam(':nombre', $data->nombre, PDO::PARAM_STR);
            $stmt->bindParam(':password', $data->password, PDO::PARAM_STR);
            $stmt->bindParam(':email', $data->email, PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $data->telefono, PDO::PARAM_STR);
            $stmt->bindParam(':fecha_registro', $data->fecha_registro, PDO::PARAM_STR);
            $stmt->bindParam(':rol', $data->rol, PDO::PARAM_STR);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);

            // Ejecutar la consulta
            if ($stmt->execute()) {
                return [ "id" => $id_usuario, "message" => "Usuario actualizado correctamente"];
            }
            return [ "error" => "Error al actualizar el usuario", "id" => $id_usuario];
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage(), "id" => $id_usuario];
        }
    }

    // Eliminar un usuario  (DELETE)
    public function delete($id_usuario) {
        try {
            if (!is_numeric($id_usuario) || $id_usuario <= 0) {
                return [ "error" => "ID inválido", "id" => $id_usuario];
            }

            $query = "DELETE FROM " . $this->table . " WHERE id_usuario = :id";
            $stmt  = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return [ "id" => $id_usuario];
            } else {
                return [ "error" => "No se encontró un usuario con el ID proporcionado", "id" => $id_usuario];
            }
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage(), "id" => $id_usuario];
        }
    }

   
}
?>