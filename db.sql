CREATE DATABASE IF NOT EXISTS empleocerca
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE empleocerca;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    nombre_empresa VARCHAR(150) NULL,
    correo VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('empresa', 'candidato') NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuarios_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS areas (
    id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    UNIQUE KEY uq_areas_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS modalidades (
    id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL,
    UNIQUE KEY uq_modalidades_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vacantes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    area_id SMALLINT UNSIGNED NOT NULL,
    modalidad_id TINYINT UNSIGNED NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    activa TINYINT(1) NOT NULL DEFAULT 1,
    creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_vacantes_empresa (empresa_id),
    KEY idx_vacantes_area (area_id),
    KEY idx_vacantes_modalidad (modalidad_id),
    KEY idx_vacantes_activa (activa),
    CONSTRAINT fk_vacantes_empresa FOREIGN KEY (empresa_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_vacantes_area FOREIGN KEY (area_id) REFERENCES areas(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_vacantes_modalidad FOREIGN KEY (modalidad_id) REFERENCES modalidades(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS postulaciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vacante_id INT UNSIGNED NOT NULL,
    candidato_id INT UNSIGNED NOT NULL,
    cv_nombre VARCHAR(255) NOT NULL,
    cv_ruta VARCHAR(255) NOT NULL,
    estado ENUM('pendiente', 'revisada', 'aceptada', 'rechazada') NOT NULL DEFAULT 'pendiente',
    creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_postulacion_unica (vacante_id, candidato_id),
    KEY idx_postulaciones_candidato (candidato_id),
    KEY idx_postulaciones_estado (estado),
    CONSTRAINT fk_postulaciones_vacante FOREIGN KEY (vacante_id) REFERENCES vacantes(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_postulaciones_candidato FOREIGN KEY (candidato_id) REFERENCES usuarios(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO areas (nombre) VALUES
    ('Desarrollo web'),
    ('Soporte técnico'),
    ('Redes'),
    ('Bases de datos'),
    ('Administración');

INSERT IGNORE INTO modalidades (nombre) VALUES
    ('Presencial'),
    ('Remoto'),
    ('Híbrido');

