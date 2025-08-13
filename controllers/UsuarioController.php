<?php
header("Content-Type: application/json");
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../models/Usuario.php";
include_once __DIR__ . "/../helpers/AuthHelper.php";
include_once __DIR__ . "/../helpers/ResponseHelper.php"; // Helper para estandarizar respuestas

// Inicializar conexión y modelo
$database = new Database();
$db = $database->getConnection();
$usuario = new Usuario($db);
// Obtener el método de solicitud y los parámetros
$requestMethod = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$resource = isset($_GET['resource']) ? $_GET['resource'] : '';

switch ($requestMethod) {
    case 'GET':
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            ResponseHelper::sendResponse(false, "Token no proporcionado", null, "Unauthorized");
        }

        $token = str_replace('Bearer ', '', $headers['Authorization']);
        $authResult = AuthHelper::verifyToken($token);

        if (!$authResult['success']) {
            ResponseHelper::sendResponse(false, "Token inválido", null, $authResult['error']);
        }

        // Extraer datos del token
        $decodedToken = $authResult['data'];
        $userIdFromToken = $decodedToken->data->id_usuario;
        $userRole = $decodedToken->data->rol;

        if ($userRole === 'usuario') {
            // Los usuarios solo pueden acceder a sus propios datos
            if ($id > 0 && $id !== $userIdFromToken) {
                ResponseHelper::sendResponse(false, "Acceso denegado: no puedes acceder a los datos de otro usuario", null, "Forbidden");
            }
            $result = $usuario->getById($userIdFromToken);
            ResponseHelper::sendResponse(true, "Datos del usuario obtenidos correctamente", $result);
        } else {
            // Los administradores pueden acceder a cualquier usuario o a la lista completa
            if ($id > 0) {
                $result = $usuario->getById($id);
                ResponseHelper::sendResponse(true, "Datos del usuario obtenidos correctamente", $result);
            } else {
                $result = $usuario->getAll();
                ResponseHelper::sendResponse(true, "Lista de usuarios obtenida correctamente", $result);
            }
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));

        if ($resource === 'login') {
            // Llamar a la función de login en el modelo Usuario
            $result = $usuario->login($data);

            if (isset($result['success']) && $result['success']) {
                ResponseHelper::sendResponse(true, $result['message'], $result['data']);
            } else {
                ResponseHelper::sendResponse(false, $result['error'], null, "Unauthorized");
            }
        } else {
            // Validar los tipos de datos para crear un usuario
            $validationError = validateUserData($data);
            if ($validationError) {
                ResponseHelper::sendResponse(false, "Error de validación", null, $validationError);
            }

            if (!isset($data->nombre, $data->email, $data->password, $data->telefono)) {
                ResponseHelper::sendResponse(false, "Faltan campos requeridos", null, "Bad Request");
            }

            $result = $usuario->create($data);
            ResponseHelper::sendResponse(true, "Usuario creado exitosamente", $result);
        }
        break;

    case 'PUT':
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            ResponseHelper::sendResponse(false, "Token no proporcionado", null, "Unauthorized");
        }

        $token = str_replace('Bearer ', '', $headers['Authorization']);
        $authResult = AuthHelper::verifyToken($token);

        if (!$authResult['success']) {
            ResponseHelper::sendResponse(false, "Token inválido", null, $authResult['error']);
        }

        // Extraer datos del token
        $decodedToken = $authResult['data'];
        $userIdFromToken = $decodedToken->data->id_usuario;
        $userRole = $decodedToken->data->rol;

        $data = json_decode(file_get_contents("php://input"));

        // Validar los tipos de datos para actualizar un usuario
        $validationError = validateUserData($data);
        if ($validationError) {
            ResponseHelper::sendResponse(false, "Error de validación", null, $validationError);
        }

        if ($id > 0) {
            if ($userRole === 'usuario') {
                // Los usuarios solo pueden modificar sus propios datos
                if ($id !== $userIdFromToken) {
                    ResponseHelper::sendResponse(false, "Acceso denegado: no puedes modificar los datos de otro usuario", null, "Forbidden");
                }
            }

            // Los administradores pueden modificar cualquier usuario
            $result = $usuario->update($id, $data);
            ResponseHelper::sendResponse(true, "Usuario actualizado correctamente", $result);
        } else {
            ResponseHelper::sendResponse(false, "Falta el ID para actualizar", null, "Bad Request");
        }
        break;

    case 'DELETE':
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
        if ($decodedToken->data->rol !== 'administrador') {
            ResponseHelper::sendResponse(false, "Acceso denegado: solo los administradores pueden realizar esta acción", null, "Forbidden");
        }

        // Lógica del método DELETE (por ejemplo, eliminar un usuario)
        if ($id > 0) {
            $result = $usuario->delete($id);
            ResponseHelper::sendResponse(true, "Usuario eliminado correctamente", $result);
        } else {
            ResponseHelper::sendResponse(false, "Falta el ID para eliminar", null, "Bad Request");
        }
        break;

    default:
        ResponseHelper::sendResponse(false, "Método HTTP no permitido", null, "Method Not Allowed");
        break;
}

// Función para validar los tipos de datos
function validateUserData($data) {
    if (isset($data->nombre) && (!is_string($data->nombre) || strlen($data->nombre) > 255)) {
        return "El campo 'nombre' debe ser un texto (varchar) y no exceder 255 caracteres.";
    }
    if (isset($data->password) && (!is_string($data->password) || strlen($data->password) > 255)) {
        return "El campo 'password' debe ser un texto (varchar) y no exceder 255 caracteres.";
    }
    if (isset($data->email) && !filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
        return "El campo 'email' debe ser un correo electrónico válido.";
    }
    if (isset($data->telefono) && !is_numeric($data->telefono)) {
        return "El campo 'telefono' debe ser un número entero.";
    }
    return null; // Si todos los campos son válidos
}
?>