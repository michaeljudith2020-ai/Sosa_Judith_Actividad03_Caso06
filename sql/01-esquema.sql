CREATE DATABASE IF NOT EXISTS caso06_donaciones
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE caso06_donaciones;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    usuario VARCHAR(40) NOT NULL UNIQUE,
    clave_hash VARCHAR(255) NOT NULL,
    rol ENUM('recepcion', 'coordinacion') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS campanas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    estado ENUM('abierta', 'cerrada') NOT NULL DEFAULT 'abierta'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tipos_articulo (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tipos_aceptados (
    campana_id INT UNSIGNED NOT NULL,
    tipo_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (campana_id, tipo_id),
    FOREIGN KEY (campana_id) REFERENCES campanas(id),
    FOREIGN KEY (tipo_id) REFERENCES tipos_articulo(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ingresos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    campana_id INT UNSIGNED NOT NULL,
    tipo_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    cantidad INT NOT NULL CHECK (cantidad > 0),
    registrado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (campana_id, tipo_id) REFERENCES tipos_aceptados(campana_id, tipo_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;
