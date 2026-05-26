-- ============================================
-- BASE DE DATOS: proyectoalmasdb
-- Marketplace Multi-Tienda dvllssoft.nat.cu
-- Motor: MariaDB 10.3.27 (ETECSA)
-- ============================================

CREATE DATABASE IF NOT EXISTS proyectoalmasdb
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE proyectoalmasdb;

-- ============================================
-- TABLA: usuarios
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) DEFAULT '',
    telefono VARCHAR(20) DEFAULT '',
    tipo ENUM('comprador', 'vendedor', 'admin') DEFAULT 'comprador',
    activo TINYINT(1) DEFAULT 1,
    ultimo_acceso DATETIME DEFAULT NULL,
    intentos_fallidos INT DEFAULT 0,
    bloqueado_hasta DATETIME DEFAULT NULL,
    token_recuperacion VARCHAR(64) DEFAULT NULL,
    token_expiracion DATETIME DEFAULT NULL,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC;

-- ============================================
-- TABLA: tiendas
-- ============================================
CREATE TABLE IF NOT EXISTS tiendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nombre_tienda VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    descripcion TEXT,
    logo VARCHAR(255) DEFAULT NULL,
    banner VARCHAR(255) DEFAULT NULL,
    telefono VARCHAR(20) DEFAULT '',
    whatsapp VARCHAR(20) DEFAULT '',
    direccion VARCHAR(255) DEFAULT '',
    ciudad VARCHAR(100) DEFAULT '',
    provincia VARCHAR(100) DEFAULT '',
    email_contacto VARCHAR(100) DEFAULT '',
    redes_sociales JSON DEFAULT NULL,
    horario TEXT DEFAULT NULL,
    metodos_pago TEXT DEFAULT NULL,
    politica_envio TEXT DEFAULT NULL,
    activa TINYINT(1) DEFAULT 1,
    verificada TINYINT(1) DEFAULT 0,
    destacada TINYINT(1) DEFAULT 0,
    visitas INT DEFAULT 0,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_activa (activa),
    INDEX idx_destacada (destacada)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC;

-- ============================================
-- TABLA: categorias (por tienda)
-- ============================================
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tienda_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255) DEFAULT NULL,
    orden INT DEFAULT 0,
    activa TINYINT(1) DEFAULT 1,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tienda_id) REFERENCES tiendas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_slug_tienda (tienda_id, slug),
    INDEX idx_activa (activa)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC;

-- ============================================
-- TABLA: productos
-- ============================================
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tienda_id INT NOT NULL,
    categoria_id INT DEFAULT NULL,
    nombre VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL,
    descripcion_corta VARCHAR(300) DEFAULT '',
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    precio_oferta DECIMAL(10,2) DEFAULT NULL,
    moneda ENUM('CUP', 'USD', 'MLC', 'EUR') DEFAULT 'CUP',
    stock INT DEFAULT 0,
    ilimitado TINYINT(1) DEFAULT 0,
    sku VARCHAR(50) DEFAULT '',
    estado ENUM('nuevo', 'usado', 'reacondicionado') DEFAULT 'nuevo',
    destacado TINYINT(1) DEFAULT 0,
    activo TINYINT(1) DEFAULT 1,
    visitas INT DEFAULT 0,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tienda_id) REFERENCES tiendas(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    UNIQUE KEY unique_slug_tienda (tienda_id, slug),
    INDEX idx_activo (activo),
    INDEX idx_destacado (destacado),
    INDEX idx_precio (precio)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC;

-- ============================================
-- TABLA: imagenes_producto
-- ============================================
CREATE TABLE IF NOT EXISTS imagenes_producto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    ruta VARCHAR(255) NOT NULL,
    es_principal TINYINT(1) DEFAULT 0,
    orden INT DEFAULT 0,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    INDEX idx_producto (producto_id)
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC;

-- ============================================
-- TABLA: planes (NUEVA)
-- ============================================
CREATE TABLE IF NOT EXISTS planes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    duracion_meses INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    descripcion TEXT,
    activo TINYINT(1) DEFAULT 1,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB ROW_FORMAT=DYNAMIC;

-- Planes por defecto
INSERT INTO planes (nombre, duracion_meses, precio, descripcion) VALUES
('Prueba Gratis', 1, 0.00, '1 mes gratis para probar la plataforma'),
('Trimestral', 3, 500.00, '3 meses de servicio'),
('Semestral', 6, 900.00, '6 meses con descuento'),
('Anual', 12, 1500.00, '12 meses al mejor precio');

-- ============================================
-- MODIFICAR TABLA: tiendas (agregar campos de suscripción)
-- ============================================
ALTER TABLE tiendas 
ADD COLUMN plan_id INT DEFAULT 1 AFTER politica_envio,
ADD COLUMN fecha_inicio_plan DATETIME DEFAULT CURRENT_TIMESTAMP AFTER plan_id,
ADD COLUMN fecha_vencimiento_plan DATETIME DEFAULT NULL AFTER fecha_inicio_plan,
ADD COLUMN estado_suscripcion ENUM('activo', 'suspendido', 'cancelado') DEFAULT 'activo' AFTER fecha_vencimiento_plan,
ADD FOREIGN KEY (plan_id) REFERENCES planes(id);



-- ============================================
-- INSERT: Usuario administrador por defecto
-- Contraseña: Admin123! (cambiar después)
-- ============================================
INSERT INTO usuarios (email, password_hash, nombre, apellidos, tipo) VALUES
('admin@dvllssoft.nat.cu', '$2y$12$LJ3m4ys3Gql.ZhkBARVOceOKVsS5DXPKpD5JqRp3qLZf8.kWjGYKC', 'Admin', 'Sistema', 'admin');

-- Nota: El hash de arriba es 'Admin123!' - Cámbialo en producción