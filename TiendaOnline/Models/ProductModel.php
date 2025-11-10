<?php
class ProductModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }


    /**
     * Actualiza el stock de un producto después de una venta, 
     * asegurando la operación mediante una transacción PDO.
     * * @param int $productId ID del producto a actualizar.
     * @param int $cantidadVendida Cantidad a restar del stock.
     * @return bool True si la actualización fue exitosa, False en caso contrario.
     */
    public function updateProductStock(int $productId, int $cantidadVendida): bool {
        // 1. Iniciar Transacción para asegurar la integridad
        $this->db->beginTransaction();

        try {
            // 2. Bloquear la fila y obtener el stock actual (PDO requiere setAttribute para emular prepares para FOR UPDATE si es MySQL)
            // Nota: El bloqueo de filas puede ser complejo con PDO dependiendo del driver/config. 
            // Si usas MySQL, esta sintaxis es válida:
            $stmt = $this->db->prepare("SELECT stock FROM productos WHERE id = ? FOR UPDATE");
            $stmt->execute([$productId]);
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$producto) {
                // Producto no encontrado
                $this->db->rollBack();
                return false;
            }
            
            $stockActual = $producto['stock'];
            $nuevoStock = $stockActual - $cantidadVendida;

            // 3. Validar si hay suficiente stock
            if ($nuevoStock < 0) {
                // No hay suficiente stock. Deshacer la transacción.
                $this->db->rollBack();
                return false;
            }

            // 4. Realizar la actualización del stock
            $updateStmt = $this->db->prepare("UPDATE productos SET stock = ? WHERE id = ?");
            
            if (!$updateStmt->execute([$nuevoStock, $productId])) {
                // Falló la actualización. Deshacer la transacción.
                $this->db->rollBack();
                return false;
            }
            
            // 5. Commit (Confirmar) la transacción
            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            // Error en alguna parte. Deshacer la transacción.
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('ProductModel::updateProductStock error: ' . $e->getMessage());
            return false;
        } catch (Exception $e) {
             if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('ProductModel::updateProductStock error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtiene todos los productos, uniéndolos con el nombre de su categoría.
     * @return array
     */
    public function getAll() {
        try {
            $sql = "SELECT p.*, c.nombre AS nombre_categoria 
                    FROM productos p
                    JOIN categorias c ON p.categoria_id = c.id
                    ORDER BY p.id DESC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('ProductModel::getAll error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Crea un nuevo producto.
     * @param array $data Datos del formulario ($_POST)
     * @return bool True si la inserción fue exitosa, false si falló.
     */
    public function create(array $data): bool {
        try {
            $stock = $data['stock'] ?? 10; 
            $fecha = $data['fecha'] ?? date('Y-m-d'); 
            $oferta = $data['oferta'] ?? null;
            $imagen = $data['imagen'] ?? null;

            $sql = "INSERT INTO productos (categoria_id, nombre, descripcion, precio, stock, oferta, fecha, imagen) 
                    VALUES (:catId, :nombre, :desc, :precio, :stock, :oferta, :fecha, :imagen)";
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindParam(':catId', $data['categoria_id'], PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $data['nombre']);
            $stmt->bindParam(':desc', $data['descripcion']);
            $stmt->bindParam(':precio', $data['precio']);
            $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
            $stmt->bindParam(':oferta', $oferta);
            $stmt->bindParam(':fecha', $fecha);
            $stmt->bindParam(':imagen', $imagen);
            
            return $stmt->execute(); 
        } catch (PDOException $e) {
            error_log('ProductModel::create error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza un producto existente.
     * @param array $data Datos del formulario ($_POST), debe incluir 'id'.
     * @return bool True si la actualización fue exitosa, false si falló.
     */
    public function update(array $data): bool {
        if (!isset($data['id']) || !is_numeric($data['id'])) {
            error_log('ProductModel::update error: ID no proporcionado o inválido.');
            return false;
        }
        $id = (int)$data['id'];

        try {
            $stock = $data['stock'] ?? 10; 
            $oferta = $data['oferta'] ?? null;
            $fecha = $data['fecha'] ?? date('Y-m-d'); 
            $imagen = $data['imagen'] ?? null;

            $sql = "UPDATE productos SET 
                    categoria_id = :catId, 
                    nombre = :nombre, 
                    descripcion = :desc, 
                    precio = :precio, 
                    stock = :stock, 
                    oferta = :oferta, 
                    fecha = :fecha, 
                    imagen = :imagen 
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindParam(':catId', $data['categoria_id'], PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $data['nombre']);
            $stmt->bindParam(':desc', $data['descripcion']);
            $stmt->bindParam(':precio', $data['precio']);
            $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
            $stmt->bindParam(':oferta', $oferta);
            $stmt->bindParam(':fecha', $fecha);
            $stmt->bindParam(':imagen', $imagen);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->rowCount() > 0 || $stmt->errorCode() === '00000'; 
        } catch (PDOException $e) {
            error_log('ProductModel::update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina un producto por ID.
     * @param int $id
     * @return bool True si se eliminó al menos una fila, false si falló.
     */
    public function delete(int $id): bool {
        try {
            $sql = "DELETE FROM productos WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount() > 0; 
        } catch (PDOException $e) {
            error_log('ProductModel::delete error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene los detalles de varios productos por su ID.
     * @param array $ids Array de IDs de productos.
     * @return array Detalles de los productos encontrados.
     */
    public function getProductsByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }
        
        // Crear marcadores de posición para PDO (ej: ?, ?, ?)
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        // Consulta que junta el producto con el nombre de su categoría
        $sql = "SELECT p.*, c.nombre AS nombre_categoria 
                FROM productos p 
                JOIN categorias c ON p.categoria_id = c.id
                WHERE p.id IN ({$placeholders})";
                
        $stmt = $this->db->prepare($sql);
        
        // Ejecutar la consulta pasando el array de IDs
        $stmt->execute($ids);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}