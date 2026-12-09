# Diccionario de Datos - Aula Virtual

## Tabla: USUARIOS
**Descripción:** Tabla principal que almacena información de todos los usuarios del sistema

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| usuario_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único del usuario |
| dni | VARCHAR | 8 | NO | UNIQUE | - | Documento Nacional de Identidad |
| nombres | VARCHAR | 100 | NO | - | - | Nombres del usuario |
| apellidos | VARCHAR | 100 | NO | - | - | Apellidos del usuario |
| correo | VARCHAR | 100 | NO | UNIQUE | - | Correo electrónico único |
| telefono | VARCHAR | 15 | SÍ | - | NULL | Número telefónico |
| direccion | VARCHAR | 255 | SÍ | - | NULL | Dirección de domicilio |
| password_hash | VARCHAR | 255 | NO | - | - | Contraseña cifrada |
| salt | VARCHAR | 50 | NO | - | - | Salt para cifrado de contraseña |
| rol_id | INT | 11 | NO | FK | - | Referencia a tabla roles |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo (1/0) |
| fecha_creacion | TIMESTAMP | - | NO | - | CURRENT_TIMESTAMP | Fecha de creación del registro |
| ultimo_acceso | TIMESTAMP | - | SÍ | - | NULL | Última fecha de acceso al sistema |

## Tabla: ROLES
**Descripción:** Catálogo de roles disponibles en el sistema

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| rol_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único del rol |
| nombre | VARCHAR | 50 | NO | - | - | Nombre del rol |
| descripcion | TEXT | - | SÍ | - | NULL | Descripción detallada del rol |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

**Datos de ejemplo:**
- 1: Administrador
- 2: Director  
- 3: Docente
- 4: Estudiante
- 5: Padre de Familia
- 6: Secretaria
- 7: Psicólogo

## Tabla: ESTUDIANTES
**Descripción:** Información específica de usuarios estudiantes

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| estudiante_id | INT | 11 | NO | PK, FK | - | Referencia a usuarios.usuario_id |
| fecha_nacimiento | DATE | - | SÍ | - | NULL | Fecha de nacimiento |
| genero | VARCHAR | 10 | SÍ | - | NULL | Género (M/F) |
| seccion_id | INT | 11 | SÍ | FK | NULL | Referencia a secciones |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

## Tabla: DOCENTES
**Descripción:** Información específica de usuarios docentes

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| docente_id | INT | 11 | NO | PK, FK | - | Referencia a usuarios.usuario_id |
| especialidad | VARCHAR | 100 | SÍ | - | NULL | Especialidad del docente |
| condicion_laboral | ENUM | - | SÍ | - | 'NOMBRADO' | NOMBRADO/CONTRATADO |
| horas_semanales | INT | 11 | SÍ | - | 40 | Horas de trabajo semanales |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

## Tabla: PSICOLOGOS
**Descripción:** Información específica de psicólogos (especialización de docentes)

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| psicologo_id | INT | 11 | NO | PK, FK | - | Referencia a docentes.docente_id |
| numero_colegiatura | VARCHAR | 20 | SÍ | - | NULL | Número de colegiatura profesional |
| especialidades | TEXT | - | SÍ | - | NULL | Especialidades del psicólogo |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

## Tabla: GRADOS
**Descripción:** Catálogo de grados académicos

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| grado_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único del grado |
| nombre | VARCHAR | 50 | NO | - | - | Nombre del grado |
| descripcion | TEXT | - | SÍ | - | NULL | Descripción del grado |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

## Tabla: SECCIONES
**Descripción:** Secciones dentro de cada grado

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| seccion_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único de la sección |
| nombre | VARCHAR | 10 | NO | - | - | Nombre de la sección (A, B, C, etc.) |
| grado_id | INT | 11 | NO | FK | - | Referencia a grados |
| capacidad | INT | 11 | SÍ | - | 30 | Capacidad máxima de estudiantes |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

## Tabla: CURSOS
**Descripción:** Catálogo de cursos/materias

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| curso_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único del curso |
| nombre | VARCHAR | 100 | NO | - | - | Nombre del curso |
| descripcion | TEXT | - | SÍ | - | NULL | Descripción del curso |
| horas_semanales | INT | 11 | SÍ | - | 2 | Horas semanales del curso |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

## Tabla: CURSOSGRADOS
**Descripción:** Relación muchos a muchos entre cursos y grados

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| curso_grado_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único |
| curso_id | INT | 11 | NO | FK | - | Referencia a cursos |
| grado_id | INT | 11 | NO | FK | - | Referencia a grados |

## Tabla: ASIGNACIONDOCENTE
**Descripción:** Asignación de docentes a cursos y secciones

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| asignacion_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único |
| docente_id | INT | 11 | NO | FK | - | Referencia a docentes |
| curso_grado_id | INT | 11 | NO | FK | - | Referencia a cursosgrados |
| seccion_id | INT | 11 | NO | FK | - | Referencia a secciones |
| anio_escolar | YEAR | 4 | NO | - | - | Año escolar |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

## Tabla: AULAS
**Descripción:** Catálogo de aulas y espacios físicos

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| aula_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único del aula |
| nombre | VARCHAR | 50 | NO | - | - | Nombre del aula |
| tipo | ENUM | - | SÍ | - | 'REGULAR' | REGULAR/CONSULTA_PSICOLOGICA/LABORATORIO/AUDITORIO |
| capacidad | INT | 11 | SÍ | - | NULL | Capacidad del aula |
| descripcion | TEXT | - | SÍ | - | NULL | Descripción del aula |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |

## Tabla: HORARIOS
**Descripción:** Horarios de clases

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| horario_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único |
| seccion_id | INT | 11 | NO | FK | - | Referencia a secciones |
| curso_grado_id | INT | 11 | NO | FK | - | Referencia a cursosgrados |
| docente_id | INT | 11 | NO | FK | - | Referencia a usuarios (docente) |
| aula_id | INT | 11 | NO | FK | - | Referencia a aulas |
| dia_semana | ENUM | - | NO | - | - | LUNES/MARTES/MIÉRCOLES/JUEVES/VIERNES/SÁBADO/DOMINGO |
| hora_inicio | TIME | - | NO | - | - | Hora de inicio |
| hora_fin | TIME | - | NO | - | - | Hora de fin |
| anio_escolar | YEAR | 4 | NO | - | - | Año escolar |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |
| fecha_creacion | TIMESTAMP | - | NO | - | CURRENT_TIMESTAMP | Fecha de creación |

## Tabla: ASISTENCIA
**Descripción:** Registro de asistencia de estudiantes

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| asistencia_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único |
| estudiante_id | INT | 11 | NO | FK | - | Referencia a estudiantes |
| curso_grado_id | INT | 11 | NO | FK | - | Referencia a cursosgrados |
| fecha | DATE | - | NO | - | - | Fecha de la clase |
| estado | ENUM | - | NO | - | - | ASISTIO/TARDANZA/FALTA/JUSTIFICADO |
| observaciones | TEXT | - | SÍ | - | NULL | Observaciones adicionales |
| registrado_por | INT | 11 | NO | FK | - | Usuario que registró |
| fecha_registro | TIMESTAMP | - | NO | - | CURRENT_TIMESTAMP | Fecha de registro |

## Tabla: CALIFICACIONES
**Descripción:** Calificaciones de estudiantes

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| calificacion_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único |
| estudiante_id | INT | 11 | NO | FK | - | Referencia a estudiantes |
| curso_grado_id | INT | 11 | NO | FK | - | Referencia a cursosgrados |
| tipo_evaluacion | VARCHAR | 50 | NO | - | - | Tipo de evaluación |
| nota | DECIMAL | 5,2 | NO | - | - | Nota obtenida (0-20) |
| fecha_evaluacion | DATE | - | NO | - | - | Fecha de evaluación |
| observaciones | TEXT | - | SÍ | - | NULL | Observaciones |
| registrado_por | INT | 11 | NO | FK | - | Usuario que registró |
| fecha_registro | TIMESTAMP | - | NO | - | CURRENT_TIMESTAMP | Fecha de registro |

## Tabla: TAREAS
**Descripción:** Tareas asignadas a los estudiantes

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| tarea_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único |
| titulo | VARCHAR | 255 | NO | - | - | Título de la tarea |
| descripcion | TEXT | - | SÍ | - | NULL | Descripción detallada |
| curso_grado_id | INT | 11 | NO | FK | - | Referencia a cursosgrados |
| fecha_asignacion | DATETIME | - | NO | - | - | Fecha de asignación |
| fecha_entrega | DATETIME | - | NO | - | - | Fecha límite de entrega |
| tipo_evaluacion | ENUM | - | SÍ | - | 'TAREA' | TAREA/PROYECTO/INVESTIGACION/ENSAYO/PRACTICA |
| puntaje_maximo | INT | 11 | SÍ | - | 20 | Puntaje máximo |
| estado | TINYINT | 1 | SÍ | - | 1 | Estado activo/inactivo |
| creado_por | INT | 11 | NO | FK | - | Usuario que creó la tarea |
| fecha_creacion | TIMESTAMP | - | NO | - | CURRENT_TIMESTAMP | Fecha de creación |

## Tabla: ENTREGASTAREAS
**Descripción:** Entregas de tareas por estudiantes

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| entrega_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único |
| tarea_id | INT | 11 | NO | FK | - | Referencia a tareas |
| estudiante_id | INT | 11 | NO | FK | - | Referencia a estudiantes |
| fecha_entrega | DATETIME | - | NO | - | - | Fecha de entrega |
| url_archivo | VARCHAR | 255 | SÍ | - | NULL | URL del archivo entregado |
| comentario | TEXT | - | SÍ | - | NULL | Comentario del estudiante |
| calificacion | DECIMAL | 5,2 | SÍ | - | NULL | Calificación obtenida |
| observaciones | TEXT | - | SÍ | - | NULL | Observaciones del docente |
| fecha_calificacion | DATETIME | - | SÍ | - | NULL | Fecha de calificación |

## Tabla: LOGS
**Descripción:** Registro de auditoría del sistema

| Campo | Tipo | Longitud | Nulo | Clave | Default | Descripción |
|-------|------|----------|------|-------|---------|-------------|
| log_id | INT | 11 | NO | PK | AUTO_INCREMENT | Identificador único |
| usuario_id | INT | 11 | SÍ | FK | NULL | Usuario que realizó la acción |
| accion | VARCHAR | 255 | NO | - | - | Descripción de la acción |
| tabla_afectada | VARCHAR | 50 | SÍ | - | NULL | Tabla afectada |
| registro_afectado | INT | 11 | SÍ | - | NULL | ID del registro afectado |
| fecha_registro | TIMESTAMP | - | NO | - | CURRENT_TIMESTAMP | Fecha del evento |
| ip_origen | VARCHAR | 45 | SÍ | - | NULL | Dirección IP de origen |

## Restricciones de Integridad

### Claves Primarias
- Todas las tablas tienen clave primaria auto-incremental
- usuarios.usuario_id es la clave principal del sistema

### Claves Foráneas
- rol_id → roles(rol_id)
- estudiante_id → usuarios(usuario_id) ON DELETE CASCADE
- docente_id → usuarios(usuario_id) ON DELETE CASCADE
- psicologo_id → docentes(docente_id) ON DELETE CASCADE
- seccion_id → secciones(seccion_id)
- grado_id → grados(grado_id)
- curso_id → cursos(curso_id)

### Restricciones UNIQUE
- usuarios.dni UNIQUE
- usuarios.correo UNIQUE

### Restricciones CHECK
- calificaciones.nota BETWEEN 0 AND 20
- entregastareas.calificacion BETWEEN 0 AND 20

### Triggers Activos
1. **after_usuario_insert**: Registra creación en logs
2. **after_usuario_login**: Registra acceso en logs  
3. **before_usuario_delete**: Registra eliminación en logs
4. **before_calificacion_insert**: Valida rango de notas
5. **after_tarea_insert**: Notifica a estudiantes

### Procedimientos Almacenados
1. **sp_agendar_sesion_psicologia**: Gestiona citas psicológicas
2. **sp_entregar_tarea**: Procesa entregas de tareas
3. **sp_generar_reporte_notas**: Genera reportes académicos
4. **sp_registrar_asistencia_masiva**: Registro masivo de asistencia