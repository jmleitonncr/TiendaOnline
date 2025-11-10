<?php
require_once __DIR__ . '/Config/conexionDB.php';
require_once __DIR__ . '/Models/UserModel.php';

// Función para mostrar resultados
function printResult($message, $data) {
    echo "<strong>$message:</strong><br>";
    echo "<pre>";
    print_r($data);
    echo "</pre><hr>";
}

// 1. Verificar la conexión
if ($conexion) {
    echo "✅ Conexión a la base de datos OK<br><hr>";
} else {
    die("❌ Error: No hay conexión a la base de datos");
}

// 2. Mostrar todos los usuarios (sin passwords)
try {
    $stmt = $conexion->query("SELECT id, nombre, apellidos, email, rol FROM usuarios");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    printResult("Usuarios en la base de datos", $usuarios);
} catch (PDOException $e) {
    echo "Error al consultar usuarios: " . $e->getMessage();
}

// 3. Si se proporciona un email de prueba, verificar ese usuario específico
if (isset($_GET['test_email'])) {
    $email = $_GET['test_email'];
    try {
        $stmt = $conexion->prepare("SELECT id, nombre, apellidos, email, password FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $user['password'] = substr($user['password'], 0, 32) . '...'; // Solo mostrar parte del hash
            printResult("Datos del usuario de prueba", $user);
        } else {
            echo "❌ Usuario con email '$email' no encontrado<br>";
        }
    } catch (PDOException $e) {
        echo "Error al consultar usuario específico: " . $e->getMessage();
    }
}
?>