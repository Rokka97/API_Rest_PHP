<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json");

// Incluir archivos necesarios
include_once __DIR__ . "/helpers/AuthHelper.php"; // Incluir AuthHelper
include_once __DIR__ . "/helpers/ResponseHelper.php"; // Incluir ResponseHelper
include_once __DIR__ . "/routes/api.php"; // Enrutar la solicitud

// manejo de preflight para CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("HTTP/1.1 200 OK");
    exit;
}

// Obtener la ruta y el recurso
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$resource = isset($_GET['resource']) ? $_GET['resource'] : '';


?>