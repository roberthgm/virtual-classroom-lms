SET FOREIGN_KEY_CHECKS = 0;
CREATE TABLE IF NOT EXISTS `archivos_entrega_estudiante` (
  `archivo_entrega_id` int(11) NOT NULL AUTO_INCREMENT,
  `entrega_id` int(11) NOT NULL,
  `nombre_original` varchar(255) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta_archivo` varchar(500) NOT NULL,
  `tipo_archivo` varchar(100) NOT NULL,
  `tamano_archivo` bigint(20) DEFAULT 0,
  `es_imagen` tinyint(1) DEFAULT 0,
  `descripcion` text DEFAULT NULL,
  `fecha_subida` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`archivo_entrega_id`),
  KEY `idx_entrega` (`entrega_id`),
  CONSTRAINT `archivos_entrega_estudiante_ibfk_1` FOREIGN KEY (`entrega_id`) REFERENCES `entregastareas` (`entrega_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.archivos_entrega_estudiante: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.archivos_pdf_sistema
CREATE TABLE IF NOT EXISTS `archivos_pdf_sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tarea_id` int(11) DEFAULT NULL,
  `nombre_original` varchar(255) DEFAULT NULL,
  `nombre_archivo` varchar(255) DEFAULT NULL,
  `ruta` varchar(500) DEFAULT NULL,
  `tamaño` int(11) DEFAULT NULL,
  `tipo_mime` varchar(50) DEFAULT NULL,
  `fecha_subida` timestamp NULL DEFAULT current_timestamp(),
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre_archivo` (`nombre_archivo`),
  KEY `idx_tarea_id` (`tarea_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bpuma_userMysql16.archivos_pdf_sistema: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.archivos_tarea
CREATE TABLE IF NOT EXISTS `archivos_tarea` (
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.archivos_tarea: ~3 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.asignaciondocente
CREATE TABLE IF NOT EXISTS `asignaciondocente` (
  `asignacion_id` int(11) NOT NULL AUTO_INCREMENT,
  `docente_id` int(11) NOT NULL,
  `curso_grado_id` int(11) NOT NULL,
  `seccion_id` int(11) NOT NULL,
  `anio_escolar` year(4) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`asignacion_id`),
  KEY `docente_id` (`docente_id`),
  KEY `curso_grado_id` (`curso_grado_id`),
  KEY `seccion_id` (`seccion_id`),
  CONSTRAINT `asignaciondocente_ibfk_1` FOREIGN KEY (`docente_id`) REFERENCES `docentes` (`docente_id`),
  CONSTRAINT `asignaciondocente_ibfk_2` FOREIGN KEY (`curso_grado_id`) REFERENCES `cursosgrados` (`curso_grado_id`),
  CONSTRAINT `asignaciondocente_ibfk_3` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`seccion_id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



-- Volcando estructura para tabla bpuma_userMysql16.asignacion_docente_curso
CREATE TABLE IF NOT EXISTS `asignacion_docente_curso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `docente_id` int(11) NOT NULL,
  `curso_id` int(11) NOT NULL,
  `fecha_asignacion` timestamp NULL DEFAULT current_timestamp(),
  `estado` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_assignment` (`docente_id`,`curso_id`),
  KEY `idx_docente` (`docente_id`),
  KEY `idx_curso` (`curso_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.asignacion_docente_curso: ~12 rows (aproximadamente)


-- Volcando estructura para tabla bpuma_userMysql16.asistencia
CREATE TABLE IF NOT EXISTS `asistencia` (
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
) ENGINE=InnoDB AUTO_INCREMENT=273 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.asistencia: ~272 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.aulas
CREATE TABLE IF NOT EXISTS `aulas` (
  `aula_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `tipo` enum('REGULAR','CONSULTA_PSICOLOGICA','LABORATORIO','AUDITORIO') DEFAULT 'REGULAR',
  `capacidad` int(11) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`aula_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.aulas: ~18 rows (aproximadamente)


-- Volcando estructura para tabla bpuma_userMysql16.calificaciones
CREATE TABLE IF NOT EXISTS `calificaciones` (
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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.calificaciones: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.configuracion_uploads
CREATE TABLE IF NOT EXISTS `configuracion_uploads` (
  `id` int(11) NOT NULL DEFAULT 1,
  `ruta_base` varchar(500) DEFAULT 'uploads/',
  `tamano_maximo_archivo` bigint(20) DEFAULT 10485760,
  `tipos_archivo_permitidos` text DEFAULT 'pdf,doc,docx,jpg,jpeg,png,gif,txt,zip,rar',
  `fecha_actualizacion` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.configuracion_uploads: ~1 rows (aproximadamente)
INSERT INTO `configuracion_uploads` (`id`, `ruta_base`, `tamano_maximo_archivo`, `tipos_archivo_permitidos`, `fecha_actualizacion`) VALUES
	(1, 'uploads/', 10485760, 'pdf,doc,docx,jpg,jpeg,png,gif,txt,zip,rar', '2025-08-09 00:53:53');

-- Volcando estructura para tabla bpuma_userMysql16.cuestionarios_sistema
CREATE TABLE IF NOT EXISTS `cuestionarios_sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tarea_id` int(11) DEFAULT NULL,
  `titulo` varchar(255) DEFAULT NULL,
  `instrucciones` text DEFAULT NULL,
  `tiempo_limite` int(11) DEFAULT 0,
  `intentos_permitidos` int(11) DEFAULT 1,
  `mostrar_resultados` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_tarea_id` (`tarea_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bpuma_userMysql16.cuestionarios_sistema: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.cursos
CREATE TABLE IF NOT EXISTS `cursos` (
  `curso_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `horas_semanales` int(11) DEFAULT 2,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`curso_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.cursos: ~12 rows (aproximadamente)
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

-- Volcando estructura para tabla bpuma_userMysql16.cursosgrados
CREATE TABLE IF NOT EXISTS `cursosgrados` (
  `curso_grado_id` int(11) NOT NULL AUTO_INCREMENT,
  `curso_id` int(11) NOT NULL,
  `grado_id` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`curso_grado_id`),
  UNIQUE KEY `curso_id` (`curso_id`,`grado_id`),
  KEY `grado_id` (`grado_id`),
  CONSTRAINT `cursosgrados_ibfk_1` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`curso_id`),
  CONSTRAINT `cursosgrados_ibfk_2` FOREIGN KEY (`grado_id`) REFERENCES `grados` (`grado_id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.cursosgrados: ~60 rows (aproximadamente)


-- Volcando estructura para tabla bpuma_userMysql16.disponibilidadpsicologo
CREATE TABLE IF NOT EXISTS `disponibilidadpsicologo` (
  `disponibilidad_id` int(11) NOT NULL AUTO_INCREMENT,
  `psicologo_id` int(11) NOT NULL,
  `dia_semana` enum('LUNES','MARTES','MIÉRCOLES','JUEVES','VIERNES','SÁBADO') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `tipo` enum('ATENCION','REUNIONES','INFORMES','DISPONIBLE') DEFAULT NULL,
  PRIMARY KEY (`disponibilidad_id`),
  KEY `psicologo_id` (`psicologo_id`),
  CONSTRAINT `disponibilidadpsicologo_ibfk_1` FOREIGN KEY (`psicologo_id`) REFERENCES `psicologos` (`psicologo_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.disponibilidadpsicologo: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.docentes
CREATE TABLE IF NOT EXISTS `docentes` (
  `docente_id` int(11) NOT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `condicion_laboral` enum('NOMBRADO','CONTRATADO','DESIGNADO') NOT NULL,
  `horas_semanales` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`docente_id`),
  CONSTRAINT `docentes_ibfk_1` FOREIGN KEY (`docente_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.docentes: ~22 rows (aproximadamente)


-- Volcando estructura para tabla bpuma_userMysql16.entregastareas
CREATE TABLE IF NOT EXISTS `entregastareas` (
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



-- Volcando estructura para tabla bpuma_userMysql16.estudiantes
CREATE TABLE IF NOT EXISTS `estudiantes` (
  `estudiante_id` int(11) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `genero` char(1) DEFAULT NULL,
  `seccion_id` int(11) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`estudiante_id`),
  KEY `idx_estudiantes_seccion` (`seccion_id`),
  CONSTRAINT `estudiantes_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  CONSTRAINT `estudiantes_ibfk_2` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`seccion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.estudiantes: ~27 rows (aproximadamente)


-- Volcando estructura para tabla bpuma_userMysql16.eventos
CREATE TABLE IF NOT EXISTS `eventos` (
  `evento_id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_inicio` datetime NOT NULL,
  `fecha_fin` datetime NOT NULL,
  `creado_por` int(11) NOT NULL,
  `tipo_evento` varchar(50) NOT NULL,
  `todo_el_dia` tinyint(1) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`evento_id`),
  KEY `creado_por` (`creado_por`),
  CONSTRAINT `eventos_ibfk_1` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.eventos: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.grados
CREATE TABLE IF NOT EXISTS `grados` (
  `grado_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `nivel_educativo` varchar(50) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`grado_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.grados: ~5 rows (aproximadamente)
INSERT INTO `grados` (`grado_id`, `nombre`, `nivel_educativo`, `estado`) VALUES
	(1, 'Primero', 'Secundaria', 1),
	(2, 'Segundo', 'Secundaria', 1),
	(3, 'Tercero', 'Secundaria', 1),
	(4, 'Cuarto', 'Secundaria', 1),
	(5, 'Quinto', 'Secundaria', 1);

-- Volcando estructura para tabla bpuma_userMysql16.horarios
CREATE TABLE IF NOT EXISTS `horarios` (
  `horario_id` int(11) NOT NULL AUTO_INCREMENT,
  `seccion_id` int(11) NOT NULL,
  `curso_grado_id` int(11) NOT NULL,
  `docente_id` int(11) NOT NULL,
  `aula_id` int(11) NOT NULL,
  `dia_semana` enum('LUNES','MARTES','MIERCOLES','JUEVES','VIERNES') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `anio_escolar` year(4) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`horario_id`),
  KEY `idx_seccion` (`seccion_id`),
  KEY `idx_curso_grado` (`curso_grado_id`),
  KEY `idx_docente` (`docente_id`),
  KEY `idx_aula` (`aula_id`),
  CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`seccion_id`) ON DELETE CASCADE,
  CONSTRAINT `horarios_ibfk_2` FOREIGN KEY (`curso_grado_id`) REFERENCES `cursosgrados` (`curso_grado_id`) ON DELETE CASCADE,
  CONSTRAINT `horarios_ibfk_3` FOREIGN KEY (`docente_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE CASCADE,
  CONSTRAINT `horarios_ibfk_4` FOREIGN KEY (`aula_id`) REFERENCES `aulas` (`aula_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.horarios: ~44 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.intentos_cuestionarios
CREATE TABLE IF NOT EXISTS `intentos_cuestionarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cuestionario_id` int(11) DEFAULT NULL,
  `estudiante_id` int(11) DEFAULT NULL,
  `fecha_inicio` timestamp NULL DEFAULT current_timestamp(),
  `fecha_fin` timestamp NULL DEFAULT NULL,
  `puntos_totales` int(11) DEFAULT 0,
  `completado` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_cuestionario_id` (`cuestionario_id`),
  KEY `idx_estudiante_id` (`estudiante_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bpuma_userMysql16.intentos_cuestionarios: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.logs
CREATE TABLE IF NOT EXISTS `logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(255) NOT NULL,
  `tabla_afectada` varchar(50) DEFAULT NULL,
  `registro_afectado` int(11) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip_origen` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`log_id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`usuario_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=243 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.logs: ~232 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.materiales
CREATE TABLE IF NOT EXISTS `materiales` (
  `material_id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `url_archivo` varchar(512) NOT NULL,
  `tipo_archivo` varchar(50) DEFAULT NULL,
  `tamano_archivo` int(11) DEFAULT NULL,
  `curso_grado_id` int(11) NOT NULL,
  `subido_por` int(11) NOT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`material_id`),
  KEY `curso_grado_id` (`curso_grado_id`),
  KEY `subido_por` (`subido_por`),
  CONSTRAINT `materiales_ibfk_1` FOREIGN KEY (`curso_grado_id`) REFERENCES `cursosgrados` (`curso_grado_id`),
  CONSTRAINT `materiales_ibfk_2` FOREIGN KEY (`subido_por`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.materiales: ~6 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.mensajes
CREATE TABLE IF NOT EXISTS `mensajes` (
  `mensaje_id` int(11) NOT NULL AUTO_INCREMENT,
  `remitente_id` int(11) NOT NULL,
  `destinatario_id` int(11) NOT NULL,
  `asunto` varchar(255) NOT NULL,
  `contenido` text NOT NULL,
  `leido` tinyint(1) DEFAULT 0,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_lectura` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`mensaje_id`),
  KEY `idx_mensajes_remitente` (`remitente_id`),
  KEY `idx_mensajes_destinatario` (`destinatario_id`),
  CONSTRAINT `mensajes_ibfk_1` FOREIGN KEY (`remitente_id`) REFERENCES `usuarios` (`usuario_id`),
  CONSTRAINT `mensajes_ibfk_2` FOREIGN KEY (`destinatario_id`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.mensajes: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.notificaciones
CREATE TABLE IF NOT EXISTS `notificaciones` (
  `notificacion_id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `mensaje` text NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `leido` tinyint(1) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notificacion_id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`usuario_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.notificaciones: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.preguntas_sistema
CREATE TABLE IF NOT EXISTS `preguntas_sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cuestionario_id` int(11) DEFAULT NULL,
  `tipo` enum('opcion_multiple','multiple_seleccion','texto_corto','texto_largo','verdadero_falso') NOT NULL,
  `pregunta` text NOT NULL,
  `opciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`opciones`)),
  `respuesta_correcta` text DEFAULT NULL,
  `puntos` int(11) DEFAULT 1,
  `orden` int(11) DEFAULT 0,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_cuestionario_id` (`cuestionario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bpuma_userMysql16.preguntas_sistema: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.preguntas_tarea
CREATE TABLE IF NOT EXISTS `preguntas_tarea` (
  `pregunta_id` int(11) NOT NULL AUTO_INCREMENT,
  `tarea_id` int(11) NOT NULL,
  `tipo_pregunta` enum('opcion_multiple','respuesta_libre','verdadero_falso') NOT NULL,
  `pregunta` text NOT NULL,
  `opciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`opciones`)),
  `respuesta_correcta` text DEFAULT NULL,
  `puntos` decimal(5,2) DEFAULT 1.00,
  `orden` int(11) DEFAULT 1,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`pregunta_id`),
  KEY `idx_tarea_orden` (`tarea_id`,`orden`),
  CONSTRAINT `preguntas_tarea_ibfk_1` FOREIGN KEY (`tarea_id`) REFERENCES `tareas` (`tarea_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.preguntas_tarea: ~6 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.psicologos
CREATE TABLE IF NOT EXISTS `psicologos` (
  `psicologo_id` int(11) NOT NULL,
  `horas_semanales` int(11) NOT NULL DEFAULT 40,
  `condicion_laboral` enum('NOMBRADO','CONTRATADO') NOT NULL,
  `especialidad` varchar(100) DEFAULT 'Psicología Educativa',
  PRIMARY KEY (`psicologo_id`),
  CONSTRAINT `psicologos_ibfk_1` FOREIGN KEY (`psicologo_id`) REFERENCES `docentes` (`docente_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.psicologos: ~1 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.registrostutorias
CREATE TABLE IF NOT EXISTS `registrostutorias` (
  `registro_id` int(11) NOT NULL AUTO_INCREMENT,
  `tutoria_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `tema` varchar(255) NOT NULL,
  `desarrollo` text NOT NULL,
  `acuerdos` text DEFAULT NULL,
  `evidencias` text DEFAULT NULL,
  PRIMARY KEY (`registro_id`),
  KEY `tutoria_id` (`tutoria_id`),
  CONSTRAINT `registrostutorias_ibfk_1` FOREIGN KEY (`tutoria_id`) REFERENCES `tutorias` (`tutoria_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.registrostutorias: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.reportes
CREATE TABLE IF NOT EXISTS `reportes` (
  `reporte_id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `tipo_reporte` enum('QUEJA','SUGERENCIA','PROBLEMA_TECNICO','INFRAESTRUCTURA','PERSONAL','OTROS') NOT NULL,
  `asunto` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `estado` enum('PENDIENTE','EN_PROCESO','RESUELTO','CERRADO') DEFAULT 'PENDIENTE',
  `respuesta_admin` text DEFAULT NULL,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  `fecha_respuesta` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`reporte_id`),
  KEY `idx_estudiante_id` (`estudiante_id`),
  KEY `idx_estado` (`estado`),
  KEY `idx_fecha_creacion` (`fecha_creacion`),
  CONSTRAINT `reportes_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.reportes: ~6 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.respuestas_estudiantes
CREATE TABLE IF NOT EXISTS `respuestas_estudiantes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `intento_id` int(11) DEFAULT NULL,
  `pregunta_id` int(11) DEFAULT NULL,
  `respuesta` text DEFAULT NULL,
  `puntos_obtenidos` int(11) DEFAULT 0,
  `fecha_respuesta` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_intento_id` (`intento_id`),
  KEY `idx_pregunta_id` (`pregunta_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla bpuma_userMysql16.respuestas_estudiantes: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.respuestas_tarea_estudiante
CREATE TABLE IF NOT EXISTS `respuestas_tarea_estudiante` (
  `respuesta_id` int(11) NOT NULL AUTO_INCREMENT,
  `entrega_id` int(11) NOT NULL,
  `pregunta_id` int(11) NOT NULL,
  `respuesta` text DEFAULT NULL,
  `puntos_obtenidos` decimal(5,2) DEFAULT 0.00,
  `es_correcta` tinyint(1) DEFAULT 0,
  `fecha_respuesta` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`respuesta_id`),
  UNIQUE KEY `unique_respuesta` (`entrega_id`,`pregunta_id`),
  KEY `pregunta_id` (`pregunta_id`),
  CONSTRAINT `respuestas_tarea_estudiante_ibfk_1` FOREIGN KEY (`entrega_id`) REFERENCES `entregastareas` (`entrega_id`) ON DELETE CASCADE,
  CONSTRAINT `respuestas_tarea_estudiante_ibfk_2` FOREIGN KEY (`pregunta_id`) REFERENCES `preguntas_tarea` (`pregunta_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.respuestas_tarea_estudiante: ~3 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `rol_id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`rol_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.roles: ~7 rows (aproximadamente)
INSERT INTO `roles` (`rol_id`, `nombre`, `descripcion`, `fecha_creacion`) VALUES
	(1, 'ADMINISTRADOR', 'Acceso total al sistema', '2025-07-15 01:44:36'),
	(2, 'DIRECTOR', 'Acceso a reportes y gestión académica', '2025-07-15 01:44:36'),
	(3, 'DOCENTE', 'Acceso a gestión de cursos y calificaciones', '2025-07-15 01:44:36'),
	(4, 'ESTUDIANTE', 'Acceso a ver sus calificaciones y tareas', '2025-07-15 01:44:36'),
	(5, 'AUXILIAR', 'Acceso limitado a funciones de apoyo', '2025-07-15 01:44:36'),
	(6, 'SECRETARIA', 'Acceso a gestión administrativa', '2025-07-15 01:44:36'),
	(7, 'PSICÓLOGO', 'Acceso a sesiones psicológicas y evaluaciones', '2025-07-15 05:46:54');

-- Volcando estructura para tabla bpuma_userMysql16.secciones
CREATE TABLE IF NOT EXISTS `secciones` (
  `seccion_id` int(11) NOT NULL AUTO_INCREMENT,
  `grado_id` int(11) NOT NULL,
  `nombre` varchar(10) NOT NULL,
  `capacidad` int(11) DEFAULT 30,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`seccion_id`),
  KEY `grado_id` (`grado_id`),
  CONSTRAINT `secciones_ibfk_1` FOREIGN KEY (`grado_id`) REFERENCES `grados` (`grado_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.secciones: ~15 rows (aproximadamente)
INSERT INTO `secciones` (`seccion_id`, `grado_id`, `nombre`, `capacidad`, `estado`) VALUES
	(1, 1, 'A', 30, 1),
	(2, 1, 'B', 30, 1),
	(3, 1, 'C', 30, 1),
	(4, 2, 'A', 30, 1),
	(5, 2, 'B', 30, 1),
	(6, 2, 'C', 30, 1),
	(7, 3, 'A', 30, 1),
	(8, 3, 'B', 30, 1),
	(9, 3, 'C', 30, 1),
	(10, 4, 'A', 30, 1),
	(11, 4, 'B', 30, 1),
	(12, 4, 'C', 30, 1),
	(13, 5, 'A', 30, 1),
	(14, 5, 'B', 30, 1),
	(15, 5, 'C', 30, 1);

-- Volcando estructura para tabla bpuma_userMysql16.sesionespsicologicas
CREATE TABLE IF NOT EXISTS `sesionespsicologicas` (
  `sesion_id` int(11) NOT NULL AUTO_INCREMENT,
  `estudiante_id` int(11) NOT NULL,
  `psicologo_id` int(11) NOT NULL,
  `fecha_inicio` datetime NOT NULL,
  `fecha_fin` datetime NOT NULL,
  `tipo_sesion` enum('EVALUACIÓN','SEGUIMIENTO','ORIENTACIÓN','EMERGENCIA') NOT NULL,
  `estado` enum('PLANIFICADA','REALIZADA','CANCELADA','REPROGRAMADA') DEFAULT 'PLANIFICADA',
  `motivo` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `recomendaciones` text DEFAULT NULL,
  `aula_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`sesion_id`),
  KEY `estudiante_id` (`estudiante_id`),
  KEY `psicologo_id` (`psicologo_id`),
  KEY `aula_id` (`aula_id`),
  CONSTRAINT `sesionespsicologicas_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`estudiante_id`),
  CONSTRAINT `sesionespsicologicas_ibfk_2` FOREIGN KEY (`psicologo_id`) REFERENCES `psicologos` (`psicologo_id`),
  CONSTRAINT `sesionespsicologicas_ibfk_3` FOREIGN KEY (`aula_id`) REFERENCES `aulas` (`aula_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.sesionespsicologicas: ~0 rows (aproximadamente)

-- Volcando estructura para procedimiento bpuma_userMysql16.sp_agendar_sesion_psicologia
DELIMITER //
CREATE PROCEDURE `sp_agendar_sesion_psicologia`(IN `p_estudiante_id` INT, IN `p_psicologo_id` INT, IN `p_fecha_inicio` DATETIME, IN `p_duracion_min` INT, IN `p_tipo_sesion` VARCHAR(20), IN `p_motivo` TEXT, IN `p_aula_id` INT)
BEGIN
    DECLARE v_fecha_fin DATETIME;
    DECLARE v_dia_semana VARCHAR(10);
    DECLARE v_disponible_psicologo INT;
    DECLARE v_estudiante_valido BOOLEAN;
    DECLARE v_psicologo_valido BOOLEAN;
    DECLARE v_aula_valida BOOLEAN;
    DECLARE v_solapamiento_psicologo INT;
    DECLARE v_solapamiento_estudiante INT;
    DECLARE v_solapamiento_aula INT;

    START TRANSACTION;

    SET v_fecha_fin = DATE_ADD(p_fecha_inicio, INTERVAL p_duracion_min MINUTE);
    SET v_dia_semana = UPPER(DAYNAME(p_fecha_inicio));
    
    SELECT COUNT(*) > 0 INTO v_estudiante_valido FROM Estudiantes WHERE estudiante_id = p_estudiante_id;
    SELECT COUNT(*) > 0 INTO v_psicologo_valido FROM Psicologos WHERE psicologo_id = p_psicologo_id;
    
    IF p_aula_id IS NOT NULL THEN
        SELECT COUNT(*) > 0 INTO v_aula_valida FROM Aulas WHERE aula_id = p_aula_id AND estado = TRUE;
    ELSE
        SET v_aula_valida = TRUE;
    END IF;

    SELECT COUNT(*) INTO v_disponible_psicologo FROM DisponibilidadPsicologo WHERE psicologo_id = p_psicologo_id AND dia_semana = v_dia_semana AND TIME(p_fecha_inicio) >= hora_inicio AND TIME(v_fecha_fin) <= hora_fin AND tipo IN ('ATENCION', 'DISPONIBLE');
    SELECT COUNT(*) INTO v_solapamiento_psicologo FROM SesionesPsicologicas WHERE psicologo_id = p_psicologo_id AND estado != 'CANCELADA' AND ((p_fecha_inicio BETWEEN fecha_inicio AND fecha_fin) OR (v_fecha_fin BETWEEN fecha_inicio AND fecha_fin) OR (fecha_inicio BETWEEN p_fecha_inicio AND v_fecha_fin));
    SELECT COUNT(*) INTO v_solapamiento_estudiante FROM SesionesPsicologicas WHERE estudiante_id = p_estudiante_id AND estado != 'CANCELADA' AND ((p_fecha_inicio BETWEEN fecha_inicio AND fecha_fin) OR (v_fecha_fin BETWEEN fecha_inicio AND fecha_fin) OR (fecha_inicio BETWEEN p_fecha_inicio AND v_fecha_fin));
    
    IF p_aula_id IS NOT NULL AND v_aula_valida THEN
        SELECT COUNT(*) INTO v_solapamiento_aula FROM SesionesPsicologicas WHERE aula_id = p_aula_id AND estado != 'CANCELADA' AND ((p_fecha_inicio BETWEEN fecha_inicio AND fecha_fin) OR (v_fecha_fin BETWEEN fecha_inicio AND fecha_fin) OR (fecha_inicio BETWEEN p_fecha_inicio AND v_fecha_fin));
    ELSE
        SET v_solapamiento_aula = 0;
    END IF;

    IF NOT v_estudiante_valido OR NOT v_psicologo_valido OR NOT v_aula_valida OR v_disponible_psicologo = 0 OR v_solapamiento_psicologo > 0 OR v_solapamiento_estudiante > 0 OR v_solapamiento_aula > 0 THEN
        ROLLBACK;
        IF NOT v_estudiante_valido THEN SELECT NULL AS sesion_id, 'ESTUDIANTE_NO_VALIDO' AS status;
        ELSEIF NOT v_psicologo_valido THEN SELECT NULL AS sesion_id, 'PSICOLOGO_NO_VALIDO' AS status;
        ELSEIF NOT v_aula_valida THEN SELECT NULL AS sesion_id, 'AULA_NO_VALIDA' AS status;
        ELSEIF v_disponible_psicologo = 0 THEN SELECT NULL AS sesion_id, 'PSICOLOGO_NO_DISPONIBLE' AS status;
        ELSEIF v_solapamiento_psicologo > 0 THEN SELECT NULL AS sesion_id, 'PSICOLOGO_CONFLICTO_HORARIO' AS status;
        ELSEIF v_solapamiento_estudiante > 0 THEN SELECT NULL AS sesion_id, 'ESTUDIANTE_CONFLICTO_HORARIO' AS status;
        ELSE SELECT NULL AS sesion_id, 'AULA_OCUPADA' AS status;
        END IF;
    ELSE
        INSERT INTO SesionesPsicologicas (estudiante_id, psicologo_id, fecha_inicio, fecha_fin, tipo_sesion, motivo, estado, aula_id) VALUES (p_estudiante_id, p_psicologo_id, p_fecha_inicio, v_fecha_fin, p_tipo_sesion, p_motivo, 'PLANIFICADA', p_aula_id);
        SET @sesion_id = LAST_INSERT_ID();
        
        INSERT INTO Notificaciones (usuario_id, titulo, mensaje, tipo, estado) VALUES (p_estudiante_id, 'Sesión Psicológica Programada', CONCAT('Tienes una sesión de ', p_tipo_sesion, ' programada para ', DATE_FORMAT(p_fecha_inicio, '%d/%m/%Y %H:%i'), '.'), 'SESION_PSICOLOGICA', 'NO_LEIDA');
        
        COMMIT;
        SELECT @sesion_id AS sesion_id, 'OK' AS status;
    END IF;
END//
DELIMITER ;

-- Volcando estructura para procedimiento bpuma_userMysql16.sp_entregar_tarea
DELIMITER //
CREATE PROCEDURE `sp_entregar_tarea`(IN `p_tarea_id` INT, IN `p_estudiante_id` INT, IN `p_url_archivo` VARCHAR(255), IN `p_comentario` TEXT)
BEGIN
    DECLARE v_docente_id INT;
    DECLARE v_tarea_valida BOOLEAN;

    START TRANSACTION;

    SELECT COUNT(*) > 0 INTO v_tarea_valida 
    FROM Tareas 
    WHERE tarea_id = p_tarea_id AND NOW() <= fecha_entrega;

    IF v_tarea_valida THEN
        INSERT INTO EntregasTareas (tarea_id, estudiante_id, fecha_entrega, url_archivo, comentario, calificacion)
        VALUES (p_tarea_id, p_estudiante_id, NOW(), p_url_archivo, p_comentario, NULL);

        SELECT ad.docente_id INTO v_docente_id
        FROM Tareas t
        JOIN CursosGrados cg ON t.curso_grado_id = cg.curso_grado_id
        JOIN AsignacionDocente ad ON cg.curso_grado_id = ad.curso_grado_id
        WHERE t.tarea_id = p_tarea_id
        LIMIT 1;

        IF v_docente_id IS NOT NULL THEN
            INSERT INTO Notificaciones (usuario_id, titulo, mensaje, tipo)
            VALUES (v_docente_id, 'Nueva Entrega de Tarea', CONCAT('El estudiante con ID ', p_estudiante_id, ' ha entregado la tarea con ID ', p_tarea_id, '.'), 'ENTREGA_TAREA');
        END IF;

        COMMIT;
        SELECT LAST_INSERT_ID() as entrega_id, 'OK' as status;
    ELSE
        ROLLBACK;
        SELECT NULL as entrega_id, 'TAREA_NO_VALIDA_O_VENCIDA' as status;
    END IF;
END//
DELIMITER ;

-- Volcando estructura para procedimiento bpuma_userMysql16.sp_generar_reporte_notas
DELIMITER //
CREATE PROCEDURE `sp_generar_reporte_notas`(IN `p_estudiante_id` INT, IN `p_anio_escolar` YEAR)
BEGIN
    SELECT 
        c.nombre AS curso,
        cg.curso_grado_id,
        AVG(cal.nota) AS promedio,
        COUNT(cal.calificacion_id) AS evaluaciones,
        MIN(cal.fecha_evaluacion) AS primera_evaluacion,
        MAX(cal.fecha_evaluacion) AS ultima_evaluacion
    FROM Calificaciones cal
    JOIN CursosGrados cg ON cal.curso_grado_id = cg.curso_grado_id
    JOIN Cursos c ON cg.curso_id = c.curso_id
    WHERE cal.estudiante_id = p_estudiante_id
    AND YEAR(cal.fecha_evaluacion) = p_anio_escolar
    GROUP BY cg.curso_grado_id, c.nombre
    ORDER BY c.nombre;
END//
DELIMITER ;

-- Volcando estructura para procedimiento bpuma_userMysql16.sp_registrar_asistencia_masiva
DELIMITER //
CREATE PROCEDURE `sp_registrar_asistencia_masiva`(IN `p_curso_grado_id` INT, IN `p_fecha` DATE, IN `p_registrado_por` INT)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_estudiante_id INT;
    DECLARE v_estado VARCHAR(20);
    
    -- Cursor para recorrer estudiantes del curso
    DECLARE cur CURSOR FOR 
        SELECT e.estudiante_id 
        FROM Estudiantes e
        JOIN Secciones s ON e.seccion_id = s.seccion_id
        JOIN CursosGrados cg ON s.grado_id = cg.grado_id
        WHERE cg.curso_grado_id = p_curso_grado_id;
        
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    -- Iniciar transacción
    START TRANSACTION;
    
    -- Primero, marcar como inactivas las asistencias existentes para esta fecha y curso
    UPDATE Asistencia 
    SET estado = 'INACTIVO'
    WHERE curso_grado_id = p_curso_grado_id 
    AND fecha = p_fecha;
    
    -- Insertar nueva asistencia para cada estudiante
    OPEN cur;
    read_loop: LOOP
        FETCH cur INTO v_estudiante_id;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Insertar nueva asistencia (por defecto ASISTIO, se puede actualizar después)
        INSERT INTO Asistencia (estudiante_id, curso_grado_id, fecha, estado, registrado_por)
        VALUES (v_estudiante_id, p_curso_grado_id, p_fecha, 'ASISTIO', p_registrado_por);
    END LOOP;
    CLOSE cur;
    
    -- Registrar en logs
    INSERT INTO Logs (usuario_id, accion, tabla_afectada, ip_origen)
    VALUES (p_registrado_por, 'REGISTRO DE ASISTENCIA MASIVA', 'Asistencia', 'SISTEMA');
    
    -- Confirmar transacción
    COMMIT;
END//
DELIMITER ;

-- Volcando estructura para tabla bpuma_userMysql16.tareas
CREATE TABLE IF NOT EXISTS `tareas` (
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
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.tareas: ~4 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.tipos_tarea
CREATE TABLE IF NOT EXISTS `tipos_tarea` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `permite_preguntas` tinyint(1) DEFAULT 0,
  `permite_archivos` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.tipos_tarea: ~2 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.tutorias
CREATE TABLE IF NOT EXISTS `tutorias` (
  `tutoria_id` int(11) NOT NULL AUTO_INCREMENT,
  `docente_id` int(11) NOT NULL,
  `grado_id` int(11) NOT NULL,
  `seccion_id` int(11) NOT NULL,
  `anio_escolar` year(4) NOT NULL,
  PRIMARY KEY (`tutoria_id`),
  UNIQUE KEY `idx_tutor_seccion_anio` (`seccion_id`,`anio_escolar`),
  UNIQUE KEY `idx_tutor_docente_anio` (`docente_id`,`anio_escolar`),
  KEY `docente_id` (`docente_id`),
  KEY `grado_id` (`grado_id`),
  KEY `seccion_id` (`seccion_id`),
  CONSTRAINT `tutorias_ibfk_1` FOREIGN KEY (`docente_id`) REFERENCES `docentes` (`docente_id`),
  CONSTRAINT `tutorias_ibfk_2` FOREIGN KEY (`grado_id`) REFERENCES `grados` (`grado_id`),
  CONSTRAINT `tutorias_ibfk_3` FOREIGN KEY (`seccion_id`) REFERENCES `secciones` (`seccion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.tutorias: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `usuario_id` int(11) NOT NULL AUTO_INCREMENT,
  `dni` varchar(8) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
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
  UNIQUE KEY `correo` (`correo`),
  KEY `rol_id` (`rol_id`),
  KEY `idx_usuarios_dni` (`dni`),
  KEY `idx_usuarios_correo` (`correo`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`rol_id`)
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla bpuma_userMysql16.usuarios: ~56 rows (aproximadamente)
INSERT INTO `usuarios` (`usuario_id`, `dni`, `nombres`, `apellidos`, `correo`, `telefono`, `direccion`, `password_hash`, `salt`, `rol_id`, `estado`, `fecha_creacion`, `ultimo_acceso`) VALUES
	(1, '12345678', 'Administrador', 'del Sistema', 'admin@escuela.edu.pe', NULL, NULL, '$2y$10$A4L5bzPT/v3ZAkYHN5Is8OKOkTJwt/4yWqxeOX1GU.LGtelvkpisG', 'random_salt_here', 1, 1, '2025-07-15 01:44:45', '2025-07-16 06:16:22'),
-- Volcando estructura para vista bpuma_userMysql16.vw_agenda_psicologo
-- Creando tabla temporal para superar errores de dependencia de VIEW
CREATE TABLE `vw_agenda_psicologo` (
	`psicologo_id` INT(11) NOT NULL,
	`psicologo` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_general_ci',
	`fecha_inicio` DATETIME NOT NULL,
	`fecha_fin` DATETIME NOT NULL,
	`tipo_sesion` ENUM('EVALUACIÓN','SEGUIMIENTO','ORIENTACIÓN','EMERGENCIA') NOT NULL COLLATE 'utf8mb4_general_ci',
	`estado` ENUM('PLANIFICADA','REALIZADA','CANCELADA','REPROGRAMADA') NULL COLLATE 'utf8mb4_general_ci',
	`estudiante` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_general_ci',
	`grado` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_general_ci',
	`seccion` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_general_ci',
	`aula` VARCHAR(1) NULL COLLATE 'utf8mb4_general_ci'
) ENGINE=MyISAM;

-- Volcando estructura para tabla bpuma_userMysql16.vw_boletin_notas
CREATE TABLE IF NOT EXISTS `vw_boletin_notas` (
  `estudiante_id` int(11) DEFAULT NULL,
  `estudiante` varchar(201) DEFAULT NULL,
  `grado` varchar(50) DEFAULT NULL,
  `seccion` varchar(10) DEFAULT NULL,
  `curso` varchar(100) DEFAULT NULL,
  `promedio` decimal(9,6) DEFAULT NULL,
  `evaluaciones` bigint(21) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.vw_boletin_notas: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.vw_control_asistencia
CREATE TABLE IF NOT EXISTS `vw_control_asistencia` (
  `fecha` date DEFAULT NULL,
  `estudiante` varchar(201) DEFAULT NULL,
  `grado` varchar(50) DEFAULT NULL,
  `seccion` varchar(10) DEFAULT NULL,
  `curso` varchar(100) DEFAULT NULL,
  `asistencia` enum('ASISTIO','TARDANZA','FALTA','JUSTIFICADO') DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `registrado_por` varchar(201) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.vw_control_asistencia: ~0 rows (aproximadamente)

-- Volcando estructura para tabla bpuma_userMysql16.vw_horario_clases
CREATE TABLE IF NOT EXISTS `vw_horario_clases` (
  `curso` varchar(100) DEFAULT NULL,
  `grado` varchar(50) DEFAULT NULL,
  `seccion` varchar(10) DEFAULT NULL,
  `docente` varchar(201) DEFAULT NULL,
  `hora_inicio` varchar(8) DEFAULT NULL,
  `hora_fin` varchar(8) DEFAULT NULL,
  `dia_semana` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Volcando datos para la tabla bpuma_userMysql16.vw_horario_clases: ~0 rows (aproximadamente)

-- Volcando estructura para disparador bpuma_userMysql16.after_usuario_insert
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='';
DELIMITER //
CREATE TRIGGER after_usuario_insert 
    AFTER INSERT ON usuarios 
    FOR EACH ROW 
    BEGIN
        INSERT INTO logs (usuario_id, accion, tabla_afectada, registro_afectado, ip_origen)
        VALUES (NEW.usuario_id, 'CREACIÓN DE USUARIO', 'usuarios', NEW.usuario_id, 'SISTEMA');
    END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Volcando estructura para disparador bpuma_userMysql16.after_usuario_login
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='';
DELIMITER //
CREATE TRIGGER after_usuario_login 
    AFTER UPDATE ON usuarios 
    FOR EACH ROW 
    BEGIN
        IF OLD.ultimo_acceso <> NEW.ultimo_acceso OR (OLD.ultimo_acceso IS NULL AND NEW.ultimo_acceso IS NOT NULL) THEN
            INSERT INTO logs (usuario_id, accion, tabla_afectada, registro_afectado, ip_origen)
            VALUES (NEW.usuario_id, 'INICIO DE SESIÓN', 'usuarios', NEW.usuario_id, 'SISTEMA');
        END IF;
    END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Volcando estructura para disparador bpuma_userMysql16.before_calificacion_insert
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `before_calificacion_insert` BEFORE INSERT ON `calificaciones` FOR EACH ROW BEGIN
    IF NEW.nota < 0 OR NEW.nota > 20 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'La calificación debe estar entre 0 y 20';
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Volcando estructura para disparador bpuma_userMysql16.before_grado_delete
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `before_grado_delete` BEFORE DELETE ON `grados` FOR EACH ROW BEGIN
    DECLARE seccion_count INT;
    SELECT COUNT(*) INTO seccion_count FROM `Secciones` WHERE `grado_id` = OLD.grado_id;
    IF seccion_count > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede eliminar el grado porque tiene secciones asociadas.';
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Volcando estructura para disparador bpuma_userMysql16.before_seccion_deleteSET FOREIGN_KEY_CHECKS = 1;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';
DELIMITER //
CREATE TRIGGER `before_seccion_delete` BEFORE DELETE ON `secciones` FOR EACH ROW BEGIN
    DECLARE student_count INT;
    SELECT COUNT(*) INTO student_count FROM `Estudiantes` WHERE `seccion_id` = OLD.seccion_id;
    IF student_count > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede eliminar la sección porque tiene estudiantes matriculados.';
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Volcando estructura para disparador bpuma_userMysql16.before_usuario_delete
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='';
DELIMITER //
CREATE TRIGGER before_usuario_delete 
    BEFORE DELETE ON usuarios 
    FOR EACH ROW 
    BEGIN
        INSERT INTO logs (usuario_id, accion, tabla_afectada, registro_afectado, ip_origen)
        VALUES (OLD.usuario_id, 'ELIMINACIÓN DE USUARIO', 'usuarios', OLD.usuario_id, 'SISTEMA');
    END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Eliminando tabla temporal y crear estructura final de VIEW
DROP TABLE IF EXISTS `vw_agenda_psicologo`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `vw_agenda_psicologo` AS select `p`.`psicologo_id` AS `psicologo_id`,concat(`u`.`nombres`,' ',`u`.`apellidos`) AS `psicologo`,`sp`.`fecha_inicio` AS `fecha_inicio`,`sp`.`fecha_fin` AS `fecha_fin`,`sp`.`tipo_sesion` AS `tipo_sesion`,`sp`.`estado` AS `estado`,concat(`ue`.`nombres`,' ',`ue`.`apellidos`) AS `estudiante`,`g`.`nombre` AS `grado`,`s`.`nombre` AS `seccion`,`a`.`nombre` AS `aula` from (((((((`psicologos` `p` join `usuarios` `u` on(`p`.`psicologo_id` = `u`.`usuario_id`)) join `sesionespsicologicas` `sp` on(`p`.`psicologo_id` = `sp`.`psicologo_id`)) join `estudiantes` `e` on(`sp`.`estudiante_id` = `e`.`estudiante_id`)) join `usuarios` `ue` on(`e`.`estudiante_id` = `ue`.`usuario_id`)) join `secciones` `s` on(`e`.`seccion_id` = `s`.`seccion_id`)) join `grados` `g` on(`s`.`grado_id` = `g`.`grado_id`)) left join `aulas` `a` on(`sp`.`aula_id` = `a`.`aula_id`))
;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
SET FOREIGN_KEY_CHECKS = 1;