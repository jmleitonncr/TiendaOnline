<?php
class CategoriaModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Obtiene todas las categorías.
     * @return array
     */
    public function getAll(): array {
        try {
            $sql = "SELECT * FROM categorias ORDER BY id DESC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('CategoriaModel::getAll error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene una categoría por su ID.
     * @param int $id
     * @return array|false
     */
    public function getById(int $id) {
        try {
            $sql = "SELECT * FROM categorias WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('CategoriaModel::getById error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Crea una nueva categoría.
     * @param array $data [nombre]
     * @return bool True si la inserción fue exitosa, false si falló.
     */
    public function create(array $data): bool {
        try {
            // Asumiendo que solo necesitas el campo 'nombre' para la tabla categorias
            if (!isset($data['nombre'])) {
                error_log('CategoriaModel::create error: Nombre no proporcionado.');
                return false;
            }
            $sql = "INSERT INTO categorias (nombre) VALUES (:nombre)";
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindParam(':nombre', $data['nombre']);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('CategoriaModel::create error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza una categoría existente.
     * @param array $data [id, nombre]
     * @return bool True si la actualización fue exitosa, false si falló.
     */
    public function update(array $data): bool {
        if (!isset($data['id']) || !isset($data['nombre'])) {
            error_log('CategoriaModel::update error: ID o Nombre no proporcionado.');
            return false;
        }
        $id = (int)$data['id'];

        try {
            $sql = "UPDATE categorias SET nombre = :nombre WHERE id = :id";
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':nombre', $data['nombre']);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            $stmt->execute();
            // Retorna true si se afectó al menos una fila o no hubo error (00000)
            return $stmt->rowCount() > 0 || $stmt->errorCode() === '00000';
        } catch (PDOException $e) {
            error_log('CategoriaModel::update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina una categoría por ID.
     * @param int $id
     * @return bool True si se eliminó al menos una fila, false si falló.
     */
    public function delete(int $id): bool {
        try {
            $sql = "DELETE FROM categorias WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            // Retornamos true si se afectó al menos una fila
            return $stmt->rowCount() > 0; 
        } catch (PDOException $e) {
            error_log('CategoriaModel::delete error: ' . $e->getMessage());
            return false;
        }
    }
}
?>