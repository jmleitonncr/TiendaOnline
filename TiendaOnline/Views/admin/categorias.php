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
require_once __DIR__ . '/../../Models/CategoriaModel.php'; 

// Inicializar la conexión y el modelo
$db = $conexion; 
$categoriaModel = new CategoriaModel($db);

// --- LÓGICA DEL CONTROLADOR (Manejando CRUD) ---
$action = $_GET['action'] ?? null;
$isAdmin = isset($_SESSION['user']) && $_SESSION['user']['rol'] === 'admin';

// RUTA DE REDIRECCIÓN CORREGIDA
$redirectUrl = '../../index.php?page=admin_categorias'; 

if ($isAdmin && isset($categoriaModel)) {
    
    switch ($action) {
        case 'crear':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $resultado = $categoriaModel->create($_POST); 
                if ($resultado) { 
                    $_SESSION['mensaje'] = '✅ Categoría **creada** exitosamente.'; 
                } else { 
                    $_SESSION['mensaje'] = '❌ ERROR: No se pudo crear la categoría.'; 
                }
                header("Location: " . $redirectUrl); 
                exit;
            }
            break;
        case 'editar':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $resultado = $categoriaModel->update($_POST); 
                if ($resultado) { 
                    $_SESSION['mensaje'] = '✏️ Categoría **actualizada** exitosamente.'; 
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
                $resultado = $categoriaModel->delete((int)$id); 
                if ($resultado) { 
                    $_SESSION['mensaje'] = '🗑️ Categoría **eliminada** exitosamente.'; 
                } else { 
                    $_SESSION['mensaje'] = '❌ ERROR: No se pudo eliminar la categoría o el ID no existe.'; 
                }
                header("Location: " . $redirectUrl); 
                exit;
            }
            break;
    }
}

// Cargar datos después del procesamiento del controlador
$categorias = $categoriaModel->getAll(); 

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
    <title>Gestión de Categorías - Tienda Chispa</title>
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
        <h1 class="mb-4 text-dark">Gestión de Categorías (Admin)</h1>
        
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
                    Crear Nueva Categoría
                </div>
                <div class="card-body">
                    <form action="../../index.php?page=admin_categorias&action=crear" method="POST">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label">Nombre de la Categoría</label>
                                <input type="text" name="nombre" class="form-control rounded-pill" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-dark rounded-pill px-4 shadow-sm w-100">Guardar Categoría</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <h2 class="mt-5 text-dark">Lista de Categorías</h2>

            <div class="table-responsive shadow-lg rounded-3 overflow-hidden">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categorias) || !is_array($categorias)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">No hay categorías registradas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($categorias as $categoria): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($categoria['id']); ?></td>
                                    <td><?php echo htmlspecialchars($categoria['nombre']); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#editModal-<?php echo $categoria['id']; ?>">Editar</button>
                                        <button class="btn btn-sm btn-danger shadow-sm" onclick="confirmDelete(<?php echo $categoria['id']; ?>)">Eliminar</button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editModal-<?php echo $categoria['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel-<?php echo $categoria['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content rounded-4 shadow-lg">
                                            <div class="modal-header bg-warning text-dark">
                                                <h5 class="modal-title" id="editModalLabel-<?php echo $categoria['id']; ?>">Editar Categoría: <?php echo htmlspecialchars($categoria['nombre']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="../../index.php?page=admin_categorias&action=editar" method="POST">
                                                <div class="modal-body row g-3">
                                                    <input type="hidden" name="id" value="<?php echo $categoria['id']; ?>">
                                                    <div class="col-12">
                                                        <label class="form-label">Nombre</label>
                                                        <input type="text" name="nombre" class="form-control rounded-pill" value="<?php echo htmlspecialchars($categoria['nombre']); ?>" required>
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
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/app.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script>
        function confirmDelete(id) {
            if (confirm("¿Estás seguro de que quieres eliminar la categoría ID " + id + "?")) {
                // Ruta de eliminación corregida: usa el Front Controller
                window.location.href = `../../index.php?page=admin_categorias&action=eliminar&id=${id}`;
            }
        }
    </script>
</body>
</html>