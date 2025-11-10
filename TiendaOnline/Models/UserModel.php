<?php
class UserModel {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    public function validateUser($email, $password) {
        try {
            $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                return $user;
            }
            
            return false;
        } catch (PDOException $e) {
            error_log("Error en validateUser: " . $e->getMessage());
            return false;
        }
    }

    public function createUser($nombre, $apellidos, $email, $password, $rol = 'user', $image = null) {
        try {
            error_log("Iniciando creación de usuario en la base de datos");
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO usuarios (nombre, apellidos, email, password, rol, image) 
                    VALUES (:nombre, :apellidos, :email, :password, :rol, :image)";
            
            error_log("SQL preparado: " . $sql);
            
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellidos', $apellidos);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':rol', $rol);
            $stmt->bindParam(':image', $image);
            
            $result = $stmt->execute();
            if ($result) {
                error_log("Usuario creado exitosamente en la base de datos");
            } else {
                error_log("Error al ejecutar la consulta SQL: " . print_r($stmt->errorInfo(), true));
            }
            return $result;
        } catch (PDOException $e) {
            error_log("Error en createUser: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            return false;
        }
    }

    public function emailExists($email) {
        try {
            $sql = "SELECT COUNT(*) FROM usuarios WHERE email = :email";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Error en emailExists: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene todos los usuarios.
     * @return array
     */
    public function getAll(): array {
        try {
            $sql = "SELECT id, nombre, apellidos, email, rol, image FROM usuarios ORDER BY id DESC";
            $stmt = $this->conexion->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('UserModel::getAll error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Actualiza la información de un usuario (excluyendo la contraseña por defecto).
     * @param array $data [id, nombre, apellidos, email, rol, (optional) password]
     * @return bool True si la actualización fue exitosa, false si falló.
     */
    public function updateUser(array $data): bool {
        if (!isset($data['id']) || !is_numeric($data['id'])) {
            return false;
        }
        $id = (int)$data['id'];
        
        try {
            $sql = "UPDATE usuarios SET nombre = :nombre, apellidos = :apellidos, email = :email, rol = :rol";
            
            if (!empty($data['password'])) {
                $sql .= ", password = :password";
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
            $sql .= " WHERE id = :id";
            
            $stmt = $this->conexion->prepare($sql);

            $stmt->bindParam(':nombre', $data['nombre']);
            $stmt->bindParam(':apellidos', $data['apellidos']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':rol', $data['rol']);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            if (!empty($data['password'])) {
                $stmt->bindParam(':password', $data['password']);
            }
            
            $stmt->execute();
            return $stmt->rowCount() > 0 || $stmt->errorCode() === '00000';
        } catch (PDOException $e) {
            error_log('UserModel::updateUser error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina un usuario por ID.
     * @param int $id
     * @return bool True si se eliminó, false si falló.
     */
    public function deleteUser(int $id): bool {
        try {
            $sql = "DELETE FROM usuarios WHERE id = :id";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log('UserModel::deleteUser error: ' . $e->getMessage());
            return false;
        }
    }
}
?>