<?php
header("Content-Type: application/json");
include_once __DIR__ . "/../config/database.php";
include_once __DIR__ . "/../models/login.php";
include_once __DIR__ . "/../helpers/AuthHelper.php";
include_once __DIR__ . "/../helpers/ResponseHelper.php"; // Helper para estandarizar respuestas

// Inicializar conexión y modelo
$database = new Database();
$db = $database->getConnection();
$login = new Login($db);
// Obtener el método de solicitud y los parámetros
$requestMethod = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$resource = isset($_GET['resource']) ? $_GET['resource'] : '';

switch ($requestMethod) {

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));

        // Llamar a la función de login en el modelo Usuario
        $result = $login->login($data);

        if (isset($result['success']) && $result['success']) {
            ResponseHelper::sendResponse(true, $result['message'], $result['data']);
        } else {
            ResponseHelper::sendResponse(false, $result['error'], null, "Unauthorized");
        }
         
        break;

    default:
        ResponseHelper::sendResponse(false, "Método HTTP no permitido", null, "Method Not Allowed");
        break;
}


?>
