<?php
// Asegúrate de que las sesiones estén iniciadas
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Incluir Modelos y conexión a DB
require_once 'Models/ProductoModel.php';
require_once 'Models/CategoriaModel.php';
// ... (Necesitarás un archivo de conexión a la base de datos, ej: db_connect.php)
// require_once 'db_connect.php'; 

class AdminController {
    private $db;
    private $productModel;
    private $categoriaModel;

    public function __construct($db) {
        $this->db = $db;
        $this->productModel = new ProductModel($this->db);
        $this->categoriaModel = new CategoriaModel($this->db);

        // **VERIFICACIÓN DE ROL:** Denegar acceso si no es admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin') {
            // Redirigir a una página de error o al inicio
            header("Location: index.php?page=denegado");
            exit();
        }
    }

    // Acción para mostrar la gestión de productos (CRUD para admin, solo lectura para otros)
    public function productos() {
        $productos = $this->productModel->getAll();
        
        // La vista gestionará si mostrar el CRUD o solo la lista
        require 'Views/admin/productos.php';
    }

    // Acción para manejar el CRUD de productos (ej: /admin/producto_crear)
    public function producto_crud($action) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            switch ($action) {
                case 'crear':
                    $data = $_POST; // Sanear y validar datos
                    $this->productModel->create($data);
                    // Redirigir a la vista principal de productos
                    header("Location: index.php?controller=admin&action=productos");
                    exit();
                case 'eliminar':
                    $id = $_POST['id'];
                    $this->productModel->delete($id);
                    // Redirigir
                    header("Location: index.php?controller=admin&action=productos");
                    exit();
                // ... (añadir 'editar')
            }
        }
    }
    
    // ... Agregar métodos similares para categorias() y categoria_crud()
}
?>