<?php
// Configuración de conexión a la base de datos
$host = "localhost";        // Servidor (en local es localhost)
$port = "3306";           // Puerto de MySQL (3306 por defecto)
$usuario = "root";          // Usuario de MySQL (por defecto en XAMPP es root)
$password = "root";             // Contraseña (vacía por defecto)
$base_datos = "dirtflowx";  // Nombre de tu base de datos

try {
    // Crear conexión usando PDO (más seguro y moderno que mysqli)
    $conexion = new PDO("mysql:host=$host;port=$port;dbname=$base_datos;charset=utf8", $usuario, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conexión exitosa"; // (Puedes dejarlo comentado para pruebas)
} catch (PDOException $error) {
    die("❌ Error de conexión: " . $error->getMessage());
}
?>