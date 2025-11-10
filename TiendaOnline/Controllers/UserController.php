<?php
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Config/conexionDB.php';

class UserController {
    private $userModel;

    public function __construct() {
        global $conexion;
        if (!$conexion) {
            die("Error: No se pudo establecer la conexión con la base de datos");
        }
        $this->userModel = new UserModel($conexion);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            error_log("Iniciando registro de usuario");
            
            $nombre = trim($_POST['nombre'] ?? '');
            $apellidos = trim($_POST['apellidos'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $rol = isset($_POST['rol']) && $_POST['rol'] === 'admin' ? 'admin' : 'user';
            $image = null; // Manejo de imágenes se puede implementar después
            
            error_log("Datos recibidos - Nombre: $nombre, Email: $email, Rol: $rol");

            // Validaciones
            $errors = [];
            if (empty($nombre)) $errors[] = "El nombre es requerido";
            if (empty($apellidos)) $errors[] = "Los apellidos son requeridos";
            if (empty($email)) $errors[] = "El email es requerido";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email inválido";
            if (empty($password)) $errors[] = "La contraseña es requerida";
            if (strlen($password) < 6) $errors[] = "La contraseña debe tener al menos 6 caracteres";

            // Verificar si el email ya existe
            if (empty($errors) && $this->userModel->emailExists($email)) {
                $errors[] = "Este email ya está registrado";
            }

            // Si no hay errores, crear el usuario
            if (empty($errors)) {
                error_log("Intentando crear usuario en la base de datos");
                if ($this->userModel->createUser($nombre, $apellidos, $email, $password, $rol, $image)) {
                    error_log("Usuario creado exitosamente");
                    // Establecer la sesión del usuario
                    $_SESSION['user'] = [
                        'nombre' => $nombre,
                        'apellidos' => $apellidos,
                        'email' => $email,
                        'rol' => $rol
                    ];
                    // Redirigir a la versión personalizada de la página principal
                    header('Location: /homelogin');
                    exit;
                } else {
                    error_log("Error al crear usuario en la base de datos");
                    $errors[] = "Error al crear el usuario";
                }
            }

            // Si hay errores, guardarlos en sesión para mostrarlos
            if (!empty($errors)) {
                session_start();
                $_SESSION['errors'] = $errors;
                $_SESSION['old_input'] = $_POST;
                header('Location: /registro.php');
                exit;
            }
        }
    }
}
?>