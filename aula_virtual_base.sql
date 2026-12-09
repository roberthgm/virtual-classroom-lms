-- SQL EXPORT PARA NUEVA BASE DE DATOS AULA VIRTUAL
-- Estructura base sin datos de usuarios (solo administrador)
-- Generado: 2025-08-12 20:13:00

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- ========================================
-- ESTRUCTURA BASE DEL SISTEMA
-- ========================================

-- TABLA: roles
CREATE TABLE `roles` (
  `rol_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`rol_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`rol_id`, `nombre`, `descripcion`, `estado`, `fecha_creacion`) VALUES
(1, "Administrador", "Acceso completo al sistema", 1, "2024-01-01 00:00:00"),
(2, "Director", "Gestión académica y administrativa", 1, "2024-01-01 00:00:00"),
(3, "Docente", "Gestión de cursos y calificaciones", 1, "2024-01-01 00:00:00"),
(4, "Estudiante", "Acceso a materiales y calificaciones", 1, "2024-01-01 00:00:00"),
(5, "Psicologo", "Gestión psicológica de estudiantes", 1, "2024-01-01 00:00:00");

-- TABLA: grados
CREATE TABLE `grados` (
  `grado_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`grado_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `grados` (`grado_id`, `nombre`, `descripcion`, `estado`, `fecha_creacion`) VALUES
(1, "Primero", "Primer grado de primaria", 1, "2024-01-01 00:00:00"),
(2, "Segundo", "Segundo grado de primaria", 1, "2024-01-01 00:00:00"),
(3, "Tercero", "Tercer grado de primaria", 1, "2024-01-01 00:00:00"),
(4, "Cuarto", "Cuarto grado de primaria", 1, "2024-01-01 00:00:00"),
(5, "Quinto", "Quinto grado de primaria", 1, "2024-01-01 00:00:00"),
(6, "Sexto", "Sexto grado de primaria", 1, "2024-01-01 00:00:00");

-- TABLA: secciones
CREATE TABLE `secciones` (
  `seccion_id` int(11) NOT NULL AUTO_INCREMENT,
  `grado_id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `capacidad_maxima` int(11) DEFAULT 30,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`seccion_id`),
  KEY `grado_id` (`grado_id`),
  CONSTRAINT `secciones_ibfk_1` FOREIGN KEY (`grado_id`) REFERENCES `grados` (`grado_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `secciones` (`seccion_id`, `grado_id`, `nombre`, `capacidad_maxima`, `estado`, `fecha_creacion`) VALUES
(1, 1, "A", 30, 1, "2024-01-01 00:00:00"),
(2, 1, "B", 30, 1, "2024-01-01 00:00:00"),
(3, 2, "A", 30, 1, "2024-01-01 00:00:00"),
(4, 2, "B", 30, 1, "2024-01-01 00:00:00"),
(5, 3, "A", 30, 1, "2024-01-01 00:00:00"),
(6, 3, "B", 30, 1, "2024-01-01 00:00:00"),
(7, 4, "A", 30, 1, "2024-01-01 00:00:00"),
(8, 4, "B", 30, 1, "2024-01-01 00:00:00"),
(9, 5, "A", 30, 1, "2024-01-01 00:00:00"),
(10, 5, "B", 30, 1, "2024-01-01 00:00:00"),
(11, 6, "A", 30, 1, "2024-01-01 00:00:00"),
(12, 6, "B", 30, 1, "2024-01-01 00:00:00");

-- TABLA: cursos
CREATE TABLE `cursos` (
  `curso_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`curso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cursos` (`curso_id`, `nombre`, `descripcion`, `estado`, `fecha_creacion`) VALUES
(1, "Matemáticas", "Curso de matemáticas básicas", 1, "2024-01-01 00:00:00"),
(2, "Comunicación", "Lenguaje y comunicación", 1, "2024-01-01 00:00:00"),
(3, "Ciencia y Tecnología", "Ciencias naturales y tecnología", 1, "2024-01-01 00:00:00"),
(4, "Personal Social", "Historia, geografía y ciudadanía", 1, "2024-01-01 00:00:00"),
(5, "Arte y Cultura", "Educación artística y cultural", 1, "2024-01-01 00:00:00"),
(6, "Educación Física", "Actividad física y deportes", 1, "2024-01-01 00:00:00"),
(7, "Educación Religiosa", "Formación en valores religiosos", 1, "2024-01-01 00:00:00"),
(8, "Inglés", "Idioma inglés como segunda lengua", 1, "2024-01-01 00:00:00"),
(9, "Tutoría", "Orientación y tutoría estudiantil", 1, "2024-01-01 00:00:00"),
(10, "Computación", "Tecnologías de información", 1, "2024-01-01 00:00:00");

-- TABLA: usuarios (solo administrador)
CREATE TABLE `usuarios` (
  `usuario_id` int(11) NOT NULL AUTO_INCREMENT,
  `dni` varchar(8) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `salt` varchar(50) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `rol_id` int(11) NOT NULL,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  `ultimo_acceso` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`usuario_id`),
  UNIQUE KEY `dni` (`dni`),
  KEY `rol_id` (`rol_id`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`rol_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Administrador por defecto (usuario: 12345678, contraseña: admin123)
INSERT INTO `usuarios` (`usuario_id`, `dni`, `nombres`, `apellidos`, `correo`, `telefono`, `direccion`, `password_hash`, `salt`, `rol_id`, `estado`, `fecha_creacion`, `ultimo_acceso`) VALUES
(1, "12345678", "Administrador", "Sistema", "admin@colegio.edu.pe", NULL, NULL, "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi", "randomsalt123", 1, 1, "2024-01-01 00:00:00", NULL);

-- TABLA: horarios
CREATE TABLE `horarios` (
  `horario_id` int(11) NOT NULL AUTO_INCREMENT,
  `seccion_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `dia_semana` enum("Lunes","Martes","Miercoles","Jueves","Viernes","Sabado") NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`horario_id`),
  KEY `seccion_id` (`seccion_id`),
  KEY `curso_id` (`curso_id`),
  CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`seccion_id`),
  CONSTRAINT `horarios_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`curso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Horarios básicos de ejemplo
INSERT INTO `horarios` (`seccion_id`, `curso_id`, `dia_semana`, `hora_inicio`, `hora_fin`, `estado`) VALUES
(1, 1, "Lunes", "08:00:00", "09:30:00", 1),
(1, 2, "Lunes", "09:30:00", "11:00:00", 1),
(1, 3, "Martes", "08:00:00", "09:30:00", 1),
(2, 1, "Lunes", "08:00:00", "09:30:00", 1),
(2, 2, "Martes", "08:00:00", "09:30:00", 1);

-- ========================================
-- TABLAS VACÍAS (SOLO ESTRUCTURA)
-- ========================================

-- TABLA: estudiantes (estructura sin datos)
CREATE TABLE `estudiantes` (
  `estudiante_id` int(11) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `genero` enum("M","F") DEFAULT NULL,
  `seccion_id` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`estudiante_id`),
  KEY `seccion_id` (`seccion_id`),
  CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  CONSTRAINT `estudiantes_ibfk_2` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`seccion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA: apoderados (estructura sin datos)
CREATE TABLE `apoderados` (
  `apoderado_id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `padre_nombres` varchar(100) DEFAULT NULL,
  `padre_apellidos` varchar(100) DEFAULT NULL,
  `padre_dni` varchar(8) DEFAULT NULL,
  `padre_telefono` varchar(15) DEFAULT NULL,
  `padre_correo` varchar(100) DEFAULT NULL,
  `madre_nombres` varchar(100) DEFAULT NULL,
  `madre_apellidos` varchar(100) DEFAULT NULL,
  `madre_dni` varchar(8) DEFAULT NULL,
  `madre_telefono` varchar(15) DEFAULT NULL,
  `madre_correo` varchar(100) DEFAULT NULL,
  `apoderado_nombres` varchar(100) DEFAULT NULL,
  `apoderado_apellidos` varchar(100) DEFAULT NULL,
  `apoderado_dni` varchar(8) DEFAULT NULL,
  `apoderado_telefono` varchar(15) DEFAULT NULL,
  `apoderado_correo` varchar(100) DEFAULT NULL,
  `apoderado_parentesco` enum("Padre","Madre","Abuelo","Abuela","Tio","Tia","Hermano","Hermana","Tutor Legal","Otro") DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`apoderado_id`),
  KEY `estudiante_id` (`estudiante_id`),
  CONSTRAINT `apoderados_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA: asignacion_docente_curso (estructura sin datos)
CREATE TABLE `asignacion_docente_curso` (
  `asignacion_id` int(11) NOT NULL AUTO_INCREMENT,
  `docente_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`asignacion_id`),
  KEY `docente_id` (`docente_id`),
  KEY `curso_id` (`curso_id`),
  CONSTRAINT `asignacion_docente_curso_ibfk_1` FOREIGN KEY (`docente_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  CONSTRAINT `asignacion_docente_curso_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`curso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA: calificaciones (estructura sin datos)
CREATE TABLE `calificaciones` (
  `calificacion_id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `tipo_evaluacion` enum("Practica","Examen","Trabajo","Participacion") NOT NULL,
  `nota` decimal(4,2) NOT NULL,
  `fecha_evaluacion` date NOT NULL,
  `observaciones` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`calificacion_id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `curso_id` (`curso_id`),
  CONSTRAINT `calificaciones_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  CONSTRAINT `calificaciones_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`curso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA: asistencia (estructura sin datos)
CREATE TABLE `asistencia` (
  `asistencia_id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `estado` enum("Presente","Tardanza","Falta","Justificado") NOT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`asistencia_id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `curso_id` (`curso_id`),
  CONSTRAINT `asistencia_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  CONSTRAINT `asistencia_ibfk_2` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`curso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA: materiales (estructura sin datos)
CREATE TABLE `materiales` (
  `material_id` int(11) NOT NULL AUTO_INCREMENT,
  `docente_id` int(11) NOT NULL,
  `horario_id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `tipo_archivo` enum("PDF","Video","Enlace","Imagen","Otro") NOT NULL,
  `url_archivo` varchar(500) DEFAULT NULL,
  `tamaño_archivo` int(11) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`material_id`),
  KEY `docente_id` (`docente_id`),
  KEY `horario_id` (`horario_id`),
  CONSTRAINT `materiales_ibfk_1` FOREIGN KEY (`docente_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  CONSTRAINT `materiales_ibfk_2` FOREIGN KEY (`horario_id`) REFERENCES `horarios` (`horario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

-- ========================================
-- CONFIGURACION COMPLETADA
-- Base de datos lista para importar
-- ========================================