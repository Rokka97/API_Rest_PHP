<?php
// Obtener ruta sin parámetros de consulta
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Enrutar según la URL
switch ($request) {
    case '/api/hoteles':
        include_once __DIR__ . '/../controllers/HotelController.php';
        break;
    case '/api/habitaciones':
        include_once __DIR__ . '/../controllers/HabitacionController.php';
        break;
    case '/api/usuarios':
        include_once __DIR__ . '/../controllers/UsuarioController.php';
        break;
    case '/api/login':
        include_once __DIR__ . '/../controllers/LoginController.php';
        break;
    default:
        header("HTTP/1.1 404 Not Found");
        echo json_encode(["error" => "Ruta no encontrada"]);
        break;
}
?>