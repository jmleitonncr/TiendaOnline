<?php
session_start();
require_once __DIR__ . '/Models/UserModel.php';
require_once __DIR__ . '/Config/conexionDB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $userModel = new UserModel($conexion);
    $user = $userModel->validateUser($email, $password);
    
    if ($user) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'nombre' => $user['nombre'],
            'apellidos' => $user['apellidos'],
            'email' => $user['email'],
            'rol' => $user['rol']
        ];
        // Redirigir a la pantalla personalizada
        header('Location: /homelogin');
        exit;
    } else {
    $_SESSION['errors'] = ['Email o contraseña incorrectos']; // ¡Mismo nombre de variable!
    header('Location: index.php?page=home'); // Redirige al Front Controller (index.php) para cargar home.php
    exit;
}
}
?>