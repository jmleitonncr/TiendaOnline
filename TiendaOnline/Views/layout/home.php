<?php
// Asegúrate de iniciar la sesión al principio de tu archivo PHP
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// ------------------------------------------------------------------
// ✅ NUEVA LÓGICA: CALCULAR EL CONTADOR DE ÍTEMS EN EL CARRITO
// ------------------------------------------------------------------
$carritoItemCount = 0;
// Si la sesión del carrito existe y es un array...
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    // Recorremos cada producto y sumamos su campo 'cantidad'
    foreach ($_SESSION['carrito'] as $item) {
        // Usamos ?? 0 para manejar el caso de que la cantidad no esté definida
        $carritoItemCount += $item['cantidad'] ?? 0; 
    }
}
// ------------------------------------------------------------------
// 🛑 LÓGICA DE VALIDACIÓN DEL LOGIN (FLASH MESSAGE)
// ------------------------------------------------------------------
// 1. Capturar los errores de la sesión (si existen)
$loginErrors = $_SESSION['errors'] ?? [];

// 2. Limpiar la variable de sesión después de leerla (para que no se muestre de nuevo)
unset($_SESSION['errors']);

// 3. Establecer bandera para mostrar el modal si hay errores o si la URL indica 'auth=login'
// Usamos !empty($loginErrors) para que el modal se muestre automáticamente al fallar el login.
$showLoginModal = !empty($loginErrors) || (isset($_GET['auth']) && $_GET['auth'] === 'login');
// ------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tienda Chispa</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Estilos CSS adicionales para mejorar la estética */
        .topbar {
            background-color: #0d6efd; /* Azul de Bootstrap para el topbar */
        }
        .navbar-brand img {
            transition: transform 0.3s ease;
        }
        .navbar-brand img:hover {
            transform: scale(1.05);
        }
        .carousel-img {
            max-height: 500px;
            object-fit: cover;
        }
        .carousel-caption {
            background: rgba(0, 0, 0, 0.5);
            padding: 1rem;
            border-radius: 8px;
            bottom: 20px;
        }
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
        }
        .social-link {
            color: #ccc;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        .social-link:hover {
            color: #fff;
        }
        .mirror-card {
            display: flex;
            align-items: center;
            padding: 3rem 0;
        }
        .info-content {
            padding-right: 3rem;
        }
        .info-image img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .mirror-card {
                flex-direction: column;
                text-align: center;
            }
            .info-content {
                padding-right: 0;
                margin-bottom: 2rem;
            }
        }
    </style>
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

                    <li class="nav-item"><a class="nav-link" href="index.php?page=categorias">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=catalogo">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=contacto">Contacto</a></li>

                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['rol'] === 'admin'): ?>
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-screwdriver-wrench"></i> Admin
                        </a>
<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="adminDropdown">
    <li><a class="dropdown-item" href="views/admin/productos.php">Gestionar Productos</a></li>
    <li><a class="dropdown-item" href="index.php?page=admin_categorias">Gestionar Categorías</a></li>
    <li><a class="dropdown-item" href="index.php?page=admin_usuarios">Gestionar Usuarios</a></li>
</ul>
                    </li>
                    <?php endif; ?>
        <?php 
        // Mostrar carrito SOLO si el usuario NO es admin.
        if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin'): 
        ?>
        <li class="nav-item ms-lg-3 position-relative">
          <a class="nav-link" href="index.php?page=carrito">
            <i class="fas fa-shopping-cart"></i>
            <span id="carrito-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              <?php echo $carritoItemCount; // Muestra el contador calculado ?>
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
                        <a class="btn btn-outline-light btn-sm" href="logout.php">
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

<section class="brand-strip bg-white border-bottom">
    <div class="container py-3 d-flex align-items-center justify-content-center gap-3">
        <img src="assets/img/ProfenderCostaRica.png" alt="Marca" height="70" />
        <span class="text-muted small text-uppercase letter-spacing-1"></span>
    </div>
</section>

    <section class="hero">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="false">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
        </div>

        <div class="carousel-inner">
                    <div class="carousel-item active">
                <img src="assets/img/slide-5.jpg" class="d-block w-100 carousel-img" alt="Colección 1">
                <div class="carousel-caption d-none d-md-block text-start">
                    <h2 class="display-6 fw-bold">Lanza tu próxima carrera</h2>
                    <p>Innovación, ligereza y un look imparable.</p>
                </div>
            </div>

                        <div class="carousel-item">
                    <img src="assets/img/slide-4.jpg" class="d-block w-100 carousel-img" alt="Colección 2">
                    <div class="carousel-caption d-none d-md-block text-start">
                        <h2 class="display-6 fw-bold">Street & Training</h2>
                        <p>Versatilidad para el día y el gimnasio.</p>
                    </div>
                </div>

                        <div class="carousel-item">
                    <img src="assets/img/slide-3.jpg" class="d-block w-100 carousel-img" alt="Colección 3">
                    <div class="carousel-caption d-none d-md-block text-start">
                        <h2 class="display-6 fw-bold">Just move.</h2>
                        <p>Rinde más con cada paso.</p>
                    </div>
                </div>

                        <div class="carousel-item">
                    <img src="assets/img/slide-2.jpg" class="d-block w-100 carousel-img" alt="Colección 4">
                    <div class="carousel-caption d-none d-md-block text-start">
                        <h2 class="display-6 fw-bold">Just move.</h2>
                        <p>Rinde más con cada paso.</p>
                    </div>
                </div>

                        <div class="carousel-item">
                    <img src="assets/img/slide-1.jpg" class="d-block w-100 carousel-img" alt="Colección 5">
                    <div class="carousel-caption d-none d-md-block text-start">
                        <h2 class="display-6 fw-bold">Just move.</h2>
                        <p>Rinde más con cada paso.</p>
                    </div>
                </div>
            </div>
            
            

            
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
</section>

<section class="container my-5">
    <div class="row mirror-card">
        <div class="col-md-6 info-content order-md-1 order-2">
            <h2 class="info-title fw-bold text-dark">Bienvenido a SMR 4x4</h2>

            <p class="info-subtitle text-muted lead">
                En SMR 4x4 nos apasiona brindar soluciones y equipamiento de calidad para tu vehículo. Nos especializamos en accesorios, repuestos y servicios para aventuras off-road, garantizando seguridad y rendimiento.
            </p>

            <p class="info-subtitle text-muted">
                Explora nuestra tienda, conoce nuestros productos y servicios, y descubre cómo podemos ayudarte a preparar tu vehículo para cualquier desafío. Estamos comprometidos con la satisfacción y confianza de nuestros clientes.
            </p>

            <p class="info-subtitle text-muted">
                Desde asesorías personalizadas hasta soporte post-venta, nuestro equipo está listo para acompañarte en cada paso de tu experiencia 4x4.
            </p>
        </div>
        <div class="col-md-6 info-image order-md-2 order-1 mb-4 mb-md-0">
            <img src="assets/img/carrochispa11.jpg" alt="SMR 4x4" class="w-100 h-auto" />
        </div>
    </div>
</section>


<section class="container my-5">
    <div class="text-center mb-4">
        <h3 class="fw-bold">Destacados de la semana</h3>
        <p class="text-muted">Selección curada para entusiastas de las 4x4.</p>
    </div>

    <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-3">
            <div class="card product-card h-100 shadow-sm">
                <img src="assets/img/bumperarb.jpg" class="card-img-top" alt="Bumper">
                <div class="card-body">
                    <p class="card-text text-muted">Resistente y diseñado para todo terreno.</p>
                    <a href="views/productos/bumpers.php" class="btn btn-dark w-100">Bumpers</a>
                </div>
            </div>
        </div>

            <div class="col-12 col-md-3">
            <div class="card product-card h-100 shadow-sm">
                <img src="assets/img/canastarb.jpg" class="card-img-top" alt="Canasta">
                <div class="card-body">
                    <p class="card-text text-muted">Ideal para transportar equipo adicional.</p>
                    <a href="views/productos/canastas.php" class="btn btn-dark w-100">Canastas</a>
                </div>
            </div>
        </div>

            <div class="col-12 col-md-3">
            <div class="card product-card h-100 shadow-sm">
                <img src="assets/img/susprofender.jpg" class="card-img-top" alt="Suspensión">
                <div class="card-body">
                    <p class="card-text text-muted">Mayor confort y rendimiento en caminos difíciles.</p>
                    <a href="views/productos/suspensiones.php" class="btn btn-dark w-100">Suspensiones</a>
                </div>
            </div>
        </div>

            <div class="col-12 col-md-3">
            <div class="card product-card h-100 shadow-sm">
                <img src="assets/img/accesorioarb.jpg" class="card-img-top" alt="Accesorios">
                <div class="card-body">
                    <p class="card-text text-muted">Todo lo que necesitas para tu vehículo.</p>
                    <a href="views/productos/accesorios.php" class="btn btn-dark w-100">Accesorios</a>
                </div>
            </div>
        </div>
    </div>
</section>



    <section style="background-color:rgb(117, 24, 24); color: white; text-align: center; padding: 50px 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        <h3 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 30px;">Nuestros Servicios Destacados</h3>
        <div style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap;">
            <div style="flex: 1 1 250px; text-align: center; padding: 20px;">
                <i class="bi bi-truck" style="font-size: 2.5rem; margin-bottom: 10px;"></i>
                <h5>Envío rápido</h5>
                <p>Entrega en 24-48 horas en todo el país.</p>
            </div>
            <div style="flex: 1 1 250px; text-align: center; padding: 20px;">
                <i class="bi bi-shield-check" style="font-size: 2.5rem; margin-bottom: 10px;"></i>
                <h5>Garantía de calidad</h5>
                <p>Productos 100% originales y certificados.</p>
            </div>
            <div style="flex: 1 1 250px; text-align: center; padding: 20px;">
                <i class="bi bi-headset" style="font-size: 2.5rem; margin-bottom: 10px;"></i>
                <h5>Soporte 24/7</h5>
                <p>Atención personalizada en todo momento.</p>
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
                <h5 class="modal-title fw-bold"><i class="fas fa-user-circle me-2"></i> Iniciar Sesión</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <form action="login_handler.php" method="post" class="needs-validation" novalidate>
                <div class="modal-body p-4">
                    
                    <?php if (!empty($loginErrors)): ?>
                        <div class="alert alert-danger mb-4 rounded-3 shadow-sm" role="alert">
                            <ul class="mb-0 list-unstyled">
                                <?php foreach ($loginErrors as $error): ?>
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
    <script src="assets/js/app.js"></script>

</body>
</html>