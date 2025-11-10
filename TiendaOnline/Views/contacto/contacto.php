<?php
// Asegúrate de iniciar la sesión al principio de tu archivo PHP
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tienda Chispa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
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
                    <li class="nav-item"><a class="nav-link" href="index.php?page=categorias">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="../../index.php?page=catalogo">Catálogo</a></li>

                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['rol'] === 'admin'): ?>
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle text-warning fw-bold" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-screwdriver-wrench"></i> Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="adminDropdown">
                            <li><a class="dropdown-item" href="index.php?controller=admin&action=productos">Gestionar Productos</a></li>
                            <li><a class="dropdown-item" href="index.php?controller=admin&action=categorias">Gestionar Categorías</a></li>
                            <li><a class="dropdown-item" href="index.php?controller=admin&action=usuarios">Gestionar Usuarios</a></li>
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
                    <li class="nav-item">
                        <span class="nav-link text-light">Bienvenido, <?php echo htmlspecialchars($_SESSION['user']['nombre'] . ' ' . $_SESSION['user']['apellidos']); ?></span>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm" href="/logout">Cerrar Sesión</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm" href="index.php?auth=login" data-bs-toggle="modal" data-bs-target="#loginModal">Iniciar Sesión</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <script>
        // Ejemplo de número de productos (reemplazar con base de datos más tarde)
        let carritoCount = 0;
        document.getElementById('carrito-count').textContent = carritoCount;

        // Función para actualizar contador dinámicamente
        function actualizarCarrito(cantidad) {
            document.getElementById('carrito-count').textContent = cantidad;
        }
    </script>


    <br>
    <br>

    <section class="cta-card">
        <div class="cta-content">
            <h2 class="cta-title">CONTÁCTANOS</h2>

            <p class="cta-subtitle">
                En SMR 4x4 nos encanta escuchar a nuestros clientes. Si tienes preguntas sobre nuestros productos, servicios o deseas una asesoría personalizada, no dudes en ponerte en contacto con nosotros.
            </p>

            <p class="cta-subtitle">
                Puedes visitarnos en nuestras instalaciones, llamarnos o escribirnos por WhatsApp. Nuestro equipo está listo para ayudarte a equipar tu vehículo para la aventura.
            </p>

            <a 
                class="cta-btn btn btn-success" 
                href="https://api.whatsapp.com/send?phone=50671033364&text=Hola,%20quiero%20más%20información" 
                target="_blank"
            >
                Contáctanos
            </a>
        </div>

        <div class="cta-image">
            <img src="assets/img/contacto.jpg" alt="Contáctanos" />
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
                <span class="fw-semibold">© Copyright MSR 2025 Privacidad y Legal Informar de un error</span> —
                &copy; <?= date('Y') ?>. Todos los derechos reservados.
            </div>
            <div class="socials mb-3 mb-md-0">
                <a class="social-link" href="https://www.facebook.com/share/17S142CBee/?mibextid=wwXIfr" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a class="social-link" href="https://www.instagram.com/marcosanchez6799?igsh=MTZlMGI1OGJrZHo3YQ==" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a class="social-link" href="https://youtu.be/0bebwbbe0EI?si=Oi-o1arTzad53QVX" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
            <div class="location text-center text-md-right">
                <p class="mb-0">
                    <i class="fas fa-map-marker-alt"></i>
                    <a href="https://maps.apple/p/X-J0EFTmyQQro.z" target="_blank" class="text-light">ubicación de nuestro taller</a>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
</body>
</html>