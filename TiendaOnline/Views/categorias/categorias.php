<?php
// 1. INICIO DE SESIÓN: Es crucial para acceder a $_SESSION['user']['rol']
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// -------------------------------------------------------------
// 🛠️ LÓGICA DE CONEXIÓN Y CARGA DE MODELOS (Adaptado de admin/categorias.php)
// -------------------------------------------------------------
// Se utiliza la misma ruta relativa del archivo de administración para cargar
// la conexión a la DB y el modelo.
require_once __DIR__ . '/../../Config/conexionDB.php'; 
require_once __DIR__ . '/../../Models/CategoriaModel.php'; 

// Inicializar la conexión y el modelo
$db = $conexion; 
$categoriaModel = new CategoriaModel($db);

// --- LÓGICA DE CARGA DE DATOS REALES ---
// Obtenemos los datos de la base de datos
$categorias_bd = $categoriaModel->getAll(); 

if (!isset($categorias_bd) || !is_array($categorias_bd)) { 
    $categorias_bd = []; 
}

// Formateamos los datos para la vista pública, asegurando que existen
// las claves 'descripcion', 'imagen' y 'url_vista' que la vista requiere.
$categorias = [];
foreach ($categorias_bd as $cat) {
    // Si la DB no devuelve 'descripcion' o 'imagen', se usan placeholders
    $categorias[] = [
        'id' => $cat['id'] ?? null,
        'nombre' => $cat['nombre'] ?? 'Categoría Desconocida',
        'descripcion' => $cat['descripcion'] ?? 'No hay descripción disponible para esta categoría. (Actualice su Model)',
        'imagen' => $cat['imagen'] ?? 'https://placehold.co/400x300/cccccc/333333?text=IMAGEN+NO+DISPONIBLE',
        'url_vista' => 'index.php?page=catalogo&categoria_id=' . htmlspecialchars($cat['id'] ?? '')
    ];
}
// Ahora $categorias contiene los datos reales de la base de datos con el formato que espera la vista.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tienda Chispa - Categorías</title>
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
<body class="bg-light">

    <div class="topbar text-center text-white py-1">
        <small>ENVÍO GRATIS EN PEDIDOS SELECCIONADOS</small>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold tracking-wide" href="index.php?controller=default&action=index">
                <img src="Assets/img/chispa logo.jpeg" alt="Logo" style="height: 40px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">

                    <li class="nav-item"><a class="nav-link" href="index.php?page=home">Inicio</a></li>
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
                        <a class="btn btn-outline-light btn-sm" href="../../logout.php">Cerrar Sesión</a>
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
        // Ejemplo de número de productos (reemplazar con base de datos más tarde)
        let carritoCount = 0;
        const carritoCountElement = document.getElementById('carrito-count');
        if (carritoCountElement) {
            carritoCountElement.textContent = carritoCount;
        }

        // Función para actualizar contador dinámicamente
        function actualizarCarrito(cantidad) {
            const carritoCountElement = document.getElementById('carrito-count');
            if (carritoCountElement) {
                carritoCountElement.textContent = cantidad;
            }
        }
    </script>
    <br>
    <br>
    <br>

    <section class="container my-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Explora Nuestras Categorías</h3>
            <p class="text-muted">Selección curada para entusiastas de las 4x4. ¡Encuentra lo que necesitas!</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php 
            // 3. Iteramos sobre el array de categorías (ahora cargado de la BD)
            if (!empty($categorias)): 
                foreach ($categorias as $categoria): 
            ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card product-card h-100 shadow-sm border-0 rounded-lg overflow-hidden">
                    <img src="<?php echo htmlspecialchars($categoria['imagen']); ?>" 
                        class="card-img-top object-fit-cover" 
                        alt="<?php echo htmlspecialchars($categoria['nombre']); ?>"
                        style="height: 200px;"
                    >
                    <div class="card-body d-flex flex-column">
                        <p class="card-text text-muted small flex-grow-1">
                            <?php echo htmlspecialchars($categoria['descripcion']); ?>
                        </p>
                        <a href="<?php echo htmlspecialchars($categoria['url_vista']); ?>" 
                            class="btn btn-dark w-100 mt-2 fw-semibold">
                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php 
                endforeach; 
            else:
            ?>
            <div class="col-12 text-center">
                <div class="alert alert-info" role="alert">
                    No se encontraron categorías.
                </div>
            </div>
            <?php endif; ?>
        </div>
        </section>

    <br>
    <br>
    <br>
    <section class="triple-panel">
        <div class="panel">
            <div class="panel-img-wrapper">
                <img src="assets/img/arb1.jpg" alt="Accesorios 4x4" class="panel-img">
                <div class="panel-overlay">
                    <h3 class="panel-title">Accesorios 4x4 </h3>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-img-wrapper">
                <img src="assets/img/arb2.jpg" alt="Suspensiones" class="panel-img">
                <div class="panel-overlay">
                    <h3 class="panel-title">Suspensiones</h3>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-img-wrapper">
                <img src="assets/img/arb3.jpg" alt="Iluminación" class="panel-img">
                <div class="panel-overlay">
                    <h3 class="panel-title">Iluminación</h3>
                </div>
            </div>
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

                <form action="index.php?controller=usuario&action=login" method="post" class="needs-validation" novalidate>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="tu@correo.com" required>
                            <div class="invalid-feedback">Ingresa un email válido.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <div class="input-group input-group-lg">
                                <input type="password" name="password" id="loginPassword" class="form-control" placeholder="••••••••" required minlength="4">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                <div class="invalid-feedback">Ingresa tu contraseña.</div>
                            </div>

                            <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger mt-2">
                                <?php
                                $map = [
                                    'campos'       => 'Completa email y contraseña.',
                                    'credenciales' => 'Credenciales inválidas.',
                                    'interno'      => 'Error interno. Intenta de nuevo.'
                                ];
                                $k = $_GET['error'];
                                echo $map[$k] ?? 'No se pudo iniciar sesión.';
                                ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Recordarme</label>
                            </div>
                            <a href="#" class="small text-muted">¿Olvidaste tu contraseña?</a>
                        </div>

                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?? '' ?>">
                        <button type="submit" class="btn btn-dark btn-lg w-100">Ingresar</button>

                        <div class="text-center mt-3">
                            <p class="mb-0">¿No tienes una cuenta? <a href="/Views/registro.php" class="text-primary">Regístrate aquí</a></p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>