-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS app_nombre CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE app_nombre;

-- Crear la tabla donde se guardarán los nombres
CREATE TABLE IF NOT EXISTS nombres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
