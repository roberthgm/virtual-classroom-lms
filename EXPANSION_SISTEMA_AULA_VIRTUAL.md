# EXPANSIÓN SISTEMA AULA VIRTUAL - PLAN COMPLETO DE IMPLEMENTACIÓN

## 📋 RESUMEN EJECUTIVO

Este documento detalla la expansión del Sistema Aula Virtual para incluir:
- **Docentes con rol dual** (Docente/Coordinador de Área)
- **Auxiliares especializados** por sectores con control de asistencia y mensajería
- **Psicólogo con acceso completo** y mediación de reportes
- **Sistema de citaciones** a apoderados
- **Login con selector de rol** para usuarios duales

---

## 🎯 NUEVOS ROLES Y RESPONSABILIDADES

### **1. DOCENTE/COORDINADOR (Rol Dual)**
```
ÁREAS DE COORDINACIÓN:
├── TUTORÍA
├── CIENCIAS
├── LETRAS
└── SOCIALES

FUNCIONALIDADES:
├── MODO DOCENTE:
│   ├── Gestión de sus cursos asignados
│   ├── Calificaciones y materiales
│   ├── Tareas y evaluaciones
│   └── Control de asistencia de sus estudiantes
└── MODO COORDINADOR:
    ├── Supervisión pedagógica del área
    ├── Reportes de rendimiento del área
    ├── Coordinación entre docentes del área
    ├── Evaluación de metodologías
    └── Planificación curricular del área
```

### **2. AUXILIAR ESPECIALIZADO**
```
DIVISIÓN POR SECTORES:
├── AUXILIAR 1: Grados 1A, 1B, 2A, 2B, 3A
└── AUXILIAR 2: Grados 3B, 4A, 4B, 5A, 5B, 5C

FUNCIONALIDADES:
├── Control de asistencia de su sector
├── Mensajería masiva a estudiantes
├── Reportes disciplinarios
├── Comunicación con apoderados
├── Seguimiento de estudiantes problemáticos
└── Coordinación con docentes de su sector
```

### **3. PSICÓLOGO INTEGRAL**
```
ACCESOS COMPLETOS:
├── Información de todos los estudiantes
├── Información de todos los docentes
├── Historial académico completo
├── Reportes y quejas del sistema
└── Datos de apoderados y familias

FUNCIONALIDADES:
├── Mediación de reportes y conflictos
├── Citaciones a apoderados
├── Seguimiento psicológico
├── Evaluaciones psicopedagógicas
├── Informes de intervención
├── Coordinación con auxiliares y docentes
└── Atención de casos críticos
```

---

## 🗄️ MODIFICACIONES DE BASE DE DATOS

### **A. NUEVAS TABLAS A CREAR**

#### **1. Tabla: coordinadores_area**
```sql
CREATE TABLE coordinadores_area (
    coordinador_id INT PRIMARY KEY AUTO_INCREMENT,
    docente_id INT NOT NULL,
    area ENUM('TUTORIA', 'CIENCIAS', 'LETRAS', 'SOCIALES') NOT NULL,
    estado TINYINT DEFAULT 1,
    fecha_asignacion DATE NOT NULL,
    fecha_fin DATE NULL,
    descripcion TEXT NULL,
    objetivos TEXT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (docente_id) REFERENCES usuarios(usuario_id) ON DELETE CASCADE,
    UNIQUE KEY unique_area_activa (area, estado)
);
```

#### **2. Tabla: auxiliares_sectores**
```sql
CREATE TABLE auxiliares_sectores (
    asignacion_id INT PRIMARY KEY AUTO_INCREMENT,
    auxiliar_id INT NOT NULL,
    grado_id INT NOT NULL,
    seccion_id INT NOT NULL,
    estado TINYINT DEFAULT 1,
    fecha_asignacion DATE NOT NULL,
    fecha_fin DATE NULL,
    observaciones TEXT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (auxiliar_id) REFERENCES usuarios(usuario_id) ON DELETE CASCADE,
    FOREIGN KEY (grado_id) REFERENCES grados(grado_id),
    FOREIGN KEY (seccion_id) REFERENCES secciones(seccion_id),
    UNIQUE KEY unique_sector_auxiliar (grado_id, seccion_id, estado)
);
```

#### **3. Tabla: mensajes_auxiliar**
```sql
CREATE TABLE mensajes_auxiliar (
    mensaje_id INT PRIMARY KEY AUTO_INCREMENT,
    auxiliar_id INT NOT NULL,
    destinatario_tipo ENUM('ESTUDIANTE', 'GRADO', 'SECCION', 'SECTOR', 'TODOS') NOT NULL,
    destinatario_id INT NULL,
    grado_id INT NULL,
    seccion_id INT NULL,
    titulo VARCHAR(200) NOT NULL,
    contenido TEXT NOT NULL,
    adjunto_url VARCHAR(500) NULL,
    fecha_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_programada DATETIME NULL,
    estado ENUM('BORRADOR', 'ENVIADO', 'PROGRAMADO', 'CANCELADO') DEFAULT 'ENVIADO',
    prioridad ENUM('BAJA', 'NORMAL', 'ALTA', 'URGENTE') DEFAULT 'NORMAL',
    leido_por JSON NULL,
    FOREIGN KEY (auxiliar_id) REFERENCES usuarios(usuario_id) ON DELETE CASCADE,
    FOREIGN KEY (destinatario_id) REFERENCES usuarios(usuario_id),
    FOREIGN KEY (grado_id) REFERENCES grados(grado_id),
    FOREIGN KEY (seccion_id) REFERENCES secciones(seccion_id),
    INDEX idx_fecha_envio (fecha_envio),
    INDEX idx_destinatario (destinatario_tipo, destinatario_id)
);
```

#### **4. Tabla: citaciones_psicologo**
```sql
CREATE TABLE citaciones_psicologo (
    citacion_id INT PRIMARY KEY AUTO_INCREMENT,
    psicologo_id INT NOT NULL,
    estudiante_id INT NOT NULL,
    apoderado_id INT NOT NULL,
    motivo TEXT NOT NULL,
    tipo_citacion ENUM('INDIVIDUAL', 'GRUPAL', 'FAMILIAR', 'URGENTE') DEFAULT 'INDIVIDUAL',
    fecha_citacion DATE NOT NULL,
    hora_citacion TIME NOT NULL,
    duracion_estimada INT DEFAULT 60,
    lugar VARCHAR(100) DEFAULT 'Oficina de Psicología',
    estado ENUM('PROGRAMADA', 'CONFIRMADA', 'REALIZADA', 'CANCELADA', 'REPROGRAMADA', 'NO_ASISTIO') DEFAULT 'PROGRAMADA',
    observaciones_previa TEXT NULL,
    resultado_cita TEXT NULL,
    recomendaciones TEXT NULL,
    proxima_cita DATE NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (psicologo_id) REFERENCES usuarios(usuario_id) ON DELETE CASCADE,
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(usuario_id),
    FOREIGN KEY (apoderado_id) REFERENCES apoderados(apoderado_id),
    INDEX idx_fecha_citacion (fecha_citacion),
    INDEX idx_estado (estado)
);
```

#### **5. Tabla: seguimiento_psicologico**
```sql
CREATE TABLE seguimiento_psicologico (
    seguimiento_id INT PRIMARY KEY AUTO_INCREMENT,
    psicologo_id INT NOT NULL,
    estudiante_id INT NOT NULL,
    tipo_intervencion ENUM('EVALUACION_INICIAL', 'SESION_INDIVIDUAL', 'SESION_GRUPAL', 'SEGUIMIENTO', 'ORIENTACION', 'CRISIS', 'EVALUACION_FINAL') NOT NULL,
    fecha_sesion DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    duracion_minutos INT DEFAULT 45,
    objetivo_sesion TEXT NOT NULL,
    actividades_realizadas TEXT NOT NULL,
    observaciones TEXT NOT NULL,
    estado_emocional ENUM('ESTABLE', 'ANSIOSO', 'DEPRIMIDO', 'AGRESIVO', 'RETRAIDO', 'OTRO') DEFAULT 'ESTABLE',
    avances TEXT NULL,
    dificultades TEXT NULL,
    recomendaciones TEXT NULL,
    tareas_asignadas TEXT NULL,
    proxima_sesion DATE NULL,
    derivacion_necesaria TINYINT DEFAULT 0,
    derivacion_detalle TEXT NULL,
    estado TINYINT DEFAULT 1,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (psicologo_id) REFERENCES usuarios(usuario_id) ON DELETE CASCADE,
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(usuario_id),
    INDEX idx_fecha_sesion (fecha_sesion),
    INDEX idx_estudiante (estudiante_id)
);
```

#### **6. Tabla: mediacion_reportes**
```sql
CREATE TABLE mediacion_reportes (
    mediacion_id INT PRIMARY KEY AUTO_INCREMENT,
    psicologo_id INT NOT NULL,
    reporte_id INT NOT NULL,
    fecha_asignacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('ASIGNADO', 'EN_REVISION', 'EN_PROCESO', 'MEDIANDO', 'RESUELTO', 'DERIVADO', 'CERRADO') DEFAULT 'ASIGNADO',
    prioridad ENUM('BAJA', 'MEDIA', 'ALTA', 'URGENTE', 'CRITICA') DEFAULT 'MEDIA',
    plan_intervencion TEXT NULL,
    acciones_tomadas TEXT NULL,
    personas_involucradas JSON NULL,
    sesiones_realizadas INT DEFAULT 0,
    fecha_primera_intervencion DATETIME NULL,
    fecha_resolucion DATETIME NULL,
    resultado ENUM('RESUELTO_SATISFACTORIO', 'RESUELTO_PARCIAL', 'DERIVADO_DIRECCION', 'DERIVADO_EXTERNO', 'SIN_RESOLUCION') NULL,
    observaciones_finales TEXT NULL,
    seguimiento_necesario TINYINT DEFAULT 0,
    fecha_seguimiento DATE NULL,
    FOREIGN KEY (psicologo_id) REFERENCES usuarios(usuario_id) ON DELETE CASCADE,
    FOREIGN KEY (reporte_id) REFERENCES reportes(reporte_id),
    INDEX idx_estado (estado),
    INDEX idx_prioridad (prioridad),
    INDEX idx_fecha_asignacion (fecha_asignacion)
);
```

#### **7. Tabla: notificaciones_sistema**
```sql
CREATE TABLE notificaciones_sistema (
    notificacion_id INT PRIMARY KEY AUTO_INCREMENT,
    remitente_id INT NOT NULL,
    destinatario_id INT NOT NULL,
    tipo ENUM('MENSAJE', 'CITACION', 'REPORTE', 'ASISTENCIA', 'CALIFICACION', 'SISTEMA') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    contenido TEXT NOT NULL,
    enlace_accion VARCHAR(500) NULL,
    fecha_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_leida DATETIME NULL,
    estado ENUM('ENVIADA', 'LEIDA', 'ARCHIVADA') DEFAULT 'ENVIADA',
    prioridad ENUM('BAJA', 'NORMAL', 'ALTA', 'URGENTE') DEFAULT 'NORMAL',
    FOREIGN KEY (remitente_id) REFERENCES usuarios(usuario_id),
    FOREIGN KEY (destinatario_id) REFERENCES usuarios(usuario_id),
    INDEX idx_destinatario_estado (destinatario_id, estado),
    INDEX idx_fecha_envio (fecha_envio)
);
```

#### **8. Tabla: areas_curriculares**
```sql
CREATE TABLE areas_curriculares (
    area_id INT PRIMARY KEY AUTO_INCREMENT,
    nombre ENUM('TUTORIA', 'CIENCIAS', 'LETRAS', 'SOCIALES') NOT NULL UNIQUE,
    descripcion TEXT NOT NULL,
    coordinador_id INT NULL,
    objetivos TEXT NULL,
    metodologia TEXT NULL,
    recursos TEXT NULL,
    estado TINYINT DEFAULT 1,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (coordinador_id) REFERENCES usuarios(usuario_id)
);
```

### **B. MODIFICACIONES A TABLAS EXISTENTES**

#### **1. Tabla usuarios - Agregar campos para roles duales**
```sql
ALTER TABLE usuarios 
ADD COLUMN tiene_rol_dual TINYINT DEFAULT 0 AFTER rol,
ADD COLUMN rol_secundario ENUM('COORDINADOR', 'AUXILIAR_ESPECIALIZADO', 'PSICOLOGO_INTEGRAL') NULL AFTER tiene_rol_dual,
ADD COLUMN ultimo_login_rol VARCHAR(20) NULL AFTER rol_secundario,
ADD COLUMN preferencia_rol_inicial VARCHAR(20) NULL AFTER ultimo_login_rol;
```

#### **2. Tabla asistencia - Agregar campos de control**
```sql
ALTER TABLE asistencia 
ADD COLUMN tomada_por INT NULL AFTER observaciones,
ADD COLUMN metodo_registro ENUM('MANUAL', 'BIOMETRICO', 'QR', 'RFID') DEFAULT 'MANUAL' AFTER tomada_por,
ADD COLUMN ip_registro VARCHAR(45) NULL AFTER metodo_registro,
ADD COLUMN observaciones_auxiliar TEXT NULL AFTER ip_registro,
ADD FOREIGN KEY (tomada_por) REFERENCES usuarios(usuario_id);
```

#### **3. Tabla reportes - Agregar campos de mediación**
```sql
ALTER TABLE reportes 
ADD COLUMN asignado_psicologo INT NULL AFTER estado,
ADD COLUMN prioridad ENUM('BAJA', 'MEDIA', 'ALTA', 'URGENTE', 'CRITICA') DEFAULT 'MEDIA' AFTER asignado_psicologo,
ADD COLUMN fecha_asignacion DATETIME NULL AFTER prioridad,
ADD COLUMN requiere_mediacion TINYINT DEFAULT 0 AFTER fecha_asignacion,
ADD COLUMN tipo_conflicto ENUM('ACADEMICO', 'DISCIPLINARIO', 'SOCIAL', 'FAMILIAR', 'PSICOLOGICO', 'OTRO') NULL AFTER requiere_mediacion,
ADD COLUMN urgencia_nivel TINYINT DEFAULT 1 AFTER tipo_conflicto,
ADD FOREIGN KEY (asignado_psicologo) REFERENCES usuarios(usuario_id);
```

#### **4. Tabla cursos - Agregar área curricular**
```sql
ALTER TABLE cursos 
ADD COLUMN area_curricular ENUM('TUTORIA', 'CIENCIAS', 'LETRAS', 'SOCIALES') NULL AFTER descripcion,
ADD COLUMN coordinador_area INT NULL AFTER area_curricular,
ADD FOREIGN KEY (coordinador_area) REFERENCES usuarios(usuario_id);
```

#### **5. Tabla apoderados - Agregar campos de contacto**
```sql
ALTER TABLE apoderados 
ADD COLUMN telefono_trabajo VARCHAR(15) NULL AFTER telefono,
ADD COLUMN email_trabajo VARCHAR(100) NULL AFTER email,
ADD COLUMN horario_disponible VARCHAR(200) NULL AFTER email_trabajo,
ADD COLUMN preferencia_contacto ENUM('TELEFONO', 'EMAIL', 'WHATSAPP', 'PRESENCIAL') DEFAULT 'TELEFONO' AFTER horario_disponible,
ADD COLUMN autorizacion_citacion TINYINT DEFAULT 1 AFTER preferencia_contacto;
```

---

## 🏗️ ESTRUCTURA DE MÓDULOS Y ARCHIVOS

### **A. MODIFICACIONES AL SISTEMA DE LOGIN**

#### **1. Archivo: modules/auth/login.php (MODIFICAR)**
- Agregar detección de usuarios con rol dual
- Mostrar selector de rol para usuarios duales
- Mantener selección de rol en sesión

#### **2. Archivo: modules/auth/role_selector.php (NUEVO)**
- Interfaz para seleccionar entre roles disponibles
- Validación de permisos por rol
- Redirección al dashboard correspondiente

### **B. NUEVOS MÓDULOS A CREAR**

#### **1. Módulo Coordinador: modules/coordinator/**
```
coordinator/
├── dashboard.php                 # Panel principal del coordinador
├── area_overview.php            # Resumen del área curricular
├── teacher_supervision.php      # Supervisión de docentes del área
├── area_reports.php            # Reportes específicos del área
├── curriculum_planning.php      # Planificación curricular
├── methodology_evaluation.php   # Evaluación de metodologías
├── teacher_performance.php      # Rendimiento de docentes
├── student_area_analysis.php    # Análisis de estudiantes por área
├── resource_management.php      # Gestión de recursos del área
└── coordination_meetings.php    # Reuniones de coordinación
```

#### **2. Módulo Auxiliar Expandido: modules/auxiliar/**
```
auxiliar/
├── dashboard.php                # Panel principal (MODIFICAR)
├── sector_overview.php          # Resumen del sector asignado
├── attendance_control.php       # Control de asistencia masivo
├── student_messages.php         # Sistema de mensajería
├── student_management.php       # Gestión de estudiantes del sector
├── disciplinary_reports.php     # Reportes disciplinarios
├── parent_communication.php     # Comunicación con apoderados
├── sector_statistics.php        # Estadísticas del sector
├── daily_reports.php           # Reportes diarios
└── emergency_protocols.php      # Protocolos de emergencia
```

#### **3. Módulo Psicólogo Integral: modules/psicologo/**
```
psicologo/
├── dashboard.php                # Panel principal (MODIFICAR)
├── student_profiles.php         # Perfiles completos de estudiantes
├── teacher_information.php      # Información de docentes
├── report_mediation.php         # Mediación de reportes
├── parent_citations.php         # Sistema de citaciones
├── psychological_tracking.php   # Seguimiento psicológico
├── crisis_management.php        # Manejo de crisis
├── family_intervention.php      # Intervención familiar
├── group_sessions.php          # Sesiones grupales
├── evaluation_reports.php       # Reportes de evaluación
├── statistical_analysis.php     # Análisis estadísticos
└── external_referrals.php      # Derivaciones externas
```

### **C. MÓDULOS COMPARTIDOS**

#### **1. Módulo Shared: modules/shared/**
```
shared/
├── notifications.php           # Sistema de notificaciones
├── messages.php               # Mensajería interna
├── reports_common.php         # Reportes comunes
├── calendar_events.php        # Eventos de calendario
├── file_management.php        # Gestión de archivos
├── user_search.php           # Búsqueda de usuarios
├── data_export.php           # Exportación de datos
└── communication_tools.php    # Herramientas de comunicación
```

---

## 🔧 SCRIPTS SQL DE IMPLEMENTACIÓN

### **A. Script Principal: database_expansion.sql**
```sql
-- =====================================================
-- SCRIPT DE EXPANSIÓN - SISTEMA AULA VIRTUAL
-- Fecha: 2025-08-14
-- Versión: 2.0
-- =====================================================

USE bpuma_userMysql16;

-- PASO 1: CREAR NUEVAS TABLAS
-- (Ejecutar cada CREATE TABLE del apartado anterior)

-- PASO 2: MODIFICAR TABLAS EXISTENTES
-- (Ejecutar cada ALTER TABLE del apartado anterior)

-- PASO 3: INSERTAR DATOS INICIALES

-- Insertar áreas curriculares
INSERT INTO areas_curriculares (nombre, descripcion, objetivos) VALUES
('TUTORIA', 'Área de Tutoría y Orientación Educativa', 'Desarrollar habilidades socioemocionales y de orientación'),
('CIENCIAS', 'Área de Ciencias, Tecnología y Ambiente', 'Promover el pensamiento científico y tecnológico'),
('LETRAS', 'Área de Comunicación y Literatura', 'Desarrollar competencias comunicativas y literarias'),
('SOCIALES', 'Área de Ciencias Sociales', 'Formar ciudadanos críticos y participativos');

-- Asignar área curricular a cursos existentes
UPDATE cursos SET area_curricular = 'CIENCIAS' 
WHERE nombre IN ('Matemáticas', 'Ciencia y Tecnología', 'Física', 'Química', 'Biología');

UPDATE cursos SET area_curricular = 'LETRAS' 
WHERE nombre IN ('Comunicación', 'Literatura', 'Inglés', 'Arte y cultura');

UPDATE cursos SET area_curricular = 'SOCIALES' 
WHERE nombre IN ('Personal Social', 'Historia', 'Geografía', 'Economía', 'Filosofía');

UPDATE cursos SET area_curricular = 'TUTORIA' 
WHERE nombre IN ('Tutoría', 'Educación Física', 'Religión');

-- Crear coordinadores de área (ejemplo con docentes existentes)
INSERT INTO coordinadores_area (docente_id, area, fecha_asignacion, descripcion) VALUES
(32132132, 'CIENCIAS', '2025-01-01', 'Coordinador del Área de Ciencias y Tecnología'),
(93463932, 'TUTORIA', '2025-01-01', 'Coordinador del Área de Tutoría');

-- Marcar docentes con rol dual
UPDATE usuarios SET 
    tiene_rol_dual = 1, 
    rol_secundario = 'COORDINADOR',
    preferencia_rol_inicial = 'DOCENTE'
WHERE usuario_id IN (32132132, 93463932);

-- Asignar sectores a auxiliares
INSERT INTO auxiliares_sectores (auxiliar_id, grado_id, seccion_id, fecha_asignacion)
SELECT 
    (SELECT usuario_id FROM usuarios WHERE rol = 'AUXILIAR' ORDER BY usuario_id LIMIT 1) as auxiliar_id,
    g.grado_id,
    s.seccion_id,
    '2025-01-01'
FROM grados g 
CROSS JOIN secciones s 
WHERE (g.nombre IN ('Primero', 'Segundo', 'Tercero') AND s.nombre = 'A')
   OR (g.nombre IN ('Primero', 'Segundo') AND s.nombre = 'B');

-- PASO 4: CREAR ÍNDICES ADICIONALES PARA RENDIMIENTO
CREATE INDEX idx_usuarios_rol_dual ON usuarios(tiene_rol_dual, rol, rol_secundario);
CREATE INDEX idx_coordinadores_area_activos ON coordinadores_area(area, estado);
CREATE INDEX idx_auxiliares_sectores_activos ON auxiliares_sectores(auxiliar_id, estado);
CREATE INDEX idx_reportes_mediacion ON reportes(asignado_psicologo, prioridad, fecha_creacion);

-- PASO 5: CREAR TRIGGERS PARA AUDITORÍA
DELIMITER //

CREATE TRIGGER tr_citaciones_audit
    AFTER UPDATE ON citaciones_psicologo
    FOR EACH ROW
BEGIN
    IF OLD.estado != NEW.estado THEN
        INSERT INTO notificaciones_sistema (
            remitente_id, 
            destinatario_id, 
            tipo, 
            titulo, 
            contenido
        ) VALUES (
            NEW.psicologo_id,
            NEW.estudiante_id,
            'CITACION',
            'Actualización de Citación',
            CONCAT('El estado de su citación ha cambiado a: ', NEW.estado)
        );
    END IF;
END//

CREATE TRIGGER tr_mediacion_reportes_notify
    AFTER INSERT ON mediacion_reportes
    FOR EACH ROW
BEGIN
    INSERT INTO notificaciones_sistema (
        remitente_id,
        destinatario_id,
        tipo,
        titulo,
        contenido
    ) VALUES (
        1, -- Sistema
        NEW.psicologo_id,
        'REPORTE',
        'Nuevo Reporte Asignado',
        'Se le ha asignado un nuevo reporte para mediación'
    );
END//

DELIMITER ;

-- PASO 6: CREAR VISTAS PARA CONSULTAS COMUNES

CREATE VIEW vista_coordinadores_activos AS
SELECT 
    ca.coordinador_id,
    u.nombres,
    u.apellidos,
    u.dni,
    ca.area,
    ca.fecha_asignacion,
    COUNT(c.curso_id) as cursos_area
FROM coordinadores_area ca
JOIN usuarios u ON ca.docente_id = u.usuario_id
LEFT JOIN cursos c ON c.area_curricular = ca.area
WHERE ca.estado = 1
GROUP BY ca.coordinador_id;

CREATE VIEW vista_auxiliares_sectores AS
SELECT 
    asp.auxiliar_id,
    u.nombres,
    u.apellidos,
    u.dni,
    GROUP_CONCAT(CONCAT(g.nombre, '-', s.nombre) ORDER BY g.nombre, s.nombre) as sectores_asignados,
    COUNT(DISTINCT asp.asignacion_id) as total_sectores
FROM auxiliares_sectores asp
JOIN usuarios u ON asp.auxiliar_id = u.usuario_id
JOIN grados g ON asp.grado_id = g.grado_id
JOIN secciones s ON asp.seccion_id = s.seccion_id
WHERE asp.estado = 1
GROUP BY asp.auxiliar_id;

CREATE VIEW vista_estudiantes_sector AS
SELECT 
    e.estudiante_id,
    u.nombres,
    u.apellidos,
    u.dni,
    g.nombre as grado,
    s.nombre as seccion,
    asp.auxiliar_id,
    ua.nombres as auxiliar_nombres,
    ua.apellidos as auxiliar_apellidos
FROM estudiantes e
JOIN usuarios u ON e.usuario_id = u.usuario_id
JOIN grados g ON e.grado_id = g.grado_id
JOIN secciones s ON e.seccion_id = s.seccion_id
JOIN auxiliares_sectores asp ON (g.grado_id = asp.grado_id AND s.seccion_id = asp.seccion_id)
JOIN usuarios ua ON asp.auxiliar_id = ua.usuario_id
WHERE asp.estado = 1 AND u.estado = 1;

-- =====================================================
-- FIN DEL SCRIPT DE EXPANSIÓN
-- =====================================================
```

---

## 📱 INTERFACES DE USUARIO A IMPLEMENTAR

### **A. Login con Selector de Rol**
```
┌─────────────────────────────────────┐
│  🏫 AULA VIRTUAL - I.E.S N° 73      │
├─────────────────────────────────────┤
│  Usuario: [32132132]                │
│  Contraseña: [********]             │
│  ┌─────────────────────────────────┐ │
│  │ ⚡ SELECCIONAR ROL:             │ │
│  │ 🎓 Docente                      │ │
│  │ 👥 Coordinador de Ciencias      │ │
│  └─────────────────────────────────┘ │
│  [INGRESAR]                         │
└─────────────────────────────────────┘
```

### **B. Dashboard del Coordinador**
```
📊 COORDINACIÓN DE ÁREA - CIENCIAS
├── 👥 Docentes del Área (8)
├── 📚 Cursos Supervisados (12)
├── 👨‍🎓 Estudiantes Total (156)
├── 📈 Rendimiento del Área
├── 📋 Planificación Curricular
├── 🎯 Objetivos del Área
├── 📊 Reportes Académicos
└── 👥 Reuniones de Coordinación
```

### **C. Panel del Auxiliar Especializado**
```
🏫 AUXILIAR - SECTOR 1A-3A
├── 👨‍🎓 Estudiantes a Cargo (89)
├── ✅ Control de Asistencia
├── 📩 Mensajes a Estudiantes
├── 📋 Reportes Disciplinarios
├── 👪 Comunicación con Padres
├── 📊 Estadísticas del Sector
├── 🚨 Alertas y Emergencias
└── 📝 Reportes Diarios
```

### **D. Sistema del Psicólogo**
```
🧠 PSICOLOGÍA INTEGRAL
├── 👨‍🎓 Perfiles de Estudiantes (Total)
├── 👨‍🏫 Información de Docentes
├── ⚖️ Mediación de Reportes (15 Pendientes)
├── 📞 Citaciones a Padres
├── 📋 Seguimiento Psicológico
├── 🆘 Casos Críticos (3)
├── 📊 Análisis Estadísticos
└── 🏥 Derivaciones Externas
```

---

## ⚙️ CONFIGURACIONES NECESARIAS

### **A. Archivo: config/roles_config.php (NUEVO)**
```php
<?php
// Configuración de roles duales y permisos
$ROLES_CONFIG = [
    'DUAL_ROLES' => [
        'DOCENTE' => ['COORDINADOR'],
        'AUXILIAR' => ['AUXILIAR_ESPECIALIZADO'],
        'PSICOLOGO' => ['PSICOLOGO_INTEGRAL']
    ],
    'AREAS_COORDINACION' => [
        'TUTORIA' => 'Tutoría y Orientación',
        'CIENCIAS' => 'Ciencias y Tecnología',
        'LETRAS' => 'Comunicación y Literatura',
        'SOCIALES' => 'Ciencias Sociales'
    ],
    'SECTORES_AUXILIAR' => [
        1 => ['1A', '1B', '2A', '2B', '3A'],
        2 => ['3B', '4A', '4B', '5A', '5B', '5C']
    ]
];
?>
```

### **B. Archivo: includes/auth_extended.php (NUEVO)**
```php
<?php
// Funciones extendidas de autenticación para roles duales
function checkDualRole($required_roles) {
    // Verificar acceso para roles duales
}

function switchUserRole($new_role) {
    // Cambiar entre roles del usuario
}

function getUserPermissions($user_id, $current_role) {
    // Obtener permisos específicos por rol
}
?>
```

---

## 🔄 FLUJO DE IMPLEMENTACIÓN RECOMENDADO

### **FASE 1: Base de Datos (1-2 días)**
1. ✅ Ejecutar script de nuevas tablas
2. ✅ Ejecutar modificaciones a tablas existentes
3. ✅ Insertar datos iniciales
4. ✅ Crear índices y triggers
5. ✅ Probar integridad de datos

### **FASE 2: Sistema de Login Dual (1 día)**
1. ✅ Modificar login.php
2. ✅ Crear role_selector.php
3. ✅ Actualizar sistema de sesiones
4. ✅ Probar cambio de roles

### **FASE 3: Módulo Coordinador (2-3 días)**
1. ✅ Dashboard de coordinación
2. ✅ Supervisión de docentes
3. ✅ Reportes del área
4. ✅ Planificación curricular

### **FASE 4: Auxiliar Especializado (2-3 días)**
1. ✅ Control de asistencia por sectores
2. ✅ Sistema de mensajería
3. ✅ Gestión de estudiantes
4. ✅ Reportes disciplinarios

### **FASE 5: Psicólogo Integral (3-4 días)**
1. ✅ Acceso completo a información
2. ✅ Sistema de citaciones
3. ✅ Mediación de reportes
4. ✅ Seguimiento psicológico

### **FASE 6: Integración y Pruebas (1-2 días)**
1. ✅ Pruebas de integración
2. ✅ Validación de permisos
3. ✅ Optimización de rendimiento
4. ✅ Documentación final

---

## 📊 MÉTRICAS DE ÉXITO

### **Indicadores Clave:**
- ✅ **Usuarios duales activos:** Docentes usando ambos roles
- ✅ **Cobertura de sectores:** 100% estudiantes bajo auxiliar asignado
- ✅ **Mediación de reportes:** Reducción de tiempo de resolución
- ✅ **Citaciones efectivas:** Seguimiento de asistencia a citaciones
- ✅ **Satisfacción de usuarios:** Encuestas de usabilidad

### **Reportes Automáticos:**
- 📈 Dashboard de métricas en tiempo real
- 📊 Reportes semanales de actividad
- 📋 Alertas de casos críticos
- 📈 Análisis de tendencias

---

## 🔒 CONSIDERACIONES DE SEGURIDAD

### **Acceso y Permisos:**
- ✅ Validación estricta de roles
- ✅ Auditoría de cambios de rol
- ✅ Cifrado de datos sensibles
- ✅ Logs de acceso detallados

### **Protección de Datos:**
- ✅ Información psicológica protegida
- ✅ Acceso limitado por necesidad
- ✅ Trazabilidad completa
- ✅ Backup automático

---

**Documento generado el:** 14 de Agosto de 2025  
**Versión:** 2.0  
**Estado:** Listo para implementación  
**Tiempo estimado total:** 10-15 días de desarrollo