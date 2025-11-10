-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS dirtflowx;
USE dirtflowx;

-- Tabla USUARIOS
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellidos VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol VARCHAR(20) DEFAULT 'user',
  image VARCHAR(255)
) ENGINE=InnoDB;



INSERT INTO usuarios (nombre, apellidos, email, password, rol, image)
VALUES
('Alexander', 'Monge Vargas', 'aalexanderm@gmail.com',
'prueba123','admin', NULL);

-- Tabla CATEGORIAS
CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Tabla PRODUCTOS
CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT,
  precio DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL,
  oferta VARCHAR(50),
  fecha DATE,
  imagen VARCHAR(255),
  CONSTRAINT fk_producto_categoria 
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla PEDIDOS
CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  provincia VARCHAR(100),
  localidad VARCHAR(100),
  direccion VARCHAR(255),
  coste DECIMAL(10,2) NOT NULL,
  estado VARCHAR(20) DEFAULT 'pendiente',
  fecha DATE,
  hora TIME,
  CONSTRAINT fk_pedido_usuario 
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla LINEAS_PEDIDO
CREATE TABLE lineas_pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NOT NULL,
  unidades INT NOT NULL,
  CONSTRAINT fk_linea_pedido 
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
    ON DELETE CASCADE,
  CONSTRAINT fk_linea_producto 
    FOREIGN KEY (producto_id) REFERENCES productos(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;
