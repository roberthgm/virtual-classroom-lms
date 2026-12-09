<?php
require_once 'config/database.php';
require_once 'classes/Database.php';

echo "<h2>Estructura para Crear Estudiantes</h2>\n";

try {
    $db = DatabaseConnection::getInstance();
    
    // Estructura tabla usuarios
    echo "<h3>1. Tabla USUARIOS (datos básicos)</h3>\n";
    $userFields = $db->query("DESCRIBE usuarios")->fetchAll();
    echo "<table border='1' style='border-collapse: collapse;'>\n";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Default</th><th>Extra</th></tr>\n";
    foreach ($userFields as $field) {
        echo "<tr>";
        echo "<td>{$field['Field']}</td>";
        echo "<td>{$field['Type']}</td>";
        echo "<td>{$field['Null']}</td>";
        echo "<td>{$field['Key']}</td>";
        echo "<td>{$field['Default']}</td>";
        echo "<td>{$field['Extra']}</td>";
        echo "</tr>\n";
    }
    echo "</table>\n";
    
    // Estructura tabla estudiantes
    echo "<h3>2. Tabla ESTUDIANTES (datos específicos)</h3>\n";
    $studentFields = $db->query("DESCRIBE estudiantes")->fetchAll();
    echo "<table border='1' style='border-collapse: collapse;'>\n";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Default</th><th>Extra</th></tr>\n";
    foreach ($studentFields as $field) {
        echo "<tr>";
        echo "<td>{$field['Field']}</td>";
        echo "<td>{$field['Type']}</td>";
        echo "<td>{$field['Null']}</td>";
        echo "<td>{$field['Key']}</td>";
        echo "<td>{$field['Default']}</td>";
        echo "<td>{$field['Extra']}</td>";
        echo "</tr>\n";
    }
    echo "</table>\n";
    
    // Mostrar roles disponibles
    echo "<h3>3. Roles disponibles</h3>\n";
    $roles = $db->query("SELECT * FROM roles ORDER BY rol_id")->fetchAll();
    echo "<ul>\n";
    foreach ($roles as $role) {
        echo "<li>ID: {$role['rol_id']} - {$role['nombre']} - {$role['descripcion']}</li>\n";
    }
    echo "</ul>\n";
    
    // Mostrar grados y secciones
    echo "<h3>4. Grados y Secciones disponibles</h3>\n";
    $sections = $db->query("SELECT s.seccion_id, s.nombre as seccion_nombre, g.grado_id, g.nombre as grado_nombre 
                           FROM secciones s 
                           JOIN grados g ON s.grado_id = g.grado_id 
                           ORDER BY g.grado_id, s.nombre")->fetchAll();
    echo "<table border='1' style='border-collapse: collapse;'>\n";
    echo "<tr><th>Sección ID</th><th>Sección</th><th>Grado ID</th><th>Grado</th></tr>\n";
    foreach ($sections as $section) {
        echo "<tr>";
        echo "<td>{$section['seccion_id']}</td>";
        echo "<td>{$section['seccion_nombre']}</td>";
        echo "<td>{$section['grado_id']}</td>";
        echo "<td>{$section['grado_nombre']}</td>";
        echo "</tr>\n";
    }
    echo "</table>\n";
    
    // Datos requeridos resumidos
    echo "<h3>🎯 DATOS REQUERIDOS PARA CREAR UN ESTUDIANTE</h3>\n";
    echo "<div style='background: #f0f8ff; padding: 15px; border-left: 4px solid #0066cc;'>\n";
    echo "<h4>OBLIGATORIOS:</h4>\n";
    echo "<ul>\n";
    echo "<li><strong>DNI:</strong> 8 dígitos únicos</li>\n";
    echo "<li><strong>Nombres:</strong> Nombre completo</li>\n";
    echo "<li><strong>Apellidos:</strong> Apellidos completos</li>\n";
    echo "<li><strong>Contraseña:</strong> Password para el login</li>\n";
    echo "<li><strong>Sección ID:</strong> Elegir de la tabla de arriba</li>\n";
    echo "</ul>\n";
    echo "<h4>OPCIONALES:</h4>\n";
    echo "<ul>\n";
    echo "<li><strong>Correo:</strong> Email del estudiante</li>\n";
    echo "<li><strong>Teléfono:</strong> Número de contacto</li>\n";
    echo "<li><strong>Dirección:</strong> Domicilio</li>\n";
    echo "<li><strong>Fecha de Nacimiento:</strong> YYYY-MM-DD</li>\n";
    echo "<li><strong>Género:</strong> M o F</li>\n";
    echo "</ul>\n";
    echo "</div>\n";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>\n";
}
?>