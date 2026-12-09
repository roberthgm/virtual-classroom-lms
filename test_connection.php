<?php
require_once 'config/database.php';
require_once 'classes/Database.php';

echo "<h2>Probando Conexión a Base de Datos</h2>\n";

try {
    // Probar conexión directa
    $database = new Database();
    $connection = $database->connect();
    echo "<p style='color: green;'>✓ Conexión directa exitosa</p>\n";
    
    // Probar conexión singleton
    $db = DatabaseConnection::getInstance();
    echo "<p style='color: green;'>✓ Conexión singleton exitosa</p>\n";
    
    // Listar todas las tablas
    $tables = $db->query("SHOW TABLES")->fetchAll();
    echo "<h3>Tablas existentes:</h3>\n";
    echo "<ul>\n";
    foreach ($tables as $table) {
        $tableName = array_values($table)[0];
        echo "<li>$tableName</li>\n";
    }
    echo "</ul>\n";
    
    // Probar consulta de roles (sin filtro estado primero)
    try {
        $roles = $db->query("SELECT * FROM roles LIMIT 5")->fetchAll();
        echo "<p style='color: green;'>✓ Consulta a tabla 'roles' exitosa. Encontrados: " . count($roles) . " roles</p>\n";
        
        if (!empty($roles)) {
            echo "<h3>Roles disponibles:</h3>\n";
            echo "<ul>\n";
            foreach ($roles as $role) {
                echo "<li>";
                foreach ($role as $key => $value) {
                    echo "$key: $value, ";
                }
                echo "</li>\n";
            }
            echo "</ul>\n";
        }
    } catch (Exception $e) {
        echo "<p style='color: orange;'>⚠️ Tabla roles: " . $e->getMessage() . "</p>\n";
    }
    
    // Probar consulta de usuarios
    try {
        $users = $db->query("SELECT COUNT(*) as total FROM usuarios")->fetch();
        echo "<p style='color: green;'>✓ Total de usuarios: " . $users['total'] . "</p>\n";
        
        // Mostrar estructura de usuarios
        $userStructure = $db->query("DESCRIBE usuarios")->fetchAll();
        echo "<h4>Estructura de tabla usuarios:</h4>\n";
        echo "<table border='1'>\n";
        foreach ($userStructure as $field) {
            echo "<tr><td>{$field['Field']}</td><td>{$field['Type']}</td><td>{$field['Null']}</td><td>{$field['Key']}</td></tr>\n";
        }
        echo "</table>\n";
        
    } catch (Exception $e) {
        echo "<p style='color: orange;'>⚠️ Tabla usuarios: " . $e->getMessage() . "</p>\n";
    }
    
    echo "<h3 style='color: green;'>🎉 Sistema funcionando correctamente!</h3>\n";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>\n";
}
?>