create database proyecto_CN;
use proyecto_CN;

CREATE TABLE persona(
    persona_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido_paterno VARCHAR(100) NOT NULL,
    apellido_materno VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
	
CREATE TABLE usuario (
    usuario_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    persona_id INT UNSIGNED NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    imagen VARCHAR(255) NULL,
    tema ENUM('light','dark') DEFAULT 'light',
    rol ENUM('admin','alumno') NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_usuario_persona
        FOREIGN KEY (persona_id) REFERENCES persona(persona_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE profesor (
    profesor_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    persona_id INT UNSIGNED NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    especialidad VARCHAR(150),
    activo TINYINT(1) DEFAULT 1,

    CONSTRAINT fk_profesor_persona
        FOREIGN KEY (persona_id) REFERENCES persona(persona_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE curso (
    curso_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    profesor_id INT UNSIGNED NOT NULL,
    imagen VARCHAR(255),
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_curso_profesor
        FOREIGN KEY (profesor_id) REFERENCES profesor(profesor_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE leccion (
    leccion_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    curso_id INT UNSIGNED NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    url_video VARCHAR(500) NOT NULL,
    orden INT UNSIGNED NOT NULL,
    duracion_segundos INT UNSIGNED,
    activo TINYINT(1) DEFAULT 1,

    CONSTRAINT fk_leccion_curso
        FOREIGN KEY (curso_id) REFERENCES curso(curso_id)
        ON DELETE CASCADE,

    CONSTRAINT uq_curso_orden UNIQUE (curso_id, orden)
) ENGINE=InnoDB;

CREATE TABLE inscripcion (
    inscripcion_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    curso_id INT UNSIGNED NOT NULL,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progreso DECIMAL(5,2) DEFAULT 0,

    CONSTRAINT fk_ins_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuario(usuario_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_ins_curso
        FOREIGN KEY (curso_id) REFERENCES curso(curso_id)
        ON DELETE CASCADE,

    CONSTRAINT uq_usuario_curso UNIQUE (usuario_id, curso_id)
) ENGINE=InnoDB;

CREATE TABLE progreso_leccion (
    progreso_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    leccion_id INT UNSIGNED NOT NULL,
    segundos_vistos INT UNSIGNED DEFAULT 0,
    completado TINYINT(1) DEFAULT 0,
    ultima_visualizacion TIMESTAMP NULL,

    CONSTRAINT fk_prog_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuario(usuario_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_prog_leccion
        FOREIGN KEY (leccion_id) REFERENCES leccion(leccion_id)
        ON DELETE CASCADE,

    CONSTRAINT uq_usuario_leccion UNIQUE (usuario_id, leccion_id)
) ENGINE=InnoDB;

CREATE TABLE calificacion (
    calificacion_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    curso_id INT UNSIGNED NOT NULL,
    estrellas TINYINT UNSIGNED NOT NULL CHECK (estrellas BETWEEN 1 AND 5),
    comentario TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_cal_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuario(usuario_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_cal_curso
        FOREIGN KEY (curso_id) REFERENCES curso(curso_id)
        ON DELETE CASCADE,

    CONSTRAINT uq_usuario_curso_cal UNIQUE (usuario_id, curso_id)
) ENGINE=InnoDB;

CREATE TABLE certificado (
    certificado_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    curso_id INT UNSIGNED NOT NULL,
    url_archivo VARCHAR(255) NOT NULL,
    fecha_generacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_cert_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuario(usuario_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_cert_curso
        FOREIGN KEY (curso_id) REFERENCES curso(curso_id)
        ON DELETE CASCADE,

    CONSTRAINT uq_cert UNIQUE (usuario_id, curso_id)
) ENGINE=InnoDB;

CREATE INDEX idx_usuario_persona ON usuario(persona_id);
CREATE INDEX idx_profesor_persona ON profesor(persona_id);

ALTER TABLE usuario ADD api_token VARCHAR(80) NULL;

INSERT INTO persona (nombre, apellido_paterno, apellido_materno)
VALUES ('Juan', 'Perez', 'Lopez');

INSERT INTO profesor (persona_id, correo, especialidad)
VALUES (LAST_INSERT_ID(), 'juan@test.com', 'Programación');

INSERT INTO curso (nombre, descripcion, profesor_id, activo)
VALUES 
('Curso de PHP', 'Aprende PHP desde cero', 2, 1),
('Curso de JavaScript', 'JS moderno', 2, 1);

INSERT INTO leccion (curso_id, titulo, url_video, orden, duracion_segundos) VALUES
(3, '¿Qué es PHP?', 'video/php/Que_es_PHP.mp4', 1, 300),
(3, 'PHP en la vida real', 'video/php/PHP_en_la_vida_real.mp4', 2, 420),
(3, 'Primer script en PHP', 'video/php/Primer_script_en_PHP.mp4', 3, 600),
(3, 'Variables en PHP', 'video/php/Variables_en_PHP.mp4', 4, 480),
(3, 'Recibir datos', 'video/php/Recibir_datos.mp4', 5, 550),
(3, 'Condiciones', 'video/php/Condiciones.mp4', 6, 700);

SELECT * FROM inscripcion;