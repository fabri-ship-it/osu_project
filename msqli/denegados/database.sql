-- Creación de la base de datos
CREATE DATABASE IF NOT EXISTS osu_project DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE osu_project;

-- Eliminar tablas si ya existen (orden inverso a las dependencias para evitar errores de claves foráneas)
DROP TABLE IF EXISTS puntuaciones;
DROP TABLE IF EXISTS beatmaps;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS roles;

-- 1. Tabla ROLES
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL
);

-- 2. Tabla USUARIOS
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol_id INT NOT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- 3. Tabla BEATMAPS (Mapas)
CREATE TABLE beatmaps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    artista VARCHAR(100) NOT NULL,
    dificultad DECIMAL(4,2) NOT NULL, -- Ej: 5.43 estrellas
    creador_id INT NOT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creador_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 4. Tabla PUNTUACIONES (Scores)
CREATE TABLE puntuaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    beatmap_id INT NOT NULL,
    score INT NOT NULL,
    combo_maximo INT NOT NULL,
    precision_pct DECIMAL(5,2) NOT NULL, -- Ej: 98.50%
    rango_letra ENUM('SS', 'S', 'A', 'B', 'C', 'D') NOT NULL,
    fecha_jugada DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (beatmap_id) REFERENCES beatmaps(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==========================================
-- INSERCIÓN DE REGISTROS DE PRUEBA (Mínimo 10)
-- ==========================================

-- Insertar Roles (2 registros)
INSERT INTO roles (nombre_rol) VALUES 
('Administrador'), 
('Jugador');

-- Insertar Usuarios (4 registros)
-- Nota: Las contraseñas reales simuladas aquí serían 'admin123' y 'jugador123'. 
-- En un entorno real, DEBEN generarse con password_hash() en PHP. Aquí se ponen hashes simulados para probar el login después.
INSERT INTO usuarios (username, email, password_hash, rol_id) VALUES 
('peppy', 'peppy@osu.ppy.sh', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1), -- Admin
('mrekk', 'mrekk@jugador.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2), -- Jugador
('Cookiezi', 'shigetora@jugador.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2), -- Jugador
('WhiteCat', 'whitecat@jugador.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2); -- Jugador

-- Insertar Beatmaps (4 registros)
INSERT INTO beatmaps (titulo, artista, dificultad, creador_id) VALUES 
('Blue Zenith', 'xi', 7.92, 1),
('Everything Will Freeze', 'UNDEAD CORPORATION', 8.04, 1),
('Triumph & Regret', 'typeMARS', 4.56, 1),
('No Title', 'Reol', 5.23, 1);

-- Insertar Puntuaciones (6 registros)
INSERT INTO puntuaciones (usuario_id, beatmap_id, score, combo_maximo, precision_pct, rango_letra) VALUES 
(2, 1, 15430210, 2400, 99.10, 'S'), -- mrekk juega Blue Zenith
(3, 1, 14900000, 2350, 99.80, 'S'), -- Cookiezi juega Blue Zenith (727 lol)
(2, 2, 21040500, 3100, 98.45, 'A'), -- mrekk juega Everything Will Freeze
(4, 4, 8500400, 1200, 100.00, 'SS'), -- WhiteCat juega No Title
(3, 3, 4200100, 800, 95.00, 'B'), -- Cookiezi juega Triumph & Regret
(4, 1, 13000000, 1500, 94.20, 'C'); -- WhiteCat juega Blue Zenith