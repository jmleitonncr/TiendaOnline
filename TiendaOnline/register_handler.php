<?php
session_start();
require_once __DIR__ . '/Controllers/UserController.php';

// Instanciar el controlador
$userController = new UserController();

// Llamar al método register
$userController->register();
?>