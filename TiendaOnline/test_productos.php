<?php
require_once __DIR__ . '/Config/conexionDB.php';
require_once __DIR__ . '/Models/ProductModel.php';

// Crear instancia del modelo
$model = new ProductModel($conexion);

// 1. Buscar la categoría de bumpers
$category = $model->getCategoryBySlug('bumper');
echo "<h3>Información de la categoría:</h3>";
echo "<pre>";
var_dump($category);
echo "</pre>";

// 2. Si encontramos la categoría, buscar sus productos
if ($category) {
    echo "<h3>Productos en la categoría:</h3>";
    $products = $model->getProductsByCategoryId((int)$category['id']);
    echo "<pre>";
    var_dump($products);
    echo "</pre>";
} else {
    echo "<h3>⚠️ No se encontró la categoría 'bumpers'</h3>";
    
    // Mostrar todas las categorías disponibles
    $stmt = $conexion->query("SELECT * FROM categorias");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<h4>Categorías disponibles:</h4>";
    echo "<pre>";
    var_dump($categorias);
    echo "</pre>";
}
?>