<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Página principal personalizada para usuario logueado
// Reutilizamos la vista principal (home) que ya muestra el nombre si hay sesión
require_once __DIR__ . '/layout/home.php';
?>