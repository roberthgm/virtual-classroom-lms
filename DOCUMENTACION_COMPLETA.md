# AULA VIRTUAL - DOCUMENTACIÓN COMPLETA DEL SISTEMA

## INFORMACIÓN GENERAL

**Nombre del Sistema:** Aula Virtual  
**Versión:** 2.0 (Agosto 2025)  
**Desarrollado en:** PHP 8.1 + MySQL + Bootstrap 5  
**Estado:** Sistema completamente funcional y optimizado  

## DESCRIPCIÓN DEL SISTEMA

Sistema integral de gestión educativa que permite la administración completa de una institución educativa con módulos para administradores, docentes, estudiantes y psicólogos. El sistema incluye gestión de usuarios, cursos, calificaciones, asistencia, materiales educativos y reportes.

## CARACTERÍSTICAS PRINCIPALES

### ✅ FUNCIONALIDADES COMPLETADAS

1. **Sistema de Autenticación Seguro**
   - Login por DNI y contraseña
   - Sesiones seguras con control de roles
   - Logout automático por inactividad

2. **Panel Administrativo**
   - Gestión completa de usuarios (CRUD)
   - Administración de cursos y grados
   - Sistema de reportes y estadísticas
   - Asignación simplificada docente-curso

3. **Panel Docente**
   - Gestión de calificaciones por competencias
   - Control de asistencia diaria
   - Subida de materiales educativos (PDF, documentos, enlaces)
   - Sistema avanzado de tareas (prácticas y exámenes)
   - Vista de estudiantes asignados

4. **Panel Estudiante**
   - Visualización de notas y calificaciones
   - Acceso a materiales de estudio
   - Entrega de tareas y exámenes
   - Consulta de horario escolar
   - Historial de asistencia

5. **Panel Psicólogo**
   - Gestión de sesiones psicológicas
   - Reportes de estudiantes
   - Seguimiento personalizado

6. **Sistema de Horarios**
   - Horarios dinámicos configurables
   - Interfaz de arrastrar y soltar para administradores
   - Horario escolar: 8:30 AM - 3:30 PM
   - Recreo: 10:30 AM - 10:40 AM
   - Almuerzo: 12:00 PM - 12:50 PM

## ARQUITECTURA DEL SISTEMA

### ESTRUCTURA DE ARCHIVOS

```
aula-virtual/
├── assets/                    # Recursos estáticos
│   ├── css/
│   ├── js/
│   └── img/
├── classes/                   # Clases PHP
│   ├── Database.php          # Conexión a base de datos
│   └── User.php             # Gestión de usuarios
├── config/                   # Configuraciones
│   └── config.php           # Configuración general
├── includes/                 # Archivos incluidos
│   ├── header.php
│   ├── navbar.php
│   ├── sidebar.php
│   └── footer.php
├── modules/                  # Módulos del sistema
│   ├── admin/               # Panel administrativo
│   ├── teacher/             # Panel docente
│   ├── student/             # Panel estudiante
│   ├── psychologist/        # Panel psicólogo
│   ├── auth/                # Autenticación
│   └── shared/              # Módulos compartidos
├── uploads/                 # Archivos subidos
│   ├── materiales/         # Materiales educativos
│   └── tareas/             # Entregas de tareas
└── index.php               # Página principal
```

### BASE DE DATOS

**Servidor:** Externo (www.createxpro.net.pe)  
**Base de datos:** bpuma_userMysql16  
**Motor:** MySQL 5.7+  
**Codificación:** UTF8MB4  

#### TABLAS PRINCIPALES

1. **usuarios** - Información general de usuarios
2. **administradores** - Datos específicos de administradores
3. **docentes** - Información de docentes
4. **estudiantes** - Datos de estudiantes
5. **psicologos** - Información de psicólogos
6. **cursos** - Catálogo de materias
7. **grados** - Niveles educativos
8. **secciones** - Secciones por grado
9. **cursosgrados** - Relación cursos-grados
10. **asignacion_docente_curso** - Asignaciones simplificadas
11. **horarios** - Horarios dinámicos
12. **calificaciones** - Notas y evaluaciones
13. **asistencia** - Control de asistencia
14. **materiales** - Materiales educativos
15. **tareas** - Sistema de tareas
16. **entregas** - Entregas de estudiantes
17. **reportes** - Sistema de reportes

## CONFIGURACIÓN Y INSTALACIÓN

### REQUISITOS DEL SISTEMA

**Servidor:**
- PHP 8.1 o superior
- MySQL 5.7 o superior
- Apache/Nginx
- Extensiones: PDO, PDO_MySQL, FileInfo

**Cliente:**
- Navegador moderno (Chrome, Firefox, Safari, Edge)
- JavaScript habilitado
- Conexión a internet para CDN (Bootstrap, FontAwesome)

### INSTALACIÓN

1. **Subir archivos al servidor web**
2. **Configurar base de datos en `config/config.php`:**
   ```php
   define('DB_HOST', 'www.createxpro.net.pe');
   define('DB_NAME', 'bpuma_userMysql16');
   define('DB_USER', 'tu_usuario');
   define('DB_PASS', 'tu_contraseña');
   ```
3. **Ejecutar en servidor PHP:**
   ```bash
   php -S localhost:8000
   ```

### CREDENCIALES DE ACCESO

**Administrador:**
- DNI: 12345678
- Contraseña: admin123

**Docente de Prueba:**
- DNI: 32132132 (Juana Gonzales Gomez)
- Contraseña: 32132132

**Estudiante de Prueba:**
- DNI: 65431211 (Jose Maria Pirlo)
- Contraseña: luis123

## MÓDULOS DEL SISTEMA

### 1. MÓDULO DE ADMINISTRACIÓN

**Ubicación:** `/modules/admin/`

**Funcionalidades:**
- **dashboard.php** - Panel principal con estadísticas
- **users.php** - Gestión completa de usuarios (CRUD)
- **courses.php** - Administración de cursos y asignaciones
- **schedule.php** - Configuración de horarios dinámicos
- **reports.php** - Sistema de reportes
- **grades.php** - Supervisión de calificaciones

**Características especiales:**
- Sistema de asignación simplificado (solo docente + curso)
- Interfaz drag-and-drop para horarios
- Estadísticas en tiempo real
- Gestión de múltiples roles de usuario

### 2. MÓDULO DOCENTE

**Ubicación:** `/modules/teacher/`

**Funcionalidades:**
- **dashboard.php** - Panel con resumen de actividades
- **my_courses.php** - Cursos asignados
- **grades.php** - Gestión de calificaciones
- **attendance.php** - Control de asistencia
- **materials.php** - Subida de materiales educativos
- **tasks.php** - Sistema avanzado de tareas

**Sistema de Tareas:**
- **Tareas Prácticas:** Subida de archivos PDF
- **Exámenes:** Preguntas múltiples, verdadero/falso, respuesta libre
- Calificación automática para preguntas cerradas
- Gestión de entregas con archivos y fotos

**Sistema de Materiales:**
- Subida de PDF, documentos, presentaciones
- Enlaces externos (YouTube, Google Drive)
- Organización por curso y grado
- Control de acceso por sección

### 3. MÓDULO ESTUDIANTE

**Ubicación:** `/modules/student/`

**Funcionalidades:**
- **dashboard.php** - Panel principal del estudiante
- **courses.php** - Mis cursos
- **grades.php** - Consulta de calificaciones
- **tasks.php** - Tareas pendientes y entregadas
- **materials.php** - Materiales de estudio
- **schedule.php** - Horario personal
- **attendance.php** - Historial de asistencia

**Características:**
- Visualización de materiales por curso
- Entrega de tareas con archivos/fotos
- Consulta de notas por competencias
- Acceso solo a contenido de su grado/sección

### 4. MÓDULO PSICÓLOGO

**Ubicación:** `/modules/psychologist/`

**Funcionalidades:**
- **dashboard.php** - Panel de control
- **students.php** - Lista de estudiantes
- **sessions.php** - Registro de sesiones
- **reports.php** - Informes psicológicos

## CARACTERÍSTICAS TÉCNICAS

### SEGURIDAD

1. **Autenticación:**
   - Validación de DNI (8 dígitos)
   - Contraseñas hasheadas con password_hash()
   - Control de sesiones PHP

2. **Autorización:**
   - Control de roles estricto
   - Validación de permisos por módulo
   - Redirección automática según rol

3. **Validación de Datos:**
   - Prepared statements para SQL
   - Validación client-side y server-side
   - Sanitización de inputs

### RESPONSIVE DESIGN

- **Framework:** Bootstrap 5.3
- **Iconos:** FontAwesome 6.0
- **Compatibilidad:** Dispositivos móviles, tablets, desktop
- **Navegadores:** Chrome, Firefox, Safari, Edge

### OPTIMIZACIONES

1. **Base de Datos:**
   - Índices optimizados
   - Consultas eficientes con JOINs
   - Sistema de asignaciones simplificado

2. **Frontend:**
   - CDN para librerías externas
   - CSS y JS minificados
   - Carga progresiva de contenido

3. **Backend:**
   - Clases reutilizables
   - Conexión singleton a BD
   - Manejo de errores robusto

## FLUJOS DE TRABAJO PRINCIPALES

### FLUJO 1: CREACIÓN DE USUARIOS (ADMIN)
1. Acceso al panel administrativo
2. Ir a "Gestión de Usuarios"
3. Llenar formulario con datos básicos
4. Seleccionar rol (Admin/Docente/Estudiante/Psicólogo)
5. Asignar grado/sección (si es estudiante)
6. Sistema genera contraseña automática = DNI

### FLUJO 2: ASIGNACIÓN DOCENTE-CURSO (ADMIN)
1. Panel administrativo → "Cursos"
2. Crear asignación simple: Docente + Curso
3. Sistema usa horarios para determinar grado/sección
4. Docente ve automáticamente sus asignaciones

### FLUJO 3: SUBIDA DE MATERIALES (DOCENTE)
1. Panel docente → "Materiales"
2. Seleccionar curso asignado
3. Subir archivo o agregar enlace
4. Material disponible inmediatamente para estudiantes

### FLUJO 4: ENTREGA DE TAREA (ESTUDIANTE)
1. Panel estudiante → "Mis Tareas"
2. Ver tarea asignada
3. Subir archivo o completar examen
4. Confirmación de entrega
5. Docente recibe notificación

## RESOLUCIÓN DE PROBLEMAS COMUNES

### ERROR: "No se puede conectar a la base de datos"
**Solución:** Verificar credenciales en `config/config.php`

### ERROR: "Acceso denegado"
**Solución:** Verificar que el usuario tenga el rol correcto asignado

### ERROR: "No se pueden subir archivos"
**Solución:** Verificar permisos en carpeta `/uploads/`

### ERROR: "Horarios no se muestran"
**Solución:** Verificar que existan registros en tabla `horarios`

## ESTADÍSTICAS DEL SISTEMA

**Estado actual (Agosto 2025):**
- ✅ 56+ usuarios totales registrados
- ✅ 27+ estudiantes activos
- ✅ 22 docentes registrados
- ✅ 12 cursos disponibles
- ✅ 41 tablas de base de datos funcionando
- ✅ 5+ materiales educativos subidos
- ✅ Sistema de tareas 100% funcional
- ✅ 0 errores críticos pendientes

## ACTUALIZACIONES RECIENTES

### AGOSTO 2025 - VERSIÓN 2.0
- ✅ Sistema de asignaciones simplificado
- ✅ Corrección completa del sistema de materiales
- ✅ Eliminación de duplicados en subidas
- ✅ Optimización de consultas de estudiantes
- ✅ Integración mejorada con horarios dinámicos
- ✅ Interface responsive mejorada

### CORRECCIONES CRÍTICAS IMPLEMENTADAS
1. **Materiales:** Eliminada tabla `asignaciondocente` obsoleta
2. **Subidas:** Corregido problema de duplicación x5
3. **Consultas:** Optimizadas para mejor rendimiento
4. **Accesos:** Control mejorado por grado/sección
5. **Horarios:** Integración dinámica con materiales

## SOPORTE Y MANTENIMIENTO

### COPIAS DE SEGURIDAD
- Realizar backup diario de la base de datos
- Respaldar archivos en `/uploads/` semanalmente
- Mantener copias de configuración

### MONITOREO
- Verificar logs de errores regularmente
- Controlar espacio en disco
- Supervisar conexiones de base de datos

### ACTUALIZACIONES
- Mantener PHP actualizado
- Revisar dependencias de Bootstrap/FontAwesome
- Actualizar certificados SSL

## CONTACTO Y DESARROLLO

**Sistema desarrollado para:** Institución Educativa  
**Fecha de finalización:** Agosto 2025  
**Tecnologías utilizadas:** PHP 8.1, MySQL 5.7, Bootstrap 5, FontAwesome 6  
**Estado del proyecto:** ✅ COMPLETADO Y FUNCIONAL

---

*Esta documentación cubre la versión 2.0 del sistema Aula Virtual, completamente funcional y optimizada para uso en producción.*