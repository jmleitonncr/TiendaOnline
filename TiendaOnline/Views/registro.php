<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Variables de manejo de errores y datos antiguos (del código 1 original)
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);

// Inicialización de la sesión para la Navbar si no existe (del código de referencia)
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - DirtFlowX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="Assets/css/styles.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <div class="topbar text-center text-white py-1">
        <small>ENVÍO GRATIS EN PEDIDOS SELECCIONADOS</small>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold tracking-wide" href="/index.php">
                <img src="Assets/img/chispa logo.jpeg" alt="Logo" style="height: 40px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">

                    <li class="nav-item"><a class="nav-link" href="/index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contactanos.php">Contáctanos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/servicios.php">Servicios</a></li>

                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4">Registro de Usuario</h2>
                        
                        <?php if (isset($_SESSION['success_message'])): ?>
                            <div class="alert alert-success">
                                <?php 
                                echo htmlspecialchars($_SESSION['success_message']); 
                                unset($_SESSION['success_message']);
                                ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="/register_handler.php" method="POST" class="needs-validation">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                        value="<?php echo htmlspecialchars($old['nombre'] ?? ''); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="apellidos" class="form-label">Apellidos</label>
                                <input type="text" class="form-control" id="apellidos" name="apellidos" 
                                        value="<?php echo htmlspecialchars($old['apellidos'] ?? ''); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                        value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <div class="form-text">La contraseña debe tener al menos 6 caracteres.</div>
                            </div>

                            <div class="mb-3">
                                <label for="rol" class="form-label">Rol</label>
                                <select class="form-select" id="rol" name="rol">
                                    <option value="user" <?php echo (($old['rol'] ?? '') === 'user') ? 'selected' : ''; ?>>Usuario</option>
                                    <option value="admin" <?php echo (($old['rol'] ?? '') === 'admin') ? 'selected' : ''; ?>>Administrador</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Registrarse</button>
                            </div>
                        </form>
                        <div class="text-center mt-3">
                            <p class="mb-0">¿Ya tienes una cuenta? <a href="/login.php" class="text-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Inicia Sesión aquí</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <section style="background-color:rgb(117, 24, 24); color: white; text-align: center; padding: 50px 0;">
        <div class="container">
            <h3 style="font-size: 2.5rem; font-weight: bold; margin-bottom: 30px;">Nuestros Servicios Destacados</h3>
            <div class="row justify-content-center">
                <div class="col-md-4 col-sm-6 text-center mb-4">
                    <i class="bi bi-truck" style="font-size: 2.5rem; margin-bottom: 10px;"></i>
                    <h5>Envío rápido</h5>
                    <p>Entrega en 24-48 horas en todo el país.</p>
                </div>
                <div class="col-md-4 col-sm-6 text-center mb-4">
                    <i class="bi bi-shield-check" style="font-size: 2.5rem; margin-bottom: 10px;"></i>
                    <h5>Garantía de calidad</h5>
                    <p>Productos 100% originales y certificados.</p>
                </div>
                <div class="col-md-4 col-sm-6 text-center mb-4">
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
                <a class="social-link text-light me-3" href="https://www.facebook.com/share/17S142CBee/?mibextid=wwXIfr" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a class="social-link text-light me-3" href="https://www.instagram.com/marcosanchez6799?igsh=MTZlMGI1OGJrZHo3YQ==" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a class="social-link text-light" href="https://youtu.be/0bebwbbe0EI?si=Oi-o1arTzad53QVX" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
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
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JS para el contador del carrito (placeholder)
        let carritoCount = 0;
        document.getElementById('carrito-count').textContent = carritoCount;
        
        // JS para el toggle de contraseña en el modal (placeholder)
        document.getElementById('togglePassword')?.addEventListener('click', function (e) {
            const passwordInput = document.getElementById('loginPassword');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });

        // Asegurar que el formulario de login en el modal usa validación
        var loginForm = document.querySelector('#loginModal form');
        loginForm?.addEventListener('submit', function (event) {
            if (!loginForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            loginForm.classList.add('was-validated');
        }, false);

        // Se mantiene un script vacío o se incluye el que estaba en el código de referencia
        // <script src="assets/js/app.js"></script> 
        // Si tienes este archivo, asegúrate de mantenerlo en tu estructura.
    </script>
</body>
</html>