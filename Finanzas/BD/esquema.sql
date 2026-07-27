-- 1. Crear la base de datos (por si necesitas recrearla desde cero)
CREATE DATABASE IF NOT EXISTS FinanzasDB CHARACTER SET utf8 COLLATE utf8_general_ci;
USE FinanzasDB;

-- ========================================================
-- TABLA: Usuarios
-- ========================================================
CREATE TABLE IF NOT EXISTS Usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Corregido: 'password' en lugar de 'contrasena' para coincidir con el PHP
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========================================================
-- TABLA: Categorías
-- ========================================================
CREATE TABLE IF NOT EXISTS Categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL, -- Vincula la categoría a un usuario específico
    nombre_categoria VARCHAR(50) NOT NULL,
    tipo ENUM('ingreso', 'gasto') NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- TABLA: Movimientos
-- ========================================================
CREATE TABLE IF NOT EXISTS movimientos (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL, -- ¡CRUCIAL! Vincula cada gasto/ingreso al usuario logueado
    fecha DATE NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255) NULL,
    monto DECIMAL(10, 2) NOT NULL,
    tipo ENUM('ingreso', 'gasto') NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- REGISTROS INICIALES DE PRUEBA (Opcional)
-- ========================================================
-- Insertar algunas categorías por defecto para el primer usuario (id_usuario = 1)
-- INSERT INTO Categorias (id_usuario, nombre_categoria, tipo) VALUES 
-- (1, 'Sueldo', 'ingreso'),
-- (1, 'Comida', 'gasto'),
-- (1, 'Transporte', 'gasto'),
-- (1, 'Renta', 'gasto');