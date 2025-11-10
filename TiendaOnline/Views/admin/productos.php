<?php
// --- CONFIGURACIÓN DE SESIÓN Y DATOS ---
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$isAdmin = isset($_SESSION['user']) && $_SESSION['user']['rol'] === 'admin';

if (!$isAdmin) {
    // Definimos la ruta de redirección (puedes ajustarla)
    $loginUrl = '../../index.php?page=home&auth=login'; 
    
    // Opcional: Establecer un mensaje para el usuario
    if (!isset($_SESSION['user'])) {
        $_SESSION['mensaje'] = '🛑 Debes iniciar sesión para acceder al panel de administración.';
    } else {
        $_SESSION['mensaje'] = '⚠️ Tu cuenta no tiene permisos de administrador para esta sección.';
    }
    
    // Detener la ejecución y redirigir
    header("Location: " . $loginUrl);
    exit;
}
// -------------------------------------------------------------
// 🛠️ LÓGICA DE CONEXIÓN Y CARGA DE MODELOS (Rutas: ../../)
// -------------------------------------------------------------
require_once __DIR__ . '/../../Config/conexionDB.php';
require_once __DIR__ . '/../../Models/ProductModel.php';
require_once __DIR__ . '/../../Models/CategoriaModel.php'; 

// Inicializar la conexión y los modelos
// Asumo que $conexion viene de conexionDB.php
$db = $conexion; 
$productModel = new ProductModel($db);
$categoriaModel = new CategoriaModel($db); 

// --- LÓGICA DEL CONTROLADOR (Manejando CRUD) ---
$action = $_GET['action'] ?? null;
$isAdmin = isset($_SESSION['user']) && $_SESSION['user']['rol'] === 'admin';

// RUTA DE REDIRECCIÓN MÁS COMÚN (relativa al index.php en la raíz del proyecto)
$redirectUrl = '../../index.php?page=admin_productos'; 

if ($isAdmin && isset($productModel)) {
    
    // TEMPORAL: Usa esta línea para depuración de la recepción del POST/GET
    // if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['action'])) {
    //     die("CONTROLADOR RECIBIÓ EL POST/GET para acción: " . htmlspecialchars($action));
    // }
    
    switch ($action) {
        case 'crear':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $resultado = $productModel->create($_POST); 
                if ($resultado) { 
                    $_SESSION['mensaje'] = '✅ Producto **creado** exitosamente.'; 
                } else { 
                    $_SESSION['mensaje'] = '❌ ERROR: No se pudo crear el producto. Revise log.'; 
                }
                header("Location: " . $redirectUrl); 
                exit;
            }
            break;
        case 'editar':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $resultado = $productModel->update($_POST); 
                if ($resultado) { 
                    $_SESSION['mensaje'] = '✏️ Producto **actualizado** exitosamente.'; 
                } else { 
                    $_SESSION['mensaje'] = '⚠️ No se realizaron cambios o ERROR al actualizar.'; 
                }
                header("Location: " . $redirectUrl); 
                exit;
            }
            break;
        case 'eliminar':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $resultado = $productModel->delete((int)$id); 
                if ($resultado) { 
                    $_SESSION['mensaje'] = '🗑️ Producto **eliminado** exitosamente.'; 
                } else { 
                    $_SESSION['mensaje'] = '❌ ERROR: No se pudo eliminar el producto o el ID no existe.'; 
                }
                header("Location: " . $redirectUrl); 
                exit;
            }
            break;
    }
}

// Cargar datos después del procesamiento del controlador
$categorias = $categoriaModel->getAll();
$productos = $productModel->getAll(); 

if (!isset($productos) || !is_array($productos)) { $productos = []; }
if (!isset($categorias) || !is_array($categorias)) { $categorias = []; }

// Recuperar mensaje flash de la sesión
$mensaje = '';
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Productos - Tienda Chispa</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        rel="stylesheet"
    />
    <link rel="stylesheet" href="../../assets/css/styles.css" />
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

                    <?php if ($isAdmin): ?>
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

                    <?php if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin'): ?>
                    <li class="nav-item ms-lg-3 position-relative">
                        <a class="nav-link" href="../../index.php?page=carrito">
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
                        <a class="btn btn-outline-light btn-sm" href="../../logout.php">
                            Cerrar Sesión
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm" href="../../index.php?auth=login" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Iniciar Sesión
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="mb-4 text-dark"><?php echo $isAdmin ? 'Gestión de Productos (Admin)' : 'Catálogo de Productos'; ?></h1>
        
        <?php 
        // Mostrar mensaje flash
        if ($mensaje): 
            $alertClass = strpos($mensaje, 'ERROR') !== false || strpos($mensaje, '❌') !== false ? 'alert-danger' : 'alert-success';
        ?>
            <div class="alert <?= $alertClass ?> alert-dismissible fade show" role="alert">
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($isAdmin): ?>
        
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header bg-dark text-white rounded-top-3">
                    Crear Nuevo Producto
                </div>
                <div class="card-body">
                    <form action="../../index.php?page=admin_productos&action=crear" method="POST">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Precio</label>
                                <input type="number" name="precio" class="form-control rounded-pill" step="0.01" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Categoría</label>
                                <select name="categoria_id" class="form-select rounded-pill" required>
                                    <option value="">Seleccione Categoría</option>
                                    <?php 
                                    if (isset($categorias) && is_array($categorias)): 
                                        foreach ($categorias as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat['id']); ?>">
                                                <?php echo htmlspecialchars($cat['nombre']); ?>
                                            </option>
                                    <?php endforeach; endif; ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" class="form-control rounded-3" rows="3" required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-dark rounded-pill px-4 shadow-sm">Guardar Producto</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
        <?php endif; ?>

        <h2 class="mt-5 text-dark">Lista de Productos</h2>

        <div class="table-responsive shadow-lg rounded-3 overflow-hidden">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Categoría</th>
                        <?php if ($isAdmin): ?>
                        <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos) || !is_array($productos)): ?>
                        <tr><td colspan="<?= $isAdmin ? 5 : 4 ?>" class="text-center py-4 text-muted">No hay productos registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($producto['id']); ?></td>
                                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                                <td><?php echo htmlspecialchars($producto['nombre_categoria'] ?? $producto['categoria_id'] ?? 'Sin categoría'); ?></td>
                                
                                <?php if ($isAdmin): ?>
                                <td>
                                    <button class="btn btn-sm btn-warning me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#editModal-<?php echo $producto['id']; ?>">Editar</button>
                                    <button class="btn btn-sm btn-danger shadow-sm" onclick="confirmDelete(<?php echo $producto['id']; ?>)">Eliminar</button>
                                </td>
                                <?php endif; ?>
                            </tr>

                            <?php if ($isAdmin): ?>
                                <div class="modal fade" id="editModal-<?php echo $producto['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel-<?php echo $producto['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content rounded-4 shadow-lg">
                                            <div class="modal-header bg-warning text-dark">
                                                <h5 class="modal-title" id="editModalLabel-<?php echo $producto['id']; ?>">Editar Producto: <?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="../../index.php?page=admin_productos&action=editar" method="POST">
                                                <div class="modal-body row g-3">
                                                    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Nombre</label>
                                                        <input type="text" name="nombre" class="form-control rounded-pill" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Precio</label>
                                                        <input type="number" name="precio" class="form-control rounded-pill" step="0.01" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Categoría</label>
                                                        <select name="categoria_id" class="form-select rounded-pill" required>
                                                            <option value="">Seleccione Categoría</option>
                                                            <?php 
                                                            if (isset($categorias) && is_array($categorias)): 
                                                                foreach ($categorias as $cat): ?>
                                                                    <option value="<?php echo htmlspecialchars($cat['id']); ?>" 
                                                                        <?php echo (isset($producto['categoria_id']) && $producto['categoria_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                                                        <?php echo htmlspecialchars($cat['nombre']); ?>
                                                                    </option>
                                                            <?php endforeach; endif; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Descripción</label>
                                                        <textarea name="descripcion" class="form-control rounded-3" rows="3" required><?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cerrar</button>
                                                    <button type="submit" class="btn btn-warning rounded-pill">Guardar Cambios</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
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
    <script src="../../assets/js/app.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script>
        function confirmDelete(id) {
            if (confirm("¿Estás seguro de que quieres eliminar el producto ID " + id + "?")) {
                // Redirección al Front Controller para el procesamiento DELETE
                window.location.href = `../../index.php?page=admin_productos&action=eliminar&id=${id}`;
            }
        }
    </script>
</body>
</html>