# Aula Virtual - Sistema de Gestión Educativa

## Descripción
Sistema completo de gestión educativa desarrollado en PHP con MySQL, diseñado para instituciones educativas. Incluye módulos para administradores, docentes, estudiantes y psicólogos.

## Características Principales

### 🎯 Módulos por Rol
- **Administrador**: Gestión completa del sistema, usuarios y reportes
- **Docente**: Gestión de cursos, calificaciones, asistencia y tareas
- **Estudiante**: Visualización de notas, tareas, materiales y horarios
- **Psicólogo**: Gestión de sesiones y citas psicológicas

### 🛡️ Seguridad
- Autenticación segura con contraseñas encriptadas
- Protección contra inyección SQL con consultas preparadas
- Validación de sesiones y permisos por rol
- Protección de archivos de configuración

### 🎨 Diseño
- Interfaz responsive con Bootstrap 5
- Diseño minimalista con colores verde y blanco
- Login con diseño atractivo y gradientes verdes
- Iconos de FontAwesome para mejor UX

## Requisitos del Sistema

### Software Necesario
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache/Nginx
- XAMPP (recomendado para desarrollo local)

### Extensiones PHP
- PDO MySQL
- mbstring
- openssl
- fileinfo

## Instalación

### 1. Clonar/Descargar el proyecto
```bash
git clone [URL_DEL_REPOSITORIO]
cd aula_virtual
```

### 2. Configurar Base de Datos
1. Importar el archivo `aulavirtual (1).sql` en MySQL
2. Configurar credenciales en `config/database.php`:
```php
private $host = 'localhost';
private $dbname = 'aulavirtual';
private $username = 'root';
private $password = '';
```

### 3. Configurar Servidor Web
- Para XAMPP: Copiar archivos a `htdocs/aula_virtual`
- Configurar virtual host (opcional)

### 4. Configurar Permisos
```bash
chmod 755 uploads/
chmod 755 uploads/materials/
chmod 755 uploads/tasks/
chmod 755 uploads/profiles/
```

## Estructura del Proyecto

```
aula_virtual/
├── config/                 # Configuraciones
│   ├── database.php        # Conexión a BD
│   └── config.php          # Configuraciones generales
├── classes/                # Clases PHP
│   ├── Database.php        # Gestión de BD
│   ├── User.php           # Gestión de usuarios
│   ├── Course.php         # Gestión de cursos
│   ├── Grade.php          # Gestión de calificaciones
│   └── Attendance.php     # Gestión de asistencia
├── modules/               # Módulos por rol
│   ├── auth/              # Autenticación
│   ├── admin/             # Panel de administración
│   ├── teacher/           # Panel de docentes
│   ├── student/           # Panel de estudiantes
│   └── shared/            # Módulos compartidos
├── includes/              # Componentes reutilizables
│   ├── header.php
│   ├── navbar.php
│   ├── sidebar.php
│   └── footer.php
├── assets/                # Recursos estáticos
│   ├── css/
│   ├── js/
│   └── img/
├── uploads/               # Archivos subidos
└── index.php             # Página principal
```

## Uso del Sistema

### 1. Acceso al Sistema
- URL: `http://localhost/aula_virtual`
- Se redirige automáticamente al login

### 2. Credenciales de Prueba
Consultar la base de datos para usuarios existentes o crear nuevos usuarios.

### 3. Navegación
- Cada rol tiene su propio dashboard
- Sidebar con menú específico por rol
- Navbar superior con información del usuario

## Funcionalidades Principales

### Administrador
- Gestión de usuarios (crear, editar, eliminar)
- Gestión de cursos y grados
- Asignación de docentes a cursos
- Generación de reportes
- Visualización de logs del sistema

### Docente
- Visualización de cursos asignados
- Registro de asistencia de estudiantes
- Gestión de calificaciones
- Creación y gestión de tareas
- Subida de materiales educativos

### Estudiante
- Visualización de calificaciones
- Consulta de asistencia
- Descarga de materiales
- Entrega de tareas
- Visualización de horarios

### Psicólogo
- Gestión de sesiones psicológicas
- Programación de citas
- Gestión de disponibilidad
- Reportes psicológicos

## Configuración de Desarrollo

### Variables de Entorno
```php
// config/config.php
define('SITE_NAME', 'Aula Virtual');
define('SITE_URL', 'http://localhost/aula_virtual/');
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
```

### Base de Datos
- Utiliza el esquema exacto del archivo SQL proporcionado
- No modificar estructura sin consultar primero
- Mantener integridad referencial

## Personalización

### Colores del Sistema
```css
:root {
    --primary-green: #2e7d32;
    --light-green: #4caf50;
    --dark-green: #1b5e20;
    --accent-green: #81c784;
}
```

### Agregar Nuevos Módulos
1. Crear archivos PHP en `modules/[rol]/`
2. Actualizar `includes/sidebar.php`
3. Implementar verificación de permisos

## Seguridad

### Medidas Implementadas
- Validación de entrada en todos los formularios
- Escape de salida HTML
- Consultas preparadas PDO
- Verificación de sesiones
- Protección CSRF (recomendado implementar)

### Mejores Prácticas
- Actualizar contraseñas regularmente
- Revisar logs de acceso
- Mantener copias de seguridad
- Validar permisos de archivos

## Solución de Problemas

### Problemas Comunes
1. **Error de conexión a BD**: Verificar credenciales en `config/database.php`
2. **Sesiones no funcionan**: Verificar configuración de PHP sessions
3. **Archivos no suben**: Verificar permisos de carpeta `uploads/`
4. **Estilos no cargan**: Verificar rutas en archivos CSS/JS

### Logs del Sistema
- Activar logs en `config/config.php`
- Revisar tabla `logs` en la base de datos
- Verificar logs de Apache/PHP

## Contribución

### Guías de Desarrollo
1. Seguir estructura MVC existente
2. Validar toda entrada de usuario
3. Documentar cambios importantes
4. Probar en múltiples navegadores

### Reportar Bugs
1. Describir pasos para reproducir
2. Incluir screenshots si es necesario
3. Especificar versión PHP/MySQL
4. Proporcionar logs de error

## Licencia
Este proyecto está bajo licencia MIT. Ver archivo LICENSE para más detalles.

## Contacto
Para soporte técnico o consultas, contactar al desarrollador.

---

**Versión**: 1.0.0  
**Última Actualización**: Julio 2025