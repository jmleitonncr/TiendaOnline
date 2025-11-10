<?php
session_start();

// Router principal
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Rutas definidas
$routes = [
    '/' => 'Views/layout/home.php',
    '/registro' => 'Views/registro.php',
    '/register_handler.php' => 'register_handler.php',
    '/registro.php' => 'Views/registro.php',
    '/login' => 'Views/login.php',
    '/login_handler.php' => 'login_handler.php',
    '/logout' => 'logout.php',
    '/catalogo' => 'Views/catalogo/catalogo.php',
    '/contacto' => 'Views/contacto/contacto.php',
    '/categorias' => 'Views/categorias/categorias.php',
    // Páginas para usuarios logueados
    '/homelogin' => 'Views/homelogin.php',
    '/catalogo_logged' => 'Views/catalogo/catalogo_logged.php',
    '/contacto_logged' => 'Views/contacto/contacto_logged.php',
    '/categorias_logged' => 'Views/categorias/categorias_logged.php'
];

// Servir archivos estáticos (css, js, imágenes)
if (preg_match('/\.(css|js|png|jpg|jpeg|gif)$/', $uri)) {
    $file = __DIR__ . $uri;
    if (file_exists($file)) {
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $content_types = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif'
        ];
        
        if (isset($content_types[$ext])) {
            header('Content-Type: ' . $content_types[$ext]);
        }
        readfile($file);
        return;
    }
}

// Manejar rutas definidas
if (isset($routes[$uri])) {
    $file = __DIR__ . '/' . $routes[$uri];
    if (file_exists($file)) {
        require_once $file;
        return;
    }
}

// Manejar rutas con extensión .php
if (preg_match('/\.php$/', $uri)) {
    $file = __DIR__ . $uri;
    if (file_exists($file)) {
        require_once $file;
        return;
    }
}

// Si no se encuentra la ruta, mostrar error 404
http_response_code(404);
echo "404 - Página no encontrada";
?>