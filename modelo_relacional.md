# Modelo Relacional - Aula Virtual

## Entidades y Relaciones

### 1. USUARIOS (Entidad Principal)
- **usuario_id** (PK) - INT AUTO_INCREMENT
- dni - VARCHAR(8) UNIQUE NOT NULL
- nombres - VARCHAR(100) NOT NULL
- apellidos - VARCHAR(100) NOT NULL
- correo - VARCHAR(100) UNIQUE NOT NULL
- telefono - VARCHAR(15)
- direccion - VARCHAR(255)
- password_hash - VARCHAR(255) NOT NULL
- salt - VARCHAR(50) NOT NULL
- **rol_id** (FK) → roles.rol_id
- estado - TINYINT(1) DEFAULT 1
- fecha_creacion - TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- ultimo_acceso - TIMESTAMP

### 2. ROLES
- **rol_id** (PK) - INT AUTO_INCREMENT
- nombre - VARCHAR(50) NOT NULL
- descripcion - TEXT
- estado - TINYINT(1) DEFAULT 1

### 3. ESTUDIANTES (Especialización de Usuario)
- **estudiante_id** (PK, FK) → usuarios.usuario_id
- fecha_nacimiento - DATE
- genero - VARCHAR(10)
- **seccion_id** (FK) → secciones.seccion_id
- estado - TINYINT(1) DEFAULT 1

### 4. DOCENTES (Especialización de Usuario)
- **docente_id** (PK, FK) → usuarios.usuario_id
- especialidad - VARCHAR(100)
- condicion_laboral - ENUM('NOMBRADO', 'CONTRATADO') DEFAULT 'NOMBRADO'
- horas_semanales - INT DEFAULT 40
- estado - TINYINT(1) DEFAULT 1

### 5. PSICOLOGOS (Especialización de Docente)
- **psicologo_id** (PK, FK) → docentes.docente_id
- numero_colegiatura - VARCHAR(20)
- especialidades - TEXT
- estado - TINYINT(1) DEFAULT 1

### 6. GRADOS
- **grado_id** (PK) - INT AUTO_INCREMENT
- nombre - VARCHAR(50) NOT NULL
- descripcion - TEXT
- estado - TINYINT(1) DEFAULT 1

### 7. SECCIONES
- **seccion_id** (PK) - INT AUTO_INCREMENT
- nombre - VARCHAR(10) NOT NULL
- **grado_id** (FK) → grados.grado_id
- capacidad - INT DEFAULT 30
- estado - TINYINT(1) DEFAULT 1

### 8. CURSOS
- **curso_id** (PK) - INT AUTO_INCREMENT
- nombre - VARCHAR(100) NOT NULL
- descripcion - TEXT
- horas_semanales - INT DEFAULT 2
- estado - TINYINT(1) DEFAULT 1

### 9. CURSOSGRADOS (Relación N:M entre Cursos y Grados)
- **curso_grado_id** (PK) - INT AUTO_INCREMENT
- **curso_id** (FK) → cursos.curso_id
- **grado_id** (FK) → grados.grado_id

### 10. ASIGNACIONDOCENTE
- **asignacion_id** (PK) - INT AUTO_INCREMENT
- **docente_id** (FK) → docentes.docente_id
- **curso_grado_id** (FK) → cursosgrados.curso_grado_id
- **seccion_id** (FK) → secciones.seccion_id
- anio_escolar - YEAR NOT NULL
- estado - TINYINT(1) DEFAULT 1

### 11. AULAS
- **aula_id** (PK) - INT AUTO_INCREMENT
- nombre - VARCHAR(50) NOT NULL
- tipo - ENUM('REGULAR', 'CONSULTA_PSICOLOGICA', 'LABORATORIO', 'AUDITORIO') DEFAULT 'REGULAR'
- capacidad - INT
- descripcion - TEXT
- estado - TINYINT(1) DEFAULT 1

### 12. HORARIOS
- **horario_id** (PK) - INT AUTO_INCREMENT
- **seccion_id** (FK) → secciones.seccion_id
- **curso_grado_id** (FK) → cursosgrados.curso_grado_id
- **docente_id** (FK) → usuarios.usuario_id
- **aula_id** (FK) → aulas.aula_id
- dia_semana - ENUM('LUNES', 'MARTES', 'MIÉRCOLES', 'JUEVES', 'VIERNES', 'SÁBADO', 'DOMINGO')
- hora_inicio - TIME NOT NULL
- hora_fin - TIME NOT NULL
- anio_escolar - YEAR NOT NULL
- estado - TINYINT(1) DEFAULT 1
- fecha_creacion - TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 13. ASISTENCIA
- **asistencia_id** (PK) - INT AUTO_INCREMENT
- **estudiante_id** (FK) → estudiantes.estudiante_id
- **curso_grado_id** (FK) → cursosgrados.curso_grado_id
- fecha - DATE NOT NULL
- estado - ENUM('ASISTIO', 'TARDANZA', 'FALTA', 'JUSTIFICADO')
- observaciones - TEXT
- **registrado_por** (FK) → usuarios.usuario_id
- fecha_registro - TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 14. CALIFICACIONES
- **calificacion_id** (PK) - INT AUTO_INCREMENT
- **estudiante_id** (FK) → estudiantes.estudiante_id
- **curso_grado_id** (FK) → cursosgrados.curso_grado_id
- tipo_evaluacion - VARCHAR(50) NOT NULL
- nota - DECIMAL(5,2) NOT NULL (CHECK: 0-20)
- fecha_evaluacion - DATE NOT NULL
- observaciones - TEXT
- **registrado_por** (FK) → usuarios.usuario_id
- fecha_registro - TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 15. TAREAS
- **tarea_id** (PK) - INT AUTO_INCREMENT
- titulo - VARCHAR(255) NOT NULL
- descripcion - TEXT
- **curso_grado_id** (FK) → cursosgrados.curso_grado_id
- fecha_asignacion - DATETIME NOT NULL
- fecha_entrega - DATETIME NOT NULL
- tipo_evaluacion - ENUM('TAREA', 'PROYECTO', 'INVESTIGACION', 'ENSAYO', 'PRACTICA') DEFAULT 'TAREA'
- puntaje_maximo - INT DEFAULT 20
- estado - TINYINT(1) DEFAULT 1
- **creado_por** (FK) → usuarios.usuario_id
- fecha_creacion - TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 16. ENTREGASTAREAS
- **entrega_id** (PK) - INT AUTO_INCREMENT
- **tarea_id** (FK) → tareas.tarea_id
- **estudiante_id** (FK) → estudiantes.estudiante_id
- fecha_entrega - DATETIME NOT NULL
- url_archivo - VARCHAR(255)
- comentario - TEXT
- calificacion - DECIMAL(5,2) (CHECK: 0-20)
- observaciones - TEXT
- fecha_calificacion - DATETIME

### 17. MATERIALES
- **material_id** (PK) - INT AUTO_INCREMENT
- titulo - VARCHAR(255) NOT NULL
- descripcion - TEXT
- **curso_grado_id** (FK) → cursosgrados.curso_grado_id
- tipo_material - ENUM('DOCUMENTO', 'VIDEO', 'AUDIO', 'ENLACE', 'IMAGEN') DEFAULT 'DOCUMENTO'
- url_archivo - VARCHAR(255)
- **subido_por** (FK) → usuarios.usuario_id
- fecha_subida - TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- estado - TINYINT(1) DEFAULT 1

### 18. MENSAJES
- **mensaje_id** (PK) - INT AUTO_INCREMENT
- **remitente_id** (FK) → usuarios.usuario_id
- **destinatario_id** (FK) → usuarios.usuario_id
- asunto - VARCHAR(255) NOT NULL
- contenido - TEXT NOT NULL
- fecha_envio - TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- leido - TINYINT(1) DEFAULT 0
- estado - TINYINT(1) DEFAULT 1

### 19. NOTIFICACIONES
- **notificacion_id** (PK) - INT AUTO_INCREMENT
- **usuario_id** (FK) → usuarios.usuario_id
- titulo - VARCHAR(255) NOT NULL
- mensaje - TEXT NOT NULL
- tipo - ENUM('GENERAL', 'TAREA', 'CALIFICACION', 'SESION_PSICOLOGICA', 'EVENTO') DEFAULT 'GENERAL'
- estado - ENUM('NO_LEIDA', 'LEIDA', 'ARCHIVADA') DEFAULT 'NO_LEIDA'
- fecha_creacion - TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 20. EVENTOS
- **evento_id** (PK) - INT AUTO_INCREMENT
- titulo - VARCHAR(255) NOT NULL
- descripcion - TEXT
- fecha_inicio - DATETIME NOT NULL
- fecha_fin - DATETIME
- tipo - ENUM('ACADEMICO', 'DEPORTIVO', 'CULTURAL', 'ADMINISTRATIVO') DEFAULT 'ACADEMICO'
- **creado_por** (FK) → usuarios.usuario_id
- fecha_creacion - TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- estado - TINYINT(1) DEFAULT 1

### 21. TUTORIAS
- **tutoria_id** (PK) - INT AUTO_INCREMENT
- **docente_id** (FK) → docentes.docente_id
- **grado_id** (FK) → grados.grado_id
- **seccion_id** (FK) → secciones.seccion_id
- anio_escolar - YEAR NOT NULL

### 22. REGISTROSTUTORIAS
- **registro_id** (PK) - INT AUTO_INCREMENT
- **tutoria_id** (FK) → tutorias.tutoria_id
- fecha - DATE NOT NULL
- tema - VARCHAR(255) NOT NULL
- descripcion - TEXT
- observaciones - TEXT
- fecha_registro - TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 23. SESIONESPSICOLOGICAS
- **sesion_id** (PK) - INT AUTO_INCREMENT
- **estudiante_id** (FK) → estudiantes.estudiante_id
- **psicologo_id** (FK) → psicologos.psicologo_id
- fecha_inicio - DATETIME NOT NULL
- fecha_fin - DATETIME NOT NULL
- tipo_sesion - ENUM('EVALUACIÓN', 'SEGUIMIENTO', 'ORIENTACIÓN', 'EMERGENCIA')
- estado - ENUM('PLANIFICADA', 'REALIZADA', 'CANCELADA', 'REPROGRAMADA') DEFAULT 'PLANIFICADA'
- motivo - TEXT
- observaciones - TEXT
- recomendaciones - TEXT
- **aula_id** (FK) → aulas.aula_id

### 24. DISPONIBILIDADPSICOLOGO
- **disponibilidad_id** (PK) - INT AUTO_INCREMENT
- **psicologo_id** (FK) → psicologos.psicologo_id
- dia_semana - ENUM('LUNES', 'MARTES', 'MIÉRCOLES', 'JUEVES', 'VIERNES', 'SÁBADO', 'DOMINGO')
- hora_inicio - TIME NOT NULL
- hora_fin - TIME NOT NULL
- tipo - ENUM('ATENCION', 'DISPONIBLE', 'OCUPADO') DEFAULT 'DISPONIBLE'
- estado - TINYINT(1) DEFAULT 1

### 25. LOGS (Auditoría)
- **log_id** (PK) - INT AUTO_INCREMENT
- **usuario_id** (FK) → usuarios.usuario_id
- accion - VARCHAR(255) NOT NULL
- tabla_afectada - VARCHAR(50)
- registro_afectado - INT
- fecha_registro - TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- ip_origen - VARCHAR(45)

## Relaciones Principales

### Jerarquía de Usuario:
```
USUARIOS (1) ←--→ (1) ROLES
    ↓
ESTUDIANTES (especialización)
    ↓
DOCENTES (especialización)
    ↓
PSICOLOGOS (especialización de Docente)
```

### Estructura Académica:
```
GRADOS (1) ←--→ (N) SECCIONES (1) ←--→ (N) ESTUDIANTES
CURSOS (N) ←--→ (N) GRADOS (mediante CURSOSGRADOS)
ASIGNACIONDOCENTE relaciona: DOCENTE + CURSO_GRADO + SECCION
```

### Gestión de Clases:
```
HORARIOS relaciona: SECCION + CURSO_GRADO + DOCENTE + AULA
ASISTENCIA relaciona: ESTUDIANTE + CURSO_GRADO + fecha
CALIFICACIONES relaciona: ESTUDIANTE + CURSO_GRADO + evaluación
```

### Sistema de Tareas:
```
TAREAS (1) ←--→ (N) ENTREGASTAREAS
TAREAS pertenece a CURSO_GRADO
ENTREGASTAREAS pertenece a ESTUDIANTE
```

### Sistema Psicológico:
```
PSICOLOGOS (1) ←--→ (N) DISPONIBILIDADPSICOLOGO
PSICOLOGOS (1) ←--→ (N) SESIONESPSICOLOGICAS (N) ←--→ (1) ESTUDIANTES
SESIONESPSICOLOGICAS puede usar AULAS
```

### Comunicación:
```
USUARIOS (1) ←--→ (N) MENSAJES (como remitente)
USUARIOS (1) ←--→ (N) MENSAJES (como destinatario)
USUARIOS (1) ←--→ (N) NOTIFICACIONES
```

## Triggers Implementados

1. **after_usuario_insert**: Registra creación de usuario en logs
2. **after_usuario_login**: Registra inicio de sesión en logs
3. **before_usuario_delete**: Registra eliminación de usuario en logs
4. **before_calificacion_insert**: Valida que nota esté entre 0-20
5. **after_tarea_insert**: Crea notificaciones para estudiantes del curso

## Procedimientos Almacenados

1. **sp_agendar_sesion_psicologia**: Gestiona programación de sesiones psicológicas
2. **sp_entregar_tarea**: Procesa entrega de tareas y notifica al docente
3. **sp_generar_reporte_notas**: Genera reporte de calificaciones por estudiante
4. **sp_registrar_asistencia_masiva**: Registra asistencia para todo un curso

## Restricciones y Validaciones

- DNI y correo únicos en usuarios
- Calificaciones entre 0 y 20
- Estados booleanos para activar/desactivar registros
- Cascadas en eliminaciones para mantener integridad
- Fechas de entrega posteriores a asignación en tareas