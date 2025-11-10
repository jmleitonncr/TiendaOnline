<?php
// views/layout/checkout.php (Corregido)

// Inclusión de la lógica base (copiada de carrito.php)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ✅ CORRECCIÓN DE RUTA (Ahora usa ../../../ para subir 3 niveles)
require_once __DIR__ . '/../../Config/conexionDB.php';
require_once __DIR__ . '/../../Models/ProductModel.php'; 
require_once __DIR__ . '../CartHelper.php'; 
// --------------------------------------------------------

// Inicializar la conexión y el modelo
$db = $conexion; 
// ... el resto del código ...
$productModel = new ProductModel($db);

// Inicializar el carrito
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// --------------------------------------------------------
// Lógica para Obtener Detalles y Calcular Totales
// --------------------------------------------------------
$productosEnCarrito = [];
$subtotalGeneral = 0;
$carritoItemCount = getCartItemCount(); // Usamos el helper para el contador de la NavBar

if (!empty($_SESSION['carrito'])) {
    $ids = array_keys($_SESSION['carrito']);
    $detallesProductos = $productModel->getProductsByIds($ids); 
    
    foreach ($detallesProductos as $producto) {
        $idProducto = $producto['id'];
        $cantidad = $_SESSION['carrito'][$idProducto]['cantidad'];
        $precioUnitario = $producto['precio'];
        $subtotalItem = $cantidad * $precioUnitario;
        $subtotalGeneral += $subtotalItem;
        
        $productosEnCarrito[$idProducto] = array_merge($producto, [
            'cantidad' => $cantidad,
            'subtotal' => $subtotalItem
        ]);
    }
}

$totalAPagar = $subtotalGeneral; // Aquí podrías añadir impuestos/envío si aplicara
$costoEnvio = 0; // Asumimos envío gratis por ahora

// Si el carrito está vacío, redirigir al carrito o al catálogo
if (empty($productosEnCarrito)) {
    // Si acceden directamente al checkout sin productos, los enviamos de vuelta
    header("Location: ../../index.php?page=carrito");
    exit;
}

// Lógica para el modal de login (copiada de home.php)
$showLoginModal = !empty($_SESSION['errors']) || (isset($_GET['auth']) && $_GET['auth'] === 'login');
unset($_SESSION['errors']);

// --------------------------------------------------------
// ⚠️ Nota: La URL de acción de este formulario será el controlador 
// que manejará la compra (Ej: OrderController.php)
// --------------------------------------------------------
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Finalizar Compra - Tienda Chispa</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        rel="stylesheet"
    />
    <link rel="stylesheet" href="../../../assets/css/styles.css" /> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .topbar { background-color: #0d6efd; }
        .navbar-brand img { transition: transform 0.3s ease; }
        .navbar-brand img:hover { transform: scale(1.05); }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <div class="topbar text-center text-white py-1">
        <small>ENVÍO GRATIS EN PEDIDOS SELECCIONADOS</small>
    </div>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold tracking-wide" href="../../index.php?page=home">
                <img src="../../Assets/img/chispa logo.jpeg" alt="Logo" style="height: 40px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="../../index.php?page=categorias">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="../../index.php?page=catalogo">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="../../index.php?page=contacto">Contacto</a></li>

                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['rol'] === 'admin'): ?>
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-screwdriver-wrench"></i> Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="adminDropdown">
                            <li><a class="dropdown-item" href="../../index.php?page=admin_productos">Gestionar Productos</a></li>
                            <li><a class="dropdown-item" href="../../index.php?page=admin_categorias">Gestionar Categorías</a></li>
                            <li><a class="dropdown-item" href="../../index.php?page=admin_usuarios">Gestionar Usuarios</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    
                    <?php 
                    if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin'): 
                    ?>
                    <li class="nav-item ms-lg-3 position-relative">
                      <a class="nav-link" href="../../index.php?page=carrito">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="carrito-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                          <?php echo getCartItemCount(); // Usa el helper global ?>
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
                        <a class="btn btn-outline-light btn-sm" href="../../logout.php">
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
        <h1 class="mb-5 fw-bold text-dark"><i class="fas fa-credit-card me-2 text-primary"></i> Finalizar Compra</h1>

        <div class="row g-5">
            <div class="col-md-7 col-lg-8">
                
                <h4 class="mb-3">Dirección de Envío</h4>
                <form action="../../checkout_handler.php" method="POST" class="needs-validation" novalidate>
                    
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_SESSION['user']['nombre'] ?? ''); ?>" required>
                            <div class="invalid-feedback">Se requiere un nombre válido.</div>
                        </div>

                        <div class="col-sm-6">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo htmlspecialchars($_SESSION['user']['apellido'] ?? ''); ?>" required>
                            <div class="invalid-feedback">Se requiere un apellido válido.</div>
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user']['email'] ?? ''); ?>" placeholder="you@example.com" required>
                            <div class="invalid-feedback">Ingresa una dirección de correo válida para recibir la confirmación.</div>
                        </div>

                        <div class="col-12">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Calle, número, colonia" required>
                            <div class="invalid-feedback">Ingresa tu dirección de envío.</div>
                        </div>

                        <div class="col-md-5">
                            <label for="pais" class="form-label">País</label>
                            <select class="form-select" id="pais" name="pais" required>
                                <option value="">Selecciona...</option>
                                <option value="CR">Costa Rica</option>
                                <option value="MX">México</option>
                                </select>
                            <div class="invalid-feedback">Por favor, selecciona un país válido.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="estado" class="form-label">Estado/Provincia</label>
                            <input type="text" class="form-control" id="estado" name="estado" required>
                            <div class="invalid-feedback">Se requiere el Estado o Provincia.</div>
                        </div>

                        <div class="col-md-3">
                            <label for="zip" class="form-label">Código Postal</label>
                            <input type="text" class="form-control" id="zip" name="zip" required>
                            <div class="invalid-feedback">Se requiere el Código Postal.</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h4 class="mb-3">Pago</h4>

                    <div class="my-3">
                        <div class="form-check">
                            <input id="credit" name="paymentMethod" type="radio" class="form-check-input" checked required>
                            <label class="form-check-label" for="credit">Tarjeta de Crédito</label>
                        </div>
                        <div class="form-check">
                            <input id="debit" name="paymentMethod" type="radio" class="form-check-input" required>
                            <label class="form-check-label" for="debit">Tarjeta de Débito</label>
                        </div>
                        <div class="form-check">
                            <input id="paypal" name="paymentMethod" type="radio" class="form-check-input" required>
                            <label class="form-check-label" for="paypal">PayPal</label>
                        </div>
                    </div>

                    <div class="row gy-3">
                        <div class="col-md-6">
                            <label for="cc-name" class="form-label">Nombre en la tarjeta</label>
                            <input type="text" class="form-control" id="cc-name" placeholder="" required>
                            <small class="text-muted">Nombre completo como aparece en la tarjeta</small>
                            <div class="invalid-feedback">El nombre en la tarjeta es obligatorio.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="cc-number" class="form-label">Número de tarjeta de crédito</label>
                            <input type="text" class="form-control" id="cc-number" placeholder="XXXX XXXX XXXX XXXX" required>
                            <div class="invalid-feedback">El número de tarjeta de crédito es obligatorio.</div>
                        </div>

                        <div class="col-md-3">
                            <label for="cc-expiration" class="form-label">Vencimiento</label>
                            <input type="text" class="form-control" id="cc-expiration" placeholder="MM/YY" required>
                            <div class="invalid-feedback">La fecha de vencimiento es obligatoria.</div>
                        </div>

                        <div class="col-md-3">
                            <label for="cc-cvv" class="form-label">CVV</label>
                            <input type="text" class="form-control" id="cc-cvv" placeholder="XXX" required>
                            <div class="invalid-feedback">El código de seguridad es obligatorio.</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <button class="w-100 btn btn-success btn-lg" type="submit">
                        <i class="fas fa-lock me-2"></i> Pagar $<?php echo number_format($totalAPagar, 2); ?>
                    </button>
                </form>
                </div>

            <div class="col-md-5 col-lg-4 order-md-last">
                <h4 class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-primary">Tu Carrito</span>
                    <span class="badge bg-primary rounded-pill"><?php echo count($productosEnCarrito); ?></span>
                </h4>
                <ul class="list-group mb-3 shadow-sm rounded-4">
                    <?php foreach ($productosEnCarrito as $item): ?>
                    <li class="list-group-item d-flex justify-content-between lh-sm">
                        <div>
                            <h6 class="my-0"><?php echo htmlspecialchars($item['nombre']); ?></h6>
                            <small class="text-muted">Cant: <?php echo $item['cantidad']; ?></small>
                        </div>
                        <span class="text-muted">$<?php echo number_format($item['subtotal'], 2); ?></span>
                    </li>
                    <?php endforeach; ?>
                    
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <div class="text-success">
                            <h6 class="my-0">Costo de Envío</h6>
                            <small>Envío Estándar</small>
                        </div>
                        <span class="text-success">+$<?php echo number_format($costoEnvio, 2); ?></span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between">
                        <span class="fw-bold">Total (USD)</span>
                        <strong class="text-danger fw-bolder">$<?php echo number_format($totalAPagar, 2); ?></strong>
                    </li>
                </ul>

                <div class="card p-2">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Código de Descuento">
                        <button type="submit" class="btn btn-outline-secondary">Canjear</button>
                    </div>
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
    
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-user-circle me-2"></i> Iniciar Sesión</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <form action="../../login_handler.php" method="post" class="needs-validation" novalidate>
                    <div class="modal-body p-4">
                        
                        <?php if (!empty($_SESSION['errors'])): ?>
                            <div class="alert alert-danger mb-4 rounded-3 shadow-sm" role="alert">
                                <ul class="mb-0 list-unstyled">
                                    <?php foreach ($_SESSION['errors'] as $error): ?>
                                        <li><i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="loginEmail" class="form-label fw-semibold">Email</label>
                            <input type="email" id="loginEmail" name="email" class="form-control form-control-lg" placeholder="tu@correo.com" required>
                            <div class="invalid-feedback">Ingresa un email válido.</div>
                        </div>

                        <div class="mb-3">
                            <label for="loginPassword" class="form-label fw-semibold">Contraseña</label>
                            <div class="input-group input-group-lg">
                                <input type="password" name="password" id="loginPassword" class="form-control" placeholder="••••••••" required minlength="4">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fa-regular fa-eye" id="toggleIcon"></i>
                                </button>
                                <div class="invalid-feedback">Ingresa tu contraseña.</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label small" for="remember">Recordarme</label>
                            </div>
                            <a href="#" class="small text-primary fw-semibold">¿Olvidaste tu contraseña?</a>
                        </div>

                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?? '' ?>">
                        <button type="submit" class="btn btn-dark btn-lg w-100 shadow-sm">Ingresar</button>
                        
                        <div class="text-center mt-3">
                            <p class="mb-0 small text-muted">¿No tienes una cuenta? <a href="/Views/registro.php" class="text-primary fw-semibold">Regístrate aquí</a></p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php if ($showLoginModal): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        });
    </script>
    <?php endif; ?>
    <script>
        // Script de validación de Bootstrap y otros scripts
        (function () {
          'use strict'
          var forms = document.querySelectorAll('.needs-validation')
          Array.prototype.slice.call(forms)
            .forEach(function (form) {
              form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                  event.preventDefault()
                  event.stopPropagation()
                }
                form.classList.add('was-validated')
              }, false)
            })
        })()
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleButton = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('loginPassword');
            const icon = document.getElementById('toggleIcon');
            
            if (toggleButton && passwordInput && icon) {
                toggleButton.addEventListener('click', function () {
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/app.js"></script> 
    </body>
</html>