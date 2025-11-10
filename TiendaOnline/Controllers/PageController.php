<?php
class PageController {
    public function show($page) {
        $viewPath = '';
        
        switch ($page) {
            case 'home':
                $viewPath = 'Views/layout/home.php';
                break;
            
            // --- RUTAS DE ADMINISTRACIÓN ---
            case 'admin_productos':
                // Ruta para incluir el archivo que procesa el CRUD
                $viewPath = 'Views/admin/productos.php'; 
                break;
            case 'admin_categorias':
                $viewPath = 'Views/admin/categorias.php'; 
                break;
            case 'admin_usuarios': // <-- ¡RUTA NUEVA!
                $viewPath = 'Views/admin/usuarios.php'; 
                break;
            // --- FIN RUTAS DE ADMINISTRACIÓN ---

            case 'catalogo':
                $viewPath = 'Views/catalogo/catalogo.php';
                break;
            case 'contacto':
                $viewPath = 'Views/contacto/contacto.php';
                break;
            case 'categorias':
                $viewPath = 'Views/categorias/categorias.php';
                break;
            case 'carrito':
                // Esta es la ruta a la vista que creamos
                $viewPath = 'views/layout/carrito.php'; 
                break;
            case 'checkout':
                // Definimos la ruta a la nueva vista
                $viewPath = 'views/layout/checkout.php'; 
                break;
            case 'confirmacion':
                $viewPath = 'views/layout/confirmacion.php'; 
                break;
            
            // Incluye aquí el resto de tus rutas (homelogin, catalogo_logged, etc.)
            
            default:
                http_response_code(404);
                echo "404 - Vista no encontrada";
                return;
        }

        // Cargar la vista
        if (!empty($viewPath) && file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            http_response_code(404);
            echo "404 - Archivo de vista no encontrado: " . $viewPath;
        }
    }
}