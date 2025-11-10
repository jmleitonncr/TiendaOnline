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
</head>
<body class="bg-light">

  <div class="topbar text-center text-white py-1">
    <small>ENVÍO GRATIS EN PEDIDOS SELECCIONADOS</small>
  </div>

  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold tracking-wide" href="../../index.php?controller=default&action=index">
      <img src="../../Assets/img/chispa logo.jpeg" alt="Logo" style="height: 40px;">
    </a>

    <!-- Toggle (para móviles) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menú -->
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">

        <!-- Links -->
        <li class="nav-item"><a class="nav-link" href="accesorios.php?page=accesorios">Accesorios</a></li>
        <li class="nav-item"><a class="nav-link" href="suspensiones.php?page=suspensiones">Suspensiones</a></li>
        <li class="nav-item"><a class="nav-link" href="bumpers.php?page=bumpers">Bumpers</a></li>

        <!-- Carrito -->
        <li class="nav-item ms-lg-3 position-relative">
          <a class="nav-link" href="index.php?page=carrito">
            <i class="fas fa-shopping-cart"></i>
            <span id="carrito-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              0
            </span>
          </a>
        </li>

        <!-- Login/Usuario -->
        <?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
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
<!-- 🔹 Sección Productos Accesorios -->
<section class="product-section py-5">
  <div class="container">
  <h2 class="text-center mb-5">Nuestras Canasta</h2>
  <div class="row g-4">

  <?php
  require_once __DIR__ . '/../../Config/conexionDB.php';
  require_once __DIR__ . '/../../Models/ProductModel.php';
  $model = new ProductModel($conexion);
  $category = $model->getCategoryBySlug('canastas');
  $products = [];
  if ($category) {
    $products = $model->getProductsByCategoryId((int)$category['id']);
  }
  if (empty($products)) {
    echo '<div class="col-12"><p class="text-center">No hay productos en esta categoría.</p></div>';
  } else {
    foreach ($products as $p) {
      $img = !empty($p['imagen']) ? '/Assets/img/' . $p['imagen'] : '/Assets/img/placeholder.png';
      $nombre = htmlspecialchars($p['nombre']);
      $precio = number_format((float)$p['precio'], 2);
      $descripcion = htmlspecialchars(substr($p['descripcion'] ?? '', 0, 120));
      $stock = (int)$p['stock'];
      echo "<div class=\"col-md-6 col-lg-3\">";
      echo "<div class=\"card product-card h-100 text-center\">";
      echo "<img src=\"{$img}\" class=\"card-img-top\" alt=\"{$nombre}\">";
      echo "<div class=\"card-body\">";
      echo "<h5 class=\"card-title\">{$nombre}</h5>";
      echo "<p class=\"card-text\">{$descripcion}</p>";
      echo "<p class=\"fw-bold\">\${$precio}</p>";
      if ($stock > 0) {
        echo "<a href=\"#\" class=\"btn btn-danger btn-sm\">Agregar al carrito</a>";
      } else {
        echo "<button class=\"btn btn-secondary btn-sm\" disabled>Sin stock</button>";
      }
      echo "</div></div></div>";
    }
  }
  ?>

      <!-- Producto 1 -->
      <div class="col-md-6 col-lg-3">
        <div class="card product-card h-100 text-center">
          <img src="../../Assets/img/canasta1.jpg" class="card-img-top" alt="Bumper 1">
          <div class="card-body">
            <h5 class="card-title">Canasta Off-Road X1</h5>
            <p class="card-text">$250</p>
            <a href="#" class="btn btn-danger btn-sm">Agregar al carrito</a>
          </div>
        </div>
      </div>

      <!-- Producto 2 -->
      <div class="col-md-6 col-lg-3">
        <div class="card product-card h-100 text-center">
          <img src="../../Assets/img/canasta2.jpg" class="card-img-top" alt="Bumper 2">
          <div class="card-body">
            <h5 class="card-title">Canasta  Off-Road X2</h5>
            <p class="card-text">$275</p>
            <a href="#" class="btn btn-danger btn-sm">Agregar al carrito</a>
          </div>
        </div>
      </div>

      <!-- Producto 3 -->
      <div class="col-md-6 col-lg-3">
        <div class="card product-card h-100 text-center">
          <img src="../../Assets/img/canasta3.jpg" class="card-img-top" alt="Bumper 3">
          <div class="card-body">
            <h5 class="card-title">Canasta  Off-Road X3</h5>
            <p class="card-text">$300</p>
            <a href="#" class="btn btn-danger btn-sm">Agregar al carrito</a>
          </div>
        </div>
      </div>

      <!-- Producto 4 -->
      <div class="col-md-6 col-lg-3">
        <div class="card product-card h-100 text-center">
          <img src="../../Assets/img/canasta4.jpg" class="card-img-top" alt="Bumper 4">
          <div class="card-body">
            <h5 class="card-title">Canasta Off-Road X4</h5>
            <p class="card-text">$320</p>
            <a href="#" class="btn btn-danger btn-sm">Agregar al carrito</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- JS para actualizar el contador del carrito -->
<script>
  // Ejemplo de número de productos (reemplazar con base de datos más tarde)
  let carritoCount = 0;
  document.getElementById('carrito-count').textContent = carritoCount;

  // Función para actualizar contador dinámicamente
  function actualizarCarrito(cantidad) {
    document.getElementById('carrito-count').textContent = cantidad;
  }
</script>


  <!-- Sección de servicios con fondo rojo vino -->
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

<!-- Modal Login -->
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- JS propio -->
  <script src="assets/js/app.js"></script>
  <!--iconos del footer-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</body>
</html>