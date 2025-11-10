<?php
// views/layout/carrito.php - VERSIÓN SIMPLIFICADA

// 1. Configuración y Conexión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// ⚠️ Nota: Asegúrate que CartHelper.php ya no es necesario aquí si usas $carritoItemCount calculado abajo.
require_once __DIR__ . '/../../Config/conexionDB.php';
require_once __DIR__ . '/../../Models/ProductModel.php'; 

// Inicializar la conexión y el modelo
$db = $conexion; 
$productModel = new ProductModel($db);

// Inicializar el carrito en la sesión si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// --- LÓGICA DEL CONTROLADOR DEL CARRITO ---
$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;
$cantidad = $_POST['cantidad'] ?? 1;


// ==========================================================
// ✅ NUEVA LÓGICA: FINALIZAR COMPRA Y RESTAR STOCK
// ==========================================================
if ($action === 'finish' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Verificar que el carrito no esté vacío
    if (empty($_SESSION['carrito'])) {
        $_SESSION['mensaje'] = "⚠️ No puedes finalizar la compra con el carrito vacío.";
        header("Location: ../../index.php?page=carrito");
        exit;
    }
    
    $productosParaCompra = [];
    $ids = array_keys($_SESSION['carrito']);
    
    // 2. Obtener detalles de los productos para la doble verificación
    $detallesProductos = $productModel->getProductsByIds($ids); 
    foreach ($detallesProductos as $p) {
        $productosParaCompra[$p['id']] = $p;
    }
    
    $compraExitosa = true;
    $mensajeError = '';

    try {
        // 3. Verificar Stock antes de la transacción
        foreach ($_SESSION['carrito'] as $idItem => $item) {
            $cantidadDeseada = $item['cantidad'];
            
            if (!isset($productosParaCompra[$idItem]) || $cantidadDeseada > $productosParaCompra[$idItem]['stock']) {
                $compraExitosa = false;
                $mensajeError = "❌ Stock insuficiente para: " . htmlspecialchars($productosParaCompra[$idItem]['nombre'] ?? 'un producto');
                break; // Detener la verificación
            }
        }

        // 4. Si el stock es suficiente, proceder a la resta
        if ($compraExitosa) {
            foreach ($_SESSION['carrito'] as $idItem => $item) {
                $cantidad = $item['cantidad'];
                
                // Usamos el método transaccional para RESTAR el stock en la DB
                if (!$productModel->updateProductStock($idItem, $cantidad)) {
                    // Si falla el UPDATE (no por stock, sino por DB/código)
                    throw new Exception("Fallo la actualización de stock del producto ID: {$idItem}.");
                }
            }
        }

    } catch (Exception $e) {
        $compraExitosa = false;
        $mensajeError = $e->getMessage();
    }
    
    // 5. Redirección Final
if ($compraExitosa) {
    
    // ✅ PASO CRÍTICO: GUARDAR LOS DETALLES DE LA COMPRA EN SESIÓN PARA LA FACTURA
    $_SESSION['last_order'] = [
        'productos' => $productosEnCarrito, // Usamos la variable ya calculada en el carrito.php
        'subtotal'  => $subtotalGeneral,    // Usamos la variable ya calculada
        'fecha'     => date('Y-m-d H:i:s')
    ];
    
    // Vaciar el carrito DESPUÉS de guardar el resumen
    unset($_SESSION['carrito']);
    
    $_SESSION['mensaje_exito'] = "🎉 ¡Compra realizada con éxito! Se ha descontado el stock.";
    // Redirigir a una página simple de confirmación
    header("Location: ../../index.php?page=confirmacion");
    exit;
} else {
        // En caso de error, regresar al carrito con el mensaje de error
        $_SESSION['mensaje'] = $mensajeError;
        header("Location: ../../index.php?page=carrito");
        exit;
    }
}
// ==========================================================
// FIN DE LA NUEVA LÓGICA
// ==========================================================


if ($id) {
    $id = (int)$id;
    
    switch ($action) {
        case 'add':
            if (isset($_SESSION['carrito'][$id])) {
                $_SESSION['carrito'][$id]['cantidad']++;
            } else {
                $_SESSION['carrito'][$id] = ['id' => $id, 'cantidad' => 1];
            }
            header("Location: ../../index.php?page=carrito");
            exit;
            
        case 'update':
            $cantidad = (int)$cantidad;
            if ($cantidad > 0) {
                $_SESSION['carrito'][$id]['cantidad'] = $cantidad;
            } else {
                unset($_SESSION['carrito'][$id]);
            }
            header("Location: ../../index.php?page=carrito");
            exit;

        case 'remove':
            if (isset($_SESSION['carrito'][$id])) {
                unset($_SESSION['carrito'][$id]);
                $_SESSION['mensaje'] = '🗑️ Producto eliminado del carrito.';
            }
            header("Location: ../../index.php?page=carrito");
            exit;
    }
}

// 3. Obtener Detalles Completos de los Productos en el Carrito
$productosEnCarrito = [];
$subtotalGeneral = 0;
$carritoItemCount = 0; // También calculamos el contador aquí para la barra de navegación

if (!empty($_SESSION['carrito'])) {
    $ids = array_keys($_SESSION['carrito']);
    // Asumo que getProductsByIds() existe en tu ProductModel
    $detallesProductos = $productModel->getProductsByIds($ids); 
    
    foreach ($detallesProductos as $producto) {
        $idProducto = $producto['id'];
        $cantidad = $_SESSION['carrito'][$idProducto]['cantidad'];
        $precioUnitario = $producto['precio'];
        $subtotalItem = $cantidad * $precioUnitario;
        $subtotalGeneral += $subtotalItem;
        $carritoItemCount += $cantidad; // Suma para el contador de la NavBar
        
        $productosEnCarrito[$idProducto] = array_merge($producto, [
            'cantidad' => $cantidad,
            'subtotal' => $subtotalItem
        ]);
    }
}

// Recuperar mensaje flash de la sesión
$mensaje = '';
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}

// Lógica para el modal de login (copiada de home.php)
$showLoginModal = !empty($_SESSION['errors']) || (isset($_GET['auth']) && $_GET['auth'] === 'login');
unset($_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Carrito de Compras - Tienda Chispa</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        rel="stylesheet"
    />
    <link rel="stylesheet" href="../../assets/css/styles.css" /> 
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
        <h1 class="mb-5 fw-bold text-dark"><i class="fas fa-shopping-basket me-2 text-primary"></i> Tu Carrito de Compras</h1>

        <?php 
        // Mostrar mensaje flash (ej: producto eliminado o error de compra)
        if ($mensaje): 
            $alertClass = strpos($mensaje, '🗑️') !== false || strpos($mensaje, '❌') !== false ? 'alert-danger' : 'alert-success';
        ?>
            <div class="alert <?= $alertClass ?> alert-dismissible fade show" role="alert">
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($productosEnCarrito)): ?>
            <div class="alert alert-warning text-center p-5 rounded-4 shadow-sm" role="alert">
                <h4 class="alert-heading">¡Tu carrito está vacío!</h4>
                <p>Parece que aún no has agregado productos. ¡Explora nuestro <a href="../../index.php?page=catalogo" class="alert-link fw-bold">catálogo</a>!</p>
            </div>
        <?php else: ?>
        
            <div class="row">
                <div class="col-lg-8">
                    <div class="table-responsive rounded-3 shadow-sm">
                        <table class="table table-hover align-middle bg-white mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Producto</th>
                                    <th scope="col" class="text-center">Precio Unitario</th>
                                    <th scope="col" class="text-center">Cantidad</th>
                                    <th scope="col" class="text-end">Subtotal</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productosEnCarrito as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($item['nombre']); ?></h6>
                                                <small class="text-muted"><?php echo htmlspecialchars($item['nombre_categoria'] ?? 'Producto'); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">$<?php echo number_format($item['precio'], 2); ?></td>
                                    <td class="text-center">
                                        <form action="../../index.php?page=carrito&action=update&id=<?php echo $item['id']; ?>" method="POST" class="d-inline-flex">
                                            <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" min="1" max="99" class="form-control form-control-sm text-center" style="width: 70px;" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="text-end fw-bold">$<?php echo number_format($item['subtotal'], 2); ?></td>
                                    <td>
                                        <a href="../../index.php?page=carrito&action=remove&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4 d-flex justify-content-between">
                        <a href="../../index.php?page=catalogo" class="btn btn-outline-secondary rounded-pill">
                            <i class="fas fa-arrow-left me-1"></i> Seguir Comprando
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-header bg-dark text-white rounded-top-4">
                            <h5 class="mb-0">Resumen del Pedido</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>Subtotal:</span>
                                <span class="fw-bold">$<?php echo number_format($subtotalGeneral, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>Costo de Envío:</span>
                                <span class="fw-bold text-success">¡GRATIS!</span>
                            </div>
                            
                            <div class="d-flex justify-content-between py-3 mt-3 bg-light p-2 rounded-3">
                                <h5 class="mb-0">TOTAL:</h5>
                                <h5 class="mb-0 text-danger fw-bolder">$<?php echo number_format($subtotalGeneral, 2); ?></h5>
                            </div>
                            
                            <form action="../../index.php?page=carrito&action=finish" method="POST">
                                <button type="submit" class="btn btn-primary btn-lg w-100 mt-3 rounded-pill shadow-sm">
                                    <i class="fas fa-check-circle me-2"></i> Finalizar Compra y Pagar
                                </button>
                            </form>
                            </div>
                    </div>
                </div>
            </div>
            
        <?php endif; ?>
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
        // Script para mostrar/ocultar contraseña (copiado de home.php)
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