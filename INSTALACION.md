# GUÍA DE INSTALACIÓN - AULA VIRTUAL

## REQUISITOS DEL SISTEMA

### Servidor
- **PHP:** 8.1 o superior
- **MySQL:** 5.7 o superior  
- **Servidor Web:** Apache o Nginx
- **Extensiones PHP necesarias:**
  - PDO
  - PDO_MySQL
  - FileInfo
  - Session
  - JSON

### Cliente
- Navegador moderno (Chrome 90+, Firefox 88+, Safari 14+, Edge 90+)
- JavaScript habilitado
- Conexión a internet para CDN

## INSTALACIÓN PASO A PASO

### 1. PREPARAR ARCHIVOS

1. Extraer el archivo `aula-virtual-sistema.zip`
2. Subir todos los archivos al servidor web
3. Asegurar permisos de escritura en:
   ```bash
   chmod 755 uploads/
   chmod 755 uploads/materiales/
   chmod 755 uploads/tareas/
   ```

### 2. CONFIGURAR BASE DE DATOS

1. **Editar `config/config.php`:**
   ```php
   <?php
   // Configuración de base de datos
   define('DB_HOST', 'tu_servidor_mysql');
   define('DB_NAME', 'nombre_base_datos');  
   define('DB_USER', 'usuario_mysql');
   define('DB_PASS', 'contraseña_mysql');
   define('DB_CHARSET', 'utf8mb4');
   
   // Configuración de sesión
   define('SESSION_TIMEOUT', 3600); // 1 hora
   
   // Configuración de archivos
   define('MAX_FILE_SIZE', 10485760); // 10MB
   define('UPLOAD_PATH', __DIR__ . '/../uploads/');
   ?>
   ```

### 3. CONFIGURAR SERVIDOR WEB

#### Apache (.htaccess incluido)
El archivo `.htaccess` ya está configurado. Si no funciona:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# Proteger archivos sensibles
<Files "config.php">
    Order allow,deny
    Deny from all
</Files>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name tu-dominio.com;
    root /path/to/aula-virtual;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /config/ {
        deny all;
    }
}
```

### 4. VERIFICAR INSTALACIÓN

1. Abrir en navegador: `http://tu-dominio.com`
2. Debería redirigir a `/modules/auth/login.php`
3. Probar login con credenciales por defecto:
   - **Admin:** DNI: 12345678, Contraseña: admin123

### 5. CONFIGURACIÓN INICIAL

#### Como Administrador:

1. **Cambiar contraseña por defecto**
2. **Crear usuarios iniciales:**
   - Ir a "Gestión de Usuarios"
   - Crear al menos 1 docente y 1 estudiante
   - Asignar grados/secciones a estudiantes

3. **Configurar cursos:**
   - Ir a "Cursos"  
   - Verificar cursos existentes
   - Crear asignaciones docente-curso

4. **Configurar horarios:**
   - Ir a "Horarios"
   - Asignar materias por día/hora
   - Configurar para cada grado/sección

## CONFIGURACIÓN AVANZADA

### Base de Datos Externa
Si usas base de datos externa (como en el sistema actual):

```php
define('DB_HOST', 'www.createxpro.net.pe');
define('DB_NAME', 'bpuma_userMysql16');
define('DB_USER', 'tu_usuario_externo');
define('DB_PASS', 'tu_contraseña_externa');
```

### SSL/HTTPS
Para producción, configurar SSL:

```php
// En config.php
define('FORCE_SSL', true);
define('SITE_URL', 'https://tu-dominio.com');
```

### Límites de Subida
Configurar límites en `php.ini`:

```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
memory_limit = 256M
```

## SOLUCIÓN DE PROBLEMAS

### Error: "No se puede conectar a la base de datos"
- Verificar credenciales en `config/config.php`
- Comprobar que el servidor MySQL esté activo
- Verificar que el usuario tenga permisos

### Error 404 en módulos  
- Verificar configuración de URL rewrite
- Comprobar archivo `.htaccess`
- Verificar permisos de archivos

### No se pueden subir archivos
- Verificar permisos en carpeta `uploads/`
- Comprobar límites en `php.ini`
- Verificar espacio en disco

### Sesiones no funcionan
- Verificar que las sesiones estén habilitadas en PHP
- Comprobar permisos en directorio de sesiones
- Verificar configuración de cookies

## MANTENIMIENTO

### Copias de Seguridad
```bash
# Backup de base de datos
mysqldump -u usuario -p nombre_bd > backup_$(date +%Y%m%d).sql

# Backup de archivos
tar -czf backup_files_$(date +%Y%m%d).tar.gz /path/to/aula-virtual/
```

### Limpieza Periódica
```bash
# Limpiar archivos temporales
find uploads/ -name "*.tmp" -delete

# Limpiar sesiones antiguas  
find /tmp -name "sess_*" -mtime +7 -delete
```

### Monitoreo
- Revisar logs de PHP regularmente
- Monitorear espacio en disco
- Verificar conexiones de base de datos
- Comprobar actualizaciones de seguridad

## CREDENCIALES POR DEFECTO

⚠️ **CAMBIAR INMEDIATAMENTE EN PRODUCCIÓN**

- **Administrador:** DNI: 12345678, Contraseña: admin123
- **Docente:** DNI: 32132132, Contraseña: 32132132  
- **Estudiante:** DNI: 65431211, Contraseña: luis123

## SOPORTE

Para problemas técnicos:
1. Verificar logs de error de PHP
2. Comprobar logs del servidor web
3. Revisar configuración de base de datos
4. Consultar esta documentación

---

*Sistema Aula Virtual - Instalación completada exitosamente*