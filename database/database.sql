-- =========================================================
-- Base de datos: juegogos_db
-- Proyecto: Juegogos (PHP + MySQL + MVC)
-- =========================================================

CREATE DATABASE IF NOT EXISTS juegogos_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE juegogos_db;

-- ---------------------------------------------------------
-- Integrante 2: Categorías <-> Juegos
-- ---------------------------------------------------------
CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  descripcion VARCHAR(255) NULL
);

CREATE TABLE juegos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  descripcion VARCHAR(255) NULL,
  categoria_id INT NOT NULL,
  archivo_html VARCHAR(120) NULL COMMENT 'ej: snake.html',
  fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ---------------------------------------------------------
-- Integrante 1: Usuarios <-> Puntuaciones
-- ---------------------------------------------------------
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  correo VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE puntuaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  juego_id INT NOT NULL,
  puntaje INT NOT NULL,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (juego_id) REFERENCES juegos(id)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ---------------------------------------------------------
-- Integrante 3: Comentarios <-> Respuestas
-- ---------------------------------------------------------
CREATE TABLE comentarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NULL,
  juego_id INT NULL,
  nombre VARCHAR(80) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  mensaje VARCHAR(500) NOT NULL,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
    ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (juego_id) REFERENCES juegos(id)
    ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE respuestas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  comentario_id INT NOT NULL,
  mensaje VARCHAR(500) NOT NULL,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (comentario_id) REFERENCES comentarios(id)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- ---------------------------------------------------------
-- Datos de ejemplo
-- ---------------------------------------------------------
INSERT INTO categorias (nombre, descripcion) VALUES
('Arcade', 'Juegos clásicos de reflejos'),
('Estrategia', 'Juegos de lógica y turnos');

INSERT INTO juegos (nombre, descripcion, categoria_id, archivo_html) VALUES
('Snake', 'El clásico juego de la serpiente', 1, 'snake.html'),
('Tres en Raya', 'Juego de estrategia por turnos', 2, 'tresenraya.html');

INSERT INTO usuarios (nombre, correo, password) VALUES
('Ana Pérez', 'ana@example.com', '$2y$10$8Q9y8mQqQzX0nQwq0qk8SOe1Z4l1c7Yv2b6h3n1v9m2x3z4y5w6a7'),
('Luis Gómez', 'luis@example.com', '$2y$10$8Q9y8mQqQzX0nQwq0qk8SOe1Z4l1c7Yv2b6h3n1v9m2x3z4y5w6a7');

INSERT INTO puntuaciones (usuario_id, juego_id, puntaje) VALUES
(1, 1, 120),
(2, 1, 95),
(1, 2, 3);

INSERT INTO comentarios (usuario_id, juego_id, nombre, correo, mensaje) VALUES
(1, 1, 'Ana Pérez', 'ana@example.com', 'Me encantó Snake, ¿podrían subir la dificultad?');

INSERT INTO respuestas (comentario_id, mensaje) VALUES
(1, 'Gracias por tu comentario, ¡lo tendremos en cuenta!');
