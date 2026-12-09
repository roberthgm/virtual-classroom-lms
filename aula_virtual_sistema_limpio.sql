-- =============================================
-- SISTEMA AULA VIRTUAL - BASE DATOS LIMPIA
-- =============================================
-- Generado: 2025-08-12
-- Sin datos de usuarios (solo administrador)
-- Orden correcto para importación sin errores
-- =============================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

-- =============================================
-- 1. TABLAS BASE (SIN DEPENDENCIAS)
-- =============================================

-- Tabla: roles
CREATE TABLE `roles` (
  `rol_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`rol_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`rol_id`, `nombre`, `descripcion`, `estado`, `fecha_creacion`) VALUES
(1, 'ADMINISTRADOR', 'Acceso total al sistema', 1, '2025-07-15 01:44:36'),
(2, 'DIRECTOR', 'Acceso a reportes y gestión académica', 1, '2025-07-15 01:44:36'),
(3, 'DOCENTE', 'Acceso a gestión de cursos y calificaciones', 1, '2025-07-15 01:44:36'),
(4, 'ESTUDIANTE', 'Acceso a ver sus calificaciones y tareas', 1, '2025-07-15 01:44:36'),
(5, 'AUXILIAR', 'Acceso limitado a funciones de apoyo', 1, '2025-07-15 01:44:36'),
(6, 'SECRETARIA', 'Acceso a gestión administrativa', 1, '2025-07-15 01:44:36'),
(7, 'PSICÓLOGO', 'Acceso a sesiones psicológicas y evaluaciones', 1, '2025-07-15 05:46:54');

-- Tabla: grados
CREATE TABLE `grados` (
  `grado_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `nivel_educativo` varchar(50) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`grado_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `grados` (`grado_id`, `nombre`, `nivel_educativo`, `estado`) VALUES
(1, 'Primero', 'Secundaria', 1),
(2, 'Segundo', 'Secundaria', 1),
(3, 'Tercero', 'Secundaria', 1),
(4, 'Cuarto', 'Secundaria', 1),
(5, 'Quinto', 'Secundaria', 1);

-- Tabla: cursos
CREATE TABLE `cursos` (
  `curso_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `horas_semanales` int(11) DEFAULT 2,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`curso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cursos` (`curso_id`, `nombre`, `descripcion`, `horas_semanales`, `estado`) VALUES
(1, 'Matemáticas', 'Curso de matemáticas', 6, 1),
(2, 'Comunicación', 'Curso de comunicación integral', 5, 1),
(3, 'Ciencia y tecnología', 'Ciencias naturales y tecnología', 4, 1),
(4, 'Ciencias sociales', 'Historia, geografía y economía', 3, 1),
(5, 'Religión', 'Educación religiosa', 2, 1),
(6, 'Educación física', 'Actividad física y deportes', 2, 1),
(7, 'Educación por el trabajo', 'Talleres productivos', 3, 1),
(8, 'Inglés', 'Idioma extranjero inglés', 3, 1),
(9, 'Arte y cultura', 'Arte, música y danza', 2, 1),
(10, 'DPCC', 'Desarrollo Personal, Ciudadanía y Cívica', 2, 1);

-- Tabla: aulas
CREATE TABLE `aulas` (
  `aula_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `tipo` enum('REGULAR','CONSULTA_PSICOLOGICA','LABORATORIO','AUDITORIO') DEFAULT 'REGULAR',
  `capacidad` int(11) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`aula_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: tipos_tarea
CREATE TABLE `tipos_tarea` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `permite_preguntas` tinyint(1) DEFAULT 0,
  `permite_archivos` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 2. TABLAS DEPENDIENTES DE GRADOS
-- =============================================

-- Tabla: secciones
CREATE TABLE `secciones` (
  `seccion_id` int(11) NOT NULL AUTO_INCREMENT,
  `grado_id` int(11) NOT NULL,
  `nombre` varchar(10) NOT NULL,
  `capacidad_maxima` int(11) DEFAULT 30,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`seccion_id`),
  KEY `grado_id` (`grado_id`),
  CONSTRAINT `secciones_ibfk_1` FOREIGN KEY (`grado_id`) REFERENCES `grados` (`grado_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: cursosgrados
CREATE TABLE `cursosgrados` (
  `curso_grado_id` int(11) NOT NULL AUTO_INCREMENT,
  `curso_id` int(11) NOT NULL,
  `grado_id` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`curso_grado_id`),
  UNIQUE KEY `curso_id` (`curso_id`,`grado_id`),
  KEY `grado_id` (`grado_id`),
  CONSTRAINT `cursosgrados_ibfk_1` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`curso_id`),
  CONSTRAINT `cursosgrados_ibfk_2` FOREIGN KEY (`grado_id`) REFERENCES `grados` (`grado_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 3. TABLA USUARIOS (DEPENDE DE ROLES)
-- =============================================

-- Tabla: usuarios (solo administrador)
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
  `rol_id` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `ultimo_acceso` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`usuario_id`),
  UNIQUE KEY `dni` (`dni`),
  KEY `rol_id` (`rol_id`),
  KEY `idx_usuarios_dni` (`dni`),
  KEY `idx_usuarios_correo` (`correo`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`rol_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Solo administrador
INSERT INTO `usuarios` (`usuario_id`, `dni`, `nombres`, `apellidos`, `correo`, `telefono`, `direccion`, `password_hash`, `salt`, `rol_id`, `estado`, `fecha_creacion`, `ultimo_acceso`) VALUES
(1, '12345678', 'Administrador', 'del Sistema', 'admin@escuela.edu.pe', NULL, NULL, '$2y$10$A4L5bzPT/v3ZAkYHN5Is8OKOkTJwt/4yWqxeOX1GU.LGtelvkpisG', 'random_salt_here', 1, 1, '2025-07-15 01:44:45', NULL);

-- =============================================
-- 4. TABLAS DEPENDIENTES DE USUARIOS
-- =============================================

-- Tabla: estudiantes (estructura vacía)
CREATE TABLE `estudiantes` (
  `estudiante_id` int(11) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `genero` char(1) DEFAULT NULL,
  `seccion_id` int(11) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`estudiante_id`),
  KEY `idx_estudiantes_seccion` (`seccion_id`),
  CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  CONSTRAINT `estudiantes_ibfk_2` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`seccion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: apoderados (nueva estructura con padre, madre, apoderado separados)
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
  `apoderado_parentesco` enum('Padre','Madre','Abuelo','Abuela','Tio','Tia','Hermano','Hermana','Tutor Legal','Otro') DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`apoderado_id`),
  KEY `estudiante_id` (`estudiante_id`),
  CONSTRAINT `apoderados_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: docentes (estructura vacía)
CREATE TABLE `docentes` (
  `docente_id` int(11) NOT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `condicion_laboral` enum('NOMBRADO','CONTRATADO','DESIGNADO') NOT NULL,
  `horas_semanales` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`docente_id`),
  CONSTRAINT `docentes_ibfk_1` FOREIGN KEY (`docente_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: psicologos (estructura vacía)
CREATE TABLE `psicologos` (
  `psicologo_id` int(11) NOT NULL,
  `numero_colegiatura` varchar(50) DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`psicologo_id`),
  CONSTRAINT `psicologos_ibfk_1` FOREIGN KEY (`psicologo_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 5. TABLAS DEPENDIENTES DE CURSOSGRADOS
-- =============================================

-- Tabla: horarios
CREATE TABLE `horarios` (
  `horario_id` int(11) NOT NULL AUTO_INCREMENT,
  `seccion_id` int(11) NOT NULL,
  `curso_grado_id` int(11) NOT NULL,
  `docente_id` int(11) DEFAULT NULL,
  `aula_id` int(11) DEFAULT NULL,
  `dia_semana` enum('LUNES','MARTES','MIÉRCOLES','JUEVES','VIERNES','SÁBADO') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`horario_id`),
  KEY `seccion_id` (`seccion_id`),
  KEY `curso_grado_id` (`curso_grado_id`),
  KEY `docente_id` (`docente_id`),
  KEY `aula_id` (`aula_id`),
  CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`seccion_id`),
  CONSTRAINT `horarios_ibfk_2` FOREIGN KEY (`curso_grado_id`) REFERENCES `cursosgrados` (`curso_grado_id`),
  CONSTRAINT `horarios_ibfk_3` FOREIGN KEY (`docente_id`) REFERENCES `docentes` (`docente_id`),
  CONSTRAINT `horarios_ibfk_4` FOREIGN KEY (`aula_id`) REFERENCES `aulas` (`aula_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: tareas (estructura vacía)
CREATE TABLE `tareas` (
  `tarea_id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `curso_grado_id` int(11) NOT NULL,
  `fecha_asignacion` datetime NOT NULL,
  `fecha_entrega` datetime NOT NULL,
  `tipo_evaluacion` enum('TAREA','EXAMEN') NOT NULL,
  `puntaje_maximo` int(11) DEFAULT 20,
  `estado` tinyint(1) DEFAULT 1,
  `creado_por` int(11) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `tipo_tarea_id` int(11) DEFAULT NULL,
  `permite_multiples_archivos` tinyint(1) DEFAULT 1,
  `instrucciones_especiales` text DEFAULT NULL,
  `puntaje_preguntas` decimal(5,2) DEFAULT 0.00,
  `puntaje_archivos` decimal(5,2) DEFAULT 20.00,
  PRIMARY KEY (`tarea_id`),
  KEY `curso_grado_id` (`curso_grado_id`),
  KEY `creado_por` (`creado_por`),
  KEY `tipo_tarea_id` (`tipo_tarea_id`),
  CONSTRAINT `tareas_ibfk_1` FOREIGN KEY (`curso_grado_id`) REFERENCES `cursosgrados` (`curso_grado_id`),
  CONSTRAINT `tareas_ibfk_2` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`usuario_id`),
  CONSTRAINT `tareas_ibfk_3` FOREIGN KEY (`tipo_tarea_id`) REFERENCES `tipos_tarea` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: calificaciones (estructura vacía)
CREATE TABLE `calificaciones` (
  `calificacion_id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `curso_grado_id` int(11) NOT NULL,
  `tipo_evaluacion` varchar(50) NOT NULL,
  `nota` decimal(5,2) NOT NULL,
  `fecha_evaluacion` date NOT NULL,
  `observaciones` text DEFAULT NULL,
  `registrado_por` int(11) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`calificacion_id`),
  KEY `curso_grado_id` (`curso_grado_id`),
  KEY `registrado_por` (`registrado_por`),
  KEY `idx_calificaciones_estudiante_curso` (`estudiante_id`,`curso_grado_id`),
  CONSTRAINT `calificaciones_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`),
  CONSTRAINT `calificaciones_ibfk_2` FOREIGN KEY (`curso_grado_id`) REFERENCES `cursosgrados` (`curso_grado_id`),
  CONSTRAINT `calificaciones_ibfk_3` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: asistencia (estructura vacía)
CREATE TABLE `asistencia` (
  `asistencia_id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `curso_grado_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `estado` enum('ASISTIO','TARDANZA','FALTA','JUSTIFICADO') NOT NULL,
  `observaciones` text DEFAULT NULL,
  `registrado_por` int(11) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`asistencia_id`),
  KEY `curso_grado_id` (`curso_grado_id`),
  KEY `registrado_por` (`registrado_por`),
  KEY `idx_asistencia_estudiante_fecha` (`estudiante_id`,`fecha`),
  CONSTRAINT `asistencia_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`),
  CONSTRAINT `asistencia_ibfk_2` FOREIGN KEY (`curso_grado_id`) REFERENCES `cursosgrados` (`curso_grado_id`),
  CONSTRAINT `asistencia_ibfk_3` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 6. TABLAS DEPENDIENTES DE TAREAS
-- =============================================

-- Tabla: entregastareas (estructura vacía)
CREATE TABLE `entregastareas` (
  `entrega_id` int(11) NOT NULL AUTO_INCREMENT,
  `tarea_id` int(11) NOT NULL,
  `estudiante_id` int(11) NOT NULL,
  `url_archivo` varchar(512) DEFAULT NULL,
  `comentario` text DEFAULT NULL,
  `fecha_entrega` timestamp NOT NULL DEFAULT current_timestamp(),
  `calificacion` decimal(5,2) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `estado` enum('ENTREGADO','CALIFICADO','DEVUELTO') DEFAULT 'ENTREGADO',
  PRIMARY KEY (`entrega_id`),
  KEY `tarea_id` (`tarea_id`),
  KEY `estudiante_id` (`estudiante_id`),
  CONSTRAINT `entregastareas_ibfk_1` FOREIGN KEY (`tarea_id`) REFERENCES `tareas` (`tarea_id`) ON DELETE CASCADE,
  CONSTRAINT `entregastareas_ibfk_2` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: archivos_tarea (estructura vacía)
CREATE TABLE `archivos_tarea` (
  `archivo_id` int(11) NOT NULL AUTO_INCREMENT,
  `tarea_id` int(11) NOT NULL,
  `nombre_original` varchar(255) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta_archivo` varchar(500) NOT NULL,
  `tipo_archivo` varchar(100) NOT NULL,
  `tamano_archivo` bigint(20) DEFAULT 0,
  `descripcion` text DEFAULT NULL,
  `subido_por` int(11) NOT NULL,
  `fecha_subida` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`archivo_id`),
  KEY `subido_por` (`subido_por`),
  KEY `idx_tarea` (`tarea_id`),
  CONSTRAINT `archivos_tarea_ibfk_1` FOREIGN KEY (`tarea_id`) REFERENCES `tareas` (`tarea_id`) ON DELETE CASCADE,
  CONSTRAINT `archivos_tarea_ibfk_2` FOREIGN KEY (`subido_por`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 7. TABLAS AUXILIARES Y DE CONFIGURACIÓN
-- =============================================

-- Tabla: materiales
CREATE TABLE `materiales` (
  `material_id` int(11) NOT NULL AUTO_INCREMENT,
  `horario_id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `tipo_archivo` enum('PDF','Video','Enlace','Imagen','Documento','Otro') NOT NULL,
  `url_archivo` varchar(500) DEFAULT NULL,
  `tamaño_archivo` int(11) DEFAULT NULL,
  `subido_por` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`material_id`),
  KEY `horario_id` (`horario_id`),
  KEY `subido_por` (`subido_por`),
  CONSTRAINT `materiales_ibfk_1` FOREIGN KEY (`horario_id`) REFERENCES `horarios` (`horario_id`),
  CONSTRAINT `materiales_ibfk_2` FOREIGN KEY (`subido_por`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: logs
CREATE TABLE `logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `tabla_afectada` varchar(50) DEFAULT NULL,
  `registro_afectado` int(11) DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `idx_logs_fecha` (`fecha_hora`),
  CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: reportes (estructura vacía)
CREATE TABLE `reportes` (
  `reporte_id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `docente_id` int(11) NOT NULL,
  `tipo_reporte` enum('DISCIPLINARIO','ACADEMICO','PSICOLOGICO','OTRO') NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_incidente` date NOT NULL,
  `estado` enum('ABIERTO','EN_PROCESO','RESUELTO','CERRADO') DEFAULT 'ABIERTO',
  `respuesta` text DEFAULT NULL,
  `fecha_respuesta` datetime DEFAULT NULL,
  `respondido_por` int(11) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`reporte_id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `docente_id` (`docente_id`),
  KEY `respondido_por` (`respondido_por`),
  KEY `idx_reportes_estado` (`estado`),
  CONSTRAINT `reportes_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`),
  CONSTRAINT `reportes_ibfk_2` FOREIGN KEY (`docente_id`) REFERENCES `docentes` (`docente_id`),
  CONSTRAINT `reportes_ibfk_3` FOREIGN KEY (`respondido_por`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- 8. TRIGGERS DE VALIDACIÓN
-- =============================================

DELIMITER //

-- Trigger para validar calificaciones
CREATE TRIGGER `before_calificacion_insert` 
BEFORE INSERT ON `calificaciones` 
FOR EACH ROW 
BEGIN
    IF NEW.nota < 0 OR NEW.nota > 20 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'La calificación debe estar entre 0 y 20';
    END IF;
END//

-- Trigger para logging de usuarios
CREATE TRIGGER `after_usuario_insert` 
AFTER INSERT ON `usuarios` 
FOR EACH ROW 
BEGIN
    INSERT INTO logs (usuario_id, accion, tabla_afectada, registro_afectado, ip_origen)
    VALUES (NEW.usuario_id, 'CREACIÓN DE USUARIO', 'usuarios', NEW.usuario_id, 'SISTEMA');
END//

-- Trigger para logging de login
CREATE TRIGGER `after_usuario_login` 
AFTER UPDATE ON `usuarios` 
FOR EACH ROW 
BEGIN
    IF OLD.ultimo_acceso <> NEW.ultimo_acceso OR (OLD.ultimo_acceso IS NULL AND NEW.ultimo_acceso IS NOT NULL) THEN
        INSERT INTO logs (usuario_id, accion, tabla_afectada, registro_afectado, ip_origen)
        VALUES (NEW.usuario_id, 'INICIO DE SESIÓN', 'usuarios', NEW.usuario_id, 'SISTEMA');
    END IF;
END//

DELIMITER ;

-- =============================================
-- FINALIZACIÓN
-- =============================================

SET foreign_key_checks = 1;
COMMIT;

-- =============================================
-- RESUMEN DE LA BASE DE DATOS LIMPIA
-- =============================================
-- ✅ Estructura completa del sistema
-- ✅ Solo usuario administrador (DNI: 12345678)
-- ✅ Tablas ordenadas para importación sin errores
-- ✅ Nueva estructura de apoderados (padre/madre/apoderado)
-- ✅ Triggers de validación incluidos
-- ✅ Todas las llaves foráneas correctas
-- ❌ Sin datos de usuarios (docentes/estudiantes)
-- ❌ Sin datos académicos (calificaciones/asistencia)
-- ❌ Sin aulas asignadas
-- =============================================