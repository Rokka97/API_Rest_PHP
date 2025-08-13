<?php
class Habitacion {
    private $conn;
    private $table = "habitaciones";

    // Propiedades de las habitaciones
    public $id_habitacion;
    public $id_hotel;
    public $tipo;
    public $precio;
    public $capacidad;
    public $disponibilidad;
    public $descripcion;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todos las Habitaciones (GET)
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

    // Obtener una habitacion por ID (GET con id)
    public function getById($id_habitacion) {
        try {
            if (!is_numeric($id_habitacion) || $id_habitacion <= 0) {
                return [ "error" => "ID inválido", "id" => $id_habitacion];
            }

            $query = "SELECT * FROM " . $this->table . " WHERE id_habitacion = :id";
            $stmt  = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id_habitacion, PDO::PARAM_INT);
            $stmt->execute();

            // Usar fetchAll para garantizar que el resultado sea un array
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($result) {
                return $result; // Retornar el array completo
            }
            return []; // Retornar un array vacío si no se encuentra la habitación
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage(), "id" => $id_habitacion];
        }
    }

    // Crear nueva Habitacion (POST)
    public function create($data) {
        try {
            $query = "INSERT INTO " . $this->table . " 
                (id_hotel, tipo, precio, capacidad, disponibilidad, descripcion) 
                VALUES (:id_hotel, :tipo, :precio, :capacidad, :disponibilidad, :descripcion)";
            $stmt = $this->conn->prepare($query);

            // Validar y asignar valores
            if (!isset($data->id_hotel, $data->tipo, $data->precio, $data->capacidad, $data->disponibilidad, $data->descripcion)) {
                return [ "error" => "Faltan campos requeridos", "data" => $data];
            }

            $stmt->bindParam(':id_hotel', $data->id_hotel, PDO::PARAM_INT);
            $stmt->bindParam(':tipo', $data->tipo);
            $stmt->bindParam(':precio', $data->precio, PDO::PARAM_STR);
            $stmt->bindParam(':capacidad', $data->capacidad, PDO::PARAM_INT);
            $stmt->bindParam(':disponibilidad', $data->disponibilidad, PDO::PARAM_BOOL);
            $stmt->bindParam(':descripcion', $data->descripcion);
            
            // Ejecutar la consulta
            if ($stmt->execute()) {
                return [ "id" => $this->conn->lastInsertId()];
            }
            return [ "error" => "No se pudo crear la Habitacion"];
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage(), "data" => $data];
        }
    }

    // Actualizar una habitacion existente (PUT)
    public function update($id_habitacion, $data) {
        try {
            // Validar el ID de la habitación
            if (!is_numeric($id_habitacion) || $id_habitacion <= 0) {
                return [ "error" => "ID inválido", "id" => $id_habitacion];
            }

            // Validar que todos los campos necesarios estén presentes
            if (!isset($data->id_hotel, $data->tipo, $data->precio, $data->capacidad, $data->disponibilidad, $data->descripcion)) {
                return [ "error" => "Faltan campos requeridos para actualizar la habitación", "data" => $data];
            }

            // Consulta SQL fija para actualizar la habitación
            $query = "UPDATE " . $this->table . " 
                      SET id_hotel = :id_hotel, 
                          tipo = :tipo, 
                          precio = :precio, 
                          capacidad = :capacidad, 
                          disponibilidad = :disponibilidad, 
                          descripcion = :descripcion 
                      WHERE id_habitacion = :id_habitacion";

            $stmt = $this->conn->prepare($query);

            // Vincular los parámetros
            $stmt->bindParam(':id_hotel', $data->id_hotel, PDO::PARAM_INT);
            $stmt->bindParam(':tipo', $data->tipo, PDO::PARAM_STR);
            $stmt->bindParam(':precio', $data->precio, PDO::PARAM_STR);
            $stmt->bindParam(':capacidad', $data->capacidad, PDO::PARAM_INT);
            $stmt->bindParam(':disponibilidad', $data->disponibilidad, PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $data->descripcion, PDO::PARAM_STR);
            $stmt->bindParam(':id_habitacion', $id_habitacion, PDO::PARAM_INT);

            // Ejecutar la consulta
            if ($stmt->execute()) {
                return [ "id" => $id_habitacion, "message" => "Habitación actualizada correctamente"];
            }
            return [ "error" => "Error al actualizar la habitación", "id" => $id_habitacion];
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage(), "id" => $id_habitacion];
        }
    }

    // Eliminar habitacion  (DELETE)
    public function delete($id_habitacion) {
        try {
            if (!is_numeric($id_habitacion) || $id_habitacion <= 0) {
                return [ "error" => "ID inválido", "id" => $id_habitacion];
            }

            $query = "DELETE FROM " . $this->table . " WHERE id_habitacion = :id";
            $stmt  = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id_habitacion, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return ["id" => $id_habitacion];
            } else {
                return [ "error" => "No se encontró habitacion con el ID proporcionado", "id" => $id_habitacion];
            }
        } catch (PDOException $e) {
            return [ "error" => "Error en la base de datos: " . $e->getMessage(), "id" => $id_habitacion];
        }
    }
}
?>