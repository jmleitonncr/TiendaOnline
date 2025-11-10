<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Catálogo - (Usuario)</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    rel="stylesheet"
  />
  <link rel="stylesheet" href="/assets/css/styles.css" />
</head>
<body class="bg-light">

  <?php session_start(); ?>

  <div class="topbar text-center text-white py-1">
    <small>ENVÍO GRATIS EN PEDIDOS SELECCIONADOS</small>
  </div>

   <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold tracking-wide" href="/homelogin">
      <img src="/Assets/img/chispa logo.jpeg" alt="Logo" style="height: 40px;">
    </a>

    <!-- Toggle (para móviles) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menú -->
    <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">

                    <li class="nav-item"><a class="nav-link" href="index.php?page=home">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="/categorias">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=contacto">Contacto</a></li>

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
        <!-- Carrito -->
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
                        <a class="btn btn-outline-light btn-sm" href="/logout">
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

<!-- Resto del contenido (copiado desde catalogo.php) -->

<br>
<br>
<br>
<br>
<br>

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
    <img src="/assets/img/catalogoarb.webp" alt="Catálogo de productos" />
  </div>
</section>

<br>

<!-- Sección destacada -->
<section class="container my-5">
  <div class="text-center mb-4">
    <h3 class="fw-bold">Destacados de la semana</h3>
    <p class="text-muted">Selección curada para entusiastas de las 4x4.</p>
  </div>

  <div class="row g-4 justify-content-center">
    <!-- Carta 1: Bumpers -->
    <div class="col-12 col-md-3">
      <div class="card product-card h-100 shadow-sm">
        <img src="/assets/img/bumperarb.jpg" class="card-img-top" alt="Bumper">
        <div class="card-body">
          <p class="card-text text-muted">Resistente y diseñado para todo terreno.</p>
          <a href="/views/productos/bumpers.php" class="btn btn-dark w-100">Bumpers</a>
        </div>
      </div>
    </div>

    <!-- Carta 2: Canastas -->
    <div class="col-12 col-md-3">
      <div class="card product-card h-100 shadow-sm">
        <img src="/assets/img/canastarb.jpg" class="card-img-top" alt="Canasta">
        <div class="card-body">
          <p class="card-text text-muted">Ideal para transportar equipo adicional.</p>
          <a href="/views/productos/canastas.php" class="btn btn-dark w-100">Canastas</a>
        </div>
      </div>
    </div>

    <!-- Carta 3: Suspensiones -->
    <div class="col-12 col-md-3">
      <div class="card product-card h-100 shadow-sm">
        <img src="/assets/img/susprofender.jpg" class="card-img-top" alt="Suspensión">
        <div class="card-body">
          <p class="card-text text-muted">Mayor confort y rendimiento en caminos difíciles.</p>
          <a href="/views/productos/suspensiones.php" class="btn btn-dark w-100">Suspensiones</a>
        </div>
      </div>
    </div>

    <!-- Carta 4: Accesorios -->
    <div class="col-12 col-md-3">
      <div class="card product-card h-100 shadow-sm">
        <img src="/assets/img/accesorioarb.jpg" class="card-img-top" alt="Accesorios">
        <div class="card-body">
          <p class="card-text text-muted">Todo lo que necesitas para tu vehículo.</p>
          <a href="/views/productos/accesorios.php" class="btn btn-dark w-100">Accesorios</a>
        </div>
      </div>
    </div>
  </div>
</section>



<section class="triple-panel">
  <div class="panel">
    <div class="panel-img-wrapper">
      <img src="/assets/img/arb1.jpg" alt="Accesorios 4x4" class="panel-img">
      <div class="panel-overlay">
        <h3 class="panel-title">Accesorios 4x4</h3>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel-img-wrapper">
      <img src="/assets/img/arb2.jpg" alt="Suspensiones" class="panel-img">
      <div class="panel-overlay">
        <h3 class="panel-title">Suspensiones</h3>
      </div>
    </div>
  </div>

  <div class="panel">
    <div class="panel-img-wrapper">
      <img src="/assets/img/arb3.jpg" alt="Iluminación" class="panel-img">
      <div class="panel-overlay">
        <h3 class="panel-title">Iluminación</h3>
      </div>
    </div>
  </div>
</section>


 <!-- Footer -->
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

<!-- Modal Login (se puede eliminar u ocultar para usuarios logueados) -->

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- JS propio -->
  <script src="/assets/js/app.js"></script>
  <!--iconos del footer-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>
