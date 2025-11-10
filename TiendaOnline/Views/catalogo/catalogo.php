<?php
// Asegúrate de iniciar la sesión al principio de tu archivo PHP
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- LÓGICA DE CONEXIÓN Y CARGA DE MODELOS (Adaptada de admin/productos.php) ---
// NOTA: **Ajustar rutas** si la ubicación de 'Config' o 'Models' cambia respecto 
// a dónde se ejecuta este archivo (normalmente, se asume que se llama desde el Front Controller en la raíz).
require_once 'Config/conexionDB.php';
require_once 'Models/ProductModel.php';
require_once 'Models/CategoriaModel.php'; 

// Inicializar la conexión y los modelos
$db = $conexion; 
$productModel = new ProductModel($db);
$categoriaModel = new CategoriaModel($db); 

// Cargar todos los productos y categorías
// Asumimos que ProductModel::getAll() realiza un JOIN y devuelve 'nombre_categoria'
$productos = $productModel->getAll(); 
$categorias = $categoriaModel->getAll(); // No se usa directamente para el display, pero se carga por consistencia.

if (!isset($productos) || !is_array($productos)) { $productos = []; }

// 1. Lógica para AGUPAR productos por categoría
$productosAgrupados = [];
foreach ($productos as $producto) {
    // Usamos el nombre de la categoría para agrupar. Asumimos que ProductModel::getAll()
    // ya realiza un JOIN y trae el campo 'nombre_categoria' o similar.
    $categoriaNombre = $producto['nombre_categoria'] ?? 'Sin Categoría Asignada';
    
    // Inicializamos el array para la categoría si aún no existe
    if (!isset($productosAgrupados[$categoriaNombre])) {
        $productosAgrupados[$categoriaNombre] = [];
    }
    
    // Agregamos el producto al grupo
    $productosAgrupados[$categoriaNombre][] = $producto;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Catálogo de Productos - Tienda Chispa</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/styles.css" />
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <div class="topbar text-center text-white py-1">
        <small>ENVÍO GRATIS EN PEDIDOS SELECCIONADOS</small>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold tracking-wide" href="index.php?page=home">
                <img src="Assets/img/chispa logo.jpeg" alt="Logo" style="height: 40px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">

                    <li class="nav-item"><a class="nav-link" href="index.php?page=home">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=categorias">Categorías</a></li>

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
                    // Mostrar carrito SOLO si el usuario NO está logueado O si el usuario logueado NO es admin.
                    if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin'): 
                    ?>
                    <li class="nav-item ms-lg-3 position-relative">
                        <a class="nav-link" href="index.php?page=carrito">
                            <i class="fas fa-shopping-cart"></i>
                            <span id="carrito-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                0
                            </span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item ms-lg-3">
                        <span class="nav-link text-light">
                            Bienvenido, <?php echo htmlspecialchars($_SESSION['user']['nombre'] . ' ' . $_SESSION['user']['apellidos']); ?>
                        </span>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm" href="logout.php">
                            Cerrar Sesión
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm" href="index.php?auth=login" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Iniciar Sesión
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <script>
        // Inicialización o actualización del contador de carrito (manteniendo la lógica original)
        let carritoCount = 0;
        document.addEventListener('DOMContentLoaded', () => {
             // Esto se actualizaría con AJAX o PHP al cargar el carrito en la sesión
            const countElement = document.getElementById('carrito-count');
            if (countElement) {
                countElement.textContent = carritoCount;
            }
        });
        
    </script>



    <section class="container my-5">
        <h2 class="fw-bold text-center mb-5 display-5 text-dark">Nuestros Productos</h2>

        <?php if (empty($productosAgrupados)): ?>
            <div class="alert alert-info text-center" role="alert">
                ¡Pronto tendremos más productos! Por el momento, el catálogo está vacío.
            </div>
        <?php else: ?>
            <?php foreach ($productosAgrupados as $categoriaNombre => $productosEnCategoria): ?>
                
                <div class="category-section mb-5 pb-4">
                    <h3 class="fw-bold mb-4 text-dark border-bottom pb-2">
                        <i class="fas fa-tags me-2 text-primary"></i> <?php echo htmlspecialchars($categoriaNombre); ?>
                    </h3>

                    <div class="row g-4 justify-content-start">
                        <?php foreach ($productosEnCategoria as $producto): ?>
                            
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                <div class="card product-card h-100 shadow-sm border-0 rounded-4 overflow-hidden hover-shadow">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title fw-bold text-dark"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                        <p class="card-text text-muted flex-grow-1 small">
                                            <?php echo htmlspecialchars(substr($producto['descripcion'] ?? 'Sin descripción.', 0, 80)) . (strlen($producto['descripcion'] ?? '') > 80 ? '...' : ''); ?>
                                        </p>
                                        <div class="mt-auto pt-2">
                                            
                                            <?php 
                                            // Suponemos que el campo es 'stock' o 'cantidad'
                                            $stock = $producto['stock'] ?? 0;
                                            $stockClass = $stock > 5 ? 'text-success' : ($stock > 0 ? 'text-warning' : 'text-danger');
                                            $stockText = $stock > 0 ? "Disponible: {$stock} unidades" : "Agotado";
                                            ?>
                                            <p class="card-text small fw-bold mb-1 <?= $stockClass ?>">
                                                <i class="fas fa-cubes me-1"></i> <?php echo $stockText; ?>
                                            </p>
                                            <p class="fs-4 fw-bolder text-danger mb-2">$<?php echo number_format($producto['precio'], 2); ?></p>
                                            
                                            <?php if ($stock > 0): ?>
                                                <a href="index.php?page=carrito&action=add&id=<?php echo $producto['id']; ?>" class="btn btn-dark w-100 rounded-pill btn-sm">
                                                    <i class="fas fa-cart-plus me-1"></i> Añadir al Carrito
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-secondary w-100 rounded-pill btn-sm" disabled>
                                                    <i class="fas fa-times me-1"></i> No Disponible
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php endif; ?>
    </section>

        <section class="cta-card">
        <div class="cta-content">
            <h2 class="cta-title">CATÁLOGO SMR</h2>
            <p class="cta-subtitle">
                Nuestro catálogo está diseñado con la mayor cantidad de información de productos, historias y fotografías ilustrativas que lo convierten en una gran referencia para todos aquellos que quieran equipar sus vehículos para la aventura.
            </p>
            <p class="cta-subtitle">
                Coloque sus detalles en el formulario que se presenta a continuación y recibirá una copia justo en su puerta. Igualmente, lo invitamos a visitar el catálogo en línea en este momento.
            </p>
            <a href="https://view.publitas.com/arb-4x4-accessories-1/arb-catalogo-internacional/page/2-3"
                class="cta-btn" target="_blank">
                Ver Catálogo
            </a>
        </div>
        <div class="cta-image">
            <img src="assets/img/catalogoarb.webp" alt="Catálogo de productos" />
        </div>
    </section>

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
                    <h5 class="modal-title">Iniciar Sesión</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>