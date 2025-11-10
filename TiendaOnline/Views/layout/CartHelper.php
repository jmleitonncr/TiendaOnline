<?php
/**
 * CartHelper.php
 * Contiene funciones de ayuda relacionadas con el carrito de compras.
 * * Este archivo NO debe iniciar sesión; asume que ya se inició en el front controller o en las vistas que lo incluyen.
 */

// Si la sesión no está iniciada (aunque se asume que lo estará en las vistas)
if (session_status() == PHP_SESSION_NONE) {
    // Intenta iniciarla si es necesario, aunque lo ideal es que el Front Controller lo haga.
    // session_start(); 
}

/**
 * Función que calcula el número total de productos (unidades) en el carrito.
 * Utilizado principalmente para mostrar el contador en la barra de navegación.
 * * @return int El número total de ítems en el carrito.
 */
function getCartItemCount(): int {
    // Verifica si la variable de sesión 'carrito' existe y es un array
    if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
        return 0;
    }
    
    // Si el carrito existe, suma la columna 'cantidad' de todos los ítems.
    // array_column requiere PHP 5.5+, que es estándar hoy en día.
    $quantities = array_column($_SESSION['carrito'], 'cantidad');
    
    return array_sum($quantities);
}

/**
 * Función que añade o actualiza un producto en el carrito.
 * (Opcional, si no lo manejas directamente con $_SESSION)
 * * @param int $product_id El ID del producto.
 * @param int $quantity La cantidad a añadir.
 * @return bool True si la operación fue exitosa.
 */
function updateCartItem(int $product_id, int $quantity): bool {
    if ($product_id <= 0 || $quantity < 0) {
        return false;
    }
    
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    
    if ($quantity === 0) {
        unset($_SESSION['carrito'][$product_id]);
    } else {
        $_SESSION['carrito'][$product_id] = ['id' => $product_id, 'cantidad' => $quantity];
    }
    
    return true;
}

// Nota: No es necesario incluir este helper en checkout_handler.php ni en carrito.php 
// si estás calculando $carritoItemCount directamente en la lógica de esas vistas,
// pero es útil para cualquier otra vista (como home.php o catalogo.php) que use el navbar.
?>