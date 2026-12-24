-- Estructura de la base de datos de DevWebCamp.
CREATE DATABASE IF NOT EXISTS devwebcamp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE devwebcamp;

CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellido VARCHAR(60) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password CHAR(60) NOT NULL,
    confirmado TINYINT(1) NOT NULL DEFAULT 0,
    token VARCHAR(64) NULL,
    admin TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE ponentes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellido VARCHAR(60) NOT NULL,
    ciudad VARCHAR(60) NOT NULL,
    pais VARCHAR(60) NOT NULL,
    imagen VARCHAR(40) NOT NULL,
    tags VARCHAR(200) NOT NULL,
    redes TEXT NOT NULL
);

CREATE TABLE categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL
);

CREATE TABLE dias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(20) NOT NULL
);

CREATE TABLE horas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hora VARCHAR(20) NOT NULL
);

CREATE TABLE eventos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT NOT NULL,
    disponibles INT UNSIGNED NOT NULL,
    categoria_id INT UNSIGNED NOT NULL,
    dia_id INT UNSIGNED NOT NULL,
    hora_id INT UNSIGNED NOT NULL,
    ponente_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias (id),
    FOREIGN KEY (dia_id) REFERENCES dias (id),
    FOREIGN KEY (hora_id) REFERENCES horas (id),
    FOREIGN KEY (ponente_id) REFERENCES ponentes (id)
);

CREATE TABLE paquetes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL
);

CREATE TABLE regalos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL
);

CREATE TABLE registros (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    paquete_id INT UNSIGNED NOT NULL,
    pago_id VARCHAR(40) NULL UNIQUE,
    token CHAR(8) NOT NULL UNIQUE,
    usuario_id INT UNSIGNED NOT NULL UNIQUE,
    regalo_id INT UNSIGNED NULL,
    FOREIGN KEY (paquete_id) REFERENCES paquetes (id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE,
    FOREIGN KEY (regalo_id) REFERENCES regalos (id)
);

CREATE TABLE eventos_registros (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    evento_id INT UNSIGNED NOT NULL,
    registro_id INT UNSIGNED NOT NULL,
    UNIQUE (evento_id, registro_id),
    FOREIGN KEY (evento_id) REFERENCES eventos (id) ON DELETE CASCADE,
    FOREIGN KEY (registro_id) REFERENCES registros (id) ON DELETE CASCADE
);
