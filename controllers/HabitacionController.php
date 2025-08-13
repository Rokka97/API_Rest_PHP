<?php
header("Content-Type: application/json");
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../models/Habitacion.php";
include_once __DIR__ . "/../helpers/AuthHelper.php";
include_once __DIR__ . "/../helpers/ResponseHelper.php"; // Helper para estandarizar respuestas

// Inicializar conexión y modelo
$database = new Database();
$db = $database->getConnection();
$habitacion = new Habitacion($db);

// Obtener el método HTTP y parámetros de la solicitud
$requestMethod = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0; // ID de la habitación (si se proporciona)

switch ($requestMethod) {
    case 'GET':
        // Lógica para obtener habitaciones
        if ($id > 0) {
            // Obtener una habitación específica por ID
            $result = $habitacion->getById($id);
            if ($result) {
                ResponseHelper::sendResponse(true, "Habitación obtenida correctamente", $result);
            } else {
                ResponseHelper::sendResponse(false, "No se encontró la habitación con el ID proporcionado", null, "Not Found");
            }
        } else {
            // Obtener todas las habitaciones
            $result = $habitacion->getAll();
            ResponseHelper::sendResponse(true, "Lista de habitaciones obtenida correctamente", $result);
        }
        break;

    case 'POST':
    case 'PUT':
    case 'DELETE':
        // Verificar el token de autorización
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            ResponseHelper::sendResponse(false, "Token no proporcionado", null, "Unauthorized");
        }

        $token = str_replace('Bearer ', '', $headers['Authorization']);
        $authResult = AuthHelper::verifyToken($token);

        if (!$authResult['success']) {
            ResponseHelper::sendResponse(false, "Token inválido", null, $authResult['error']);
        }

        // Verificar el rol del usuario
        $decodedToken = $authResult['data'];
        $userRole = $decodedToken->data->rol;

        if ($userRole !== 'administrador') {
            ResponseHelper::sendResponse(false, "Acceso denegado: solo los administradores pueden realizar esta acción", null, "Forbidden");
        }

        // Lógica específica para cada método
        $data = json_decode(file_get_contents("php://input"));
        if ($requestMethod === 'POST') {
            // Crear una nueva habitación
            if (!isset($data->id_hotel, $data->tipo, $data->precio, $data->capacidad, $data->disponibilidad, $data->descripcion)) {
                ResponseHelper::sendResponse(false, "Faltan campos requeridos", null, "Bad Request");
            }
            $result = $habitacion->create($data);
            ResponseHelper::sendResponse(true, "Habitación creada exitosamente", $result);
        } elseif ($requestMethod === 'PUT') {
            // Actualizar una habitación existente
            if ($id > 0) {
                $result = $habitacion->update($id, $data);
                ResponseHelper::sendResponse(true, "Habitación actualizada correctamente", $result);
            } else {
                ResponseHelper::sendResponse(false, "Falta el ID para actualizar", null, "Bad Request");
            }
        } elseif ($requestMethod === 'DELETE') {
            // Eliminar una habitación existente
            if ($id > 0) {
                $result = $habitacion->delete($id);
                ResponseHelper::sendResponse(true, "Habitación eliminada correctamente", $result);
            } else {
                ResponseHelper::sendResponse(false, "Falta el ID para eliminar", null, "Bad Request");
            }
        }
        break;

    default:
        // Manejo de métodos HTTP no permitidos
        ResponseHelper::sendResponse(false, "Método HTTP no permitido", null, "Method Not Allowed");
        break;
}
?>