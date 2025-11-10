<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Iniciar sesión para que las vistas puedan usar $_SESSION
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

require_once __DIR__ . '/Views/layout/CartHelper.php';

// Cargar el controlador
require_once __DIR__ . '/Controllers/Pagecontroller.php';

// Instanciar el controlador
$controller = new PageController();

// Obtener el parámetro 'page' de la URL, o 'home' por defecto
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Llamar al método 'show' del controlador con el parámetro 'page'
$controller->show($page);

