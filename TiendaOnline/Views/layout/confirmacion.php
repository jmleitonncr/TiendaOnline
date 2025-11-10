<?php
// views/confirmacion.php
// Muestra el resultado de la compra (éxito o fallo) y limpia los mensajes de sesión.

if (session_status() == PHP_SESSION_NONE) { session_start(); }

// --- 1. INCLUSIONES (Ajusta las rutas si esta vista no está en la carpeta 'views') ---
// Asumo que esta vista está en /Views/confirmacion.php, por lo que las rutas suben un nivel.
require_once __DIR__ . '../../../config/conexionDB.php';
require_once __DIR__ . '../../../Models/ProductModel.php'; 
// Si usas un CartHelper para el contador en la NavBar, inclúyelo aquí también:
// require_once __DIR__ . '/layout/CartHelper.php'; 

// Inicializar la conexión y el modelo para posible uso (aunque no se use directamente aquí, mantiene el entorno)
$db = $conexion; 
$productModel = new ProductModel($db);

// --- 2. GESTIÓN DE MENSAJES FLASH ---
$mensaje_exito = $_SESSION['mensaje_exito'] ?? '';
$mensaje_error = $_SESSION['mensaje'] ?? '';

// Limpiar los mensajes después de mostrarlos
unset($_SESSION['mensaje_exito']);
unset($_SESSION['mensaje']);

// --- 3. Obtener el contador de carrito (si lo usas en la NavBar) ---
$carritoItemCount = array_sum(array_column($_SESSION['carrito'] ?? [], 'cantidad'));

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Confirmación de Compra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/styles.css" /> 
    <style> .topbar { background-color: #0d6efd; } </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <div class="topbar text-center text-white py-1"><small>ENVÍO GRATIS EN PEDIDOS SELECCIONADOS</small></div>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold tracking-wide" href="index.php?page=home">
                <img src="../Assets/img/chispa logo.jpeg" alt="Logo" style="height: 40px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">

                    <li class="nav-item"><a class="nav-link" href="index.php?page=categorias">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=catalogo">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=contacto">Contacto</a></li>

                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['rol'] === 'admin'): ?>
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-screwdriver-wrench"></i> Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="adminDropdown">
                            <li><a class="dropdown-item" href="index.php?page=admin_productos">Gestionar Productos</a></li>
                            <li><a class="dropdown-item" href="index.php?page=admin_categorias">Gestionar Categorías</a></li>
                            <li><a class="dropdown-item" href="index.php?page=admin_usuarios">Gestionar Usuarios</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    
                    <?php 
                    if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin'): 
                    ?>
                    <li class="nav-item ms-lg-3 position-relative">
                      <a class="nav-link" href="index.php?page=carrito">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="carrito-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                          <?php echo $carritoItemCount; ?>
                        </span>
                      </a>
                    </li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item ms-lg-3">
                        <span class="nav-link text-light">
                            Hola, <?php echo htmlspecialchars($_SESSION['user']['nombre']); ?>
                        </span>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm" href="../logout.php">
                            Cerrar Sesión
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Iniciar Sesión
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card p-5 text-center shadow-lg border-0 rounded-4">
                    
                    <?php if ($mensaje_exito): ?>
                        <i class="fas fa-check-circle text-success mb-4" style="font-size: 4rem;"></i>
                        <h2 class="card-title fw-bold text-success mb-3"><?php echo htmlspecialchars($mensaje_exito); ?></h2>
                        <p class="card-text lead">¡El proceso ha sido completado!</p>
                        <hr>
                        <a href="index.php?page=catalogo" class="btn btn-primary mt-3 w-50 mx-auto rounded-pill">Volver al Catálogo</a>
                    
                    <?php elseif ($mensaje_error): ?>
                        <i class="fas fa-exclamation-triangle text-danger mb-4" style="font-size: 4rem;"></i>
                        <h2 class="card-title fw-bold text-danger mb-3">Error en la Compra</h2>
                        <p class="card-text lead"><?php echo htmlspecialchars($mensaje_error); ?></p>
                        <hr>
                        <p class="card-text">Tu carrito de compras no fue vaciado. Intenta de nuevo o ajusta las cantidades.</p>
                        <a href="index.php?page=carrito" class="btn btn-warning mt-3 w-50 mx-auto rounded-pill">Volver al Carrito</a>
                    
                    <?php else: ?>
                        <h2 class="card-title fw-bold mb-3">Página de Confirmación</h2>
                        <p class="card-text lead">No hay información de compra reciente. Si acabas de comprar, es posible que el mensaje haya expirado.</p>
                        <a href="index.php?page=home" class="btn btn-secondary mt-3 w-50 mx-auto rounded-pill">Ir a Inicio</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer mt-auto py-4 bg-dark text-light">
        <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="mb-3 mb-md-0">
                <span class="fw-semibold">© Copyright MSR 2025 Privacidad y Legal Informar de un error</span> — &copy; <?= date('Y') ?>. Todos los derechos reservados.
            </div>
            <div class="socials mb-3 mb-md-0">
                <a class="social-link" href="https://www.facebook.com/share/17S142CBee/?mibextid=wwXIfr" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a class="social-link" href="https://www.instagram.com/marcosanchez6799?igsh=MTZlMGI1OGJrZHo3YQ==" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a class="social-link" href="https://youtu.be/0bebwbbe0EI?si=Oi-o1arTzad53QVX" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
            <div class="location text-center text-md-right">
                <p class="mb-0">
                    <i class="fas fa-map-marker-alt"></i>
                    <a href="https://maps.apple/p/X-J0EFTmyQQro.z" target="_blank" class="text-light">ubicacion de nuestro taller</a>
                </p>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/app.js"></script> 
</body>
</html>