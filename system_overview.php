<?php
require_once 'config/database.php';

echo "<html><head><title>Sistema Aula Virtual - Overview</title>";
echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; width: 100%; margin: 20px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background-color: #4CAF50; color: white; }
.success { color: green; font-weight: bold; }
.info { background-color: #e7f3ff; padding: 15px; border-left: 6px solid #2196F3; margin: 20px 0; }
.section { margin: 30px 0; }
</style></head><body>";

echo "<h1>🏫 Sistema Aula Virtual - Estado del Sistema</h1>";

try {
    $database = new Database();
    $pdo = $database->connect();
    
    echo "<div class='info'>";
    echo "<p class='success'>✓ Conexión a la base de datos exitosa!</p>";
    echo "<p><strong>Base de datos:</strong> " . $pdo->query("SELECT DATABASE()")->fetchColumn() . "</p>";
    echo "</div>";
    
    // Get users with their roles
    echo "<div class='section'>";
    echo "<h2>👥 Usuarios del Sistema</h2>";
    $stmt = $pdo->query("
        SELECT u.usuario_id, u.dni, u.nombres, u.apellidos, u.correo, r.nombre as rol, 
               u.estado, u.ultimo_acceso
        FROM usuarios u 
        JOIN roles r ON u.rol_id = r.rol_id 
        ORDER BY r.rol_id, u.nombres
    ");
    $users = $stmt->fetchAll();
    
    echo "<table>";
    echo "<tr><th>ID</th><th>DNI</th><th>Nombre Completo</th><th>Email</th><th>Rol</th><th>Estado</th><th>Último Acceso</th></tr>";
    
    foreach($users as $user) {
        $estado = $user['estado'] ? 'Activo' : 'Inactivo';
        $estado_class = $user['estado'] ? 'success' : 'error';
        echo "<tr>";
        echo "<td>" . $user['usuario_id'] . "</td>";
        echo "<td>" . $user['dni'] . "</td>";
        echo "<td>" . $user['nombres'] . " " . $user['apellidos'] . "</td>";
        echo "<td>" . $user['correo'] . "</td>";
        echo "<td><strong>" . $user['rol'] . "</strong></td>";
        echo "<td class='" . $estado_class . "'>" . $estado . "</td>";
        echo "<td>" . ($user['ultimo_acceso'] ?: 'Nunca') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
    
    // Get roles summary
    echo "<div class='section'>";
    echo "<h2>📊 Resumen por Roles</h2>";
    $stmt = $pdo->query("
        SELECT r.nombre, r.descripcion, COUNT(u.usuario_id) as total_usuarios
        FROM roles r 
        LEFT JOIN usuarios u ON r.rol_id = u.rol_id 
        GROUP BY r.rol_id
        ORDER BY r.rol_id
    ");
    $roles = $stmt->fetchAll();
    
    echo "<table>";
    echo "<tr><th>Rol</th><th>Descripción</th><th>Total Usuarios</th></tr>";
    
    foreach($roles as $role) {
        echo "<tr>";
        echo "<td><strong>" . $role['nombre'] . "</strong></td>";
        echo "<td>" . $role['descripcion'] . "</td>";
        echo "<td>" . $role['total_usuarios'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
    
    // Get courses info
    echo "<div class='section'>";
    echo "<h2>📚 Cursos Disponibles</h2>";
    $stmt = $pdo->query("
        SELECT c.curso_id, c.nombre, c.descripcion, c.creditos, c.estado,
               COUNT(DISTINCT cg.grado_id) as grados_asignados
        FROM cursos c 
        LEFT JOIN cursosgrados cg ON c.curso_id = cg.curso_id
        GROUP BY c.curso_id
        ORDER BY c.nombre
    ");
    $courses = $stmt->fetchAll();
    
    if(count($courses) > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Créditos</th><th>Grados Asignados</th><th>Estado</th></tr>";
        
        foreach($courses as $course) {
            $estado = $course['estado'] ? 'Activo' : 'Inactivo';
            echo "<tr>";
            echo "<td>" . $course['curso_id'] . "</td>";
            echo "<td><strong>" . $course['nombre'] . "</strong></td>";
            echo "<td>" . $course['descripcion'] . "</td>";
            echo "<td>" . $course['creditos'] . "</td>";
            echo "<td>" . $course['grados_asignados'] . "</td>";
            echo "<td>" . $estado . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No hay cursos registrados en el sistema.</p>";
    }
    echo "</div>";
    
    // System access instructions
    echo "<div class='section'>";
    echo "<h2>🚀 Acceso al Sistema</h2>";
    echo "<div class='info'>";
    echo "<p><strong>URL del Sistema:</strong> <a href='/' target='_blank'>http://localhost:5000/</a></p>";
    echo "<p><strong>Credenciales de Administrador:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Usuario:</strong> 12345678 (DNI del administrador)</li>";
    echo "<li><strong>Contraseña:</strong> Necesitarás la contraseña original del sistema</li>";
    echo "</ul>";
    echo "<p><strong>Otros usuarios disponibles:</strong> Puedes usar los DNI mostrados arriba como nombres de usuario</p>";
    echo "</div>";
    echo "</div>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>