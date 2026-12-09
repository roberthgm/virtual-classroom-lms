<?php
echo "<h2>🚀 GENERADOR DE SQL PARA INSERCIÓN MASIVA DE ESTUDIANTES</h2>\n";

// Función para generar password hash
function generarPasswordHash($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Función para generar salt
function generarSalt() {
    return bin2hex(random_bytes(16));
}

echo "<h3>📋 FORMATO COMPLETO PARA INSERCIÓN MASIVA</h3>\n";

echo "<div style='background: #f8f9fa; padding: 20px; border-left: 4px solid #007bff; margin: 20px 0;'>\n";
echo "<h4>🔹 PASO 1: INSERTAR USUARIOS</h4>\n";
echo "<pre><code>\n";
echo "INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado, fecha_creacion) VALUES\n";

// Generar ejemplos con datos reales
$estudiantes_ejemplo = [
    ['dni' => '12345678', 'nombres' => 'Juan Carlos', 'apellidos' => 'Pérez García', 'correo' => 'juan.perez@email.com', 'telefono' => '987654321', 'direccion' => 'Av. Lima 123'],
    ['dni' => '87654321', 'nombres' => 'María José', 'apellidos' => 'González López', 'correo' => 'maria.gonzalez@email.com', 'telefono' => '987654322', 'direccion' => 'Jr. Cusco 456'],
    ['dni' => '11223344', 'nombres' => 'Carlos Alberto', 'apellidos' => 'Rodríguez Vega', 'correo' => NULL, 'telefono' => NULL, 'direccion' => 'Av. Arequipa 789'],
    ['dni' => '44332211', 'nombres' => 'Ana Sofía', 'apellidos' => 'Martínez Torres', 'correo' => 'ana.martinez@email.com', 'telefono' => '987654324', 'direccion' => 'Av. Brasil 321'],
    ['dni' => '55667788', 'nombres' => 'Luis Miguel', 'apellidos' => 'Fernández Silva', 'correo' => 'luis.fernandez@email.com', 'telefono' => '987654325', 'direccion' => 'Jr. Tacna 654']
];

for ($i = 0; $i < count($estudiantes_ejemplo); $i++) {
    $est = $estudiantes_ejemplo[$i];
    $password_hash = generarPasswordHash('estudiante123'); // Contraseña por defecto
    $salt = generarSalt();
    $correo = $est['correo'] ? "'{$est['correo']}'" : 'NULL';
    $telefono = $est['telefono'] ? "'{$est['telefono']}'" : 'NULL';
    
    echo "('{$est['dni']}', '{$est['nombres']}', '{$est['apellidos']}', {$correo}, {$telefono}, '{$est['direccion']}', '{$password_hash}', '{$salt}', 4, 1, NOW())";
    
    if ($i < count($estudiantes_ejemplo) - 1) {
        echo ",\n";
    } else {
        echo ";\n";
    }
}

echo "</code></pre>\n";
echo "</div>\n";

echo "<div style='background: #e8f5e8; padding: 20px; border-left: 4px solid #28a745; margin: 20px 0;'>\n";
echo "<h4>🔹 PASO 2: INSERTAR ESTUDIANTES</h4>\n";
echo "<pre><code>\n";
echo "-- IMPORTANTE: Obtener primero los usuario_id generados\n";
echo "-- Método 1: Si conoces los IDs específicos\n";
echo "INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) VALUES\n";

$datos_estudiantes = [
    ['id' => 'USUARIO_ID_1', 'fecha' => '2010-03-15', 'genero' => 'M', 'seccion' => 1],
    ['id' => 'USUARIO_ID_2', 'fecha' => '2010-07-22', 'genero' => 'F', 'seccion' => 1],
    ['id' => 'USUARIO_ID_3', 'fecha' => '2009-11-08', 'genero' => 'M', 'seccion' => 2],
    ['id' => 'USUARIO_ID_4', 'fecha' => '2010-01-30', 'genero' => 'F', 'seccion' => 2],
    ['id' => 'USUARIO_ID_5', 'fecha' => '2009-09-14', 'genero' => 'M', 'seccion' => 3]
];

for ($i = 0; $i < count($datos_estudiantes); $i++) {
    $est = $datos_estudiantes[$i];
    echo "({$est['id']}, '{$est['fecha']}', '{$est['genero']}', {$est['seccion']}, 1)";
    
    if ($i < count($datos_estudiantes) - 1) {
        echo ",\n";
    } else {
        echo ";\n";
    }
}

echo "\n-- Método 2: Si insertas uno por uno\n";
echo "-- Para cada estudiante:\n";
echo "INSERT INTO usuarios (...) VALUES (...);\n";
echo "SET @student_id = LAST_INSERT_ID();\n";
echo "INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) VALUES (@student_id, '2010-03-15', 'M', 1, 1);\n";
echo "</code></pre>\n";
echo "</div>\n";

echo "<div style='background: #fff3cd; padding: 20px; border-left: 4px solid #ffc107; margin: 20px 0;'>\n";
echo "<h4>🔹 PASO 3: INSERTAR APODERADOS</h4>\n";
echo "<pre><code>\n";
echo "INSERT INTO apoderados (estudiante_id, \n";
echo "                       padre_nombres, padre_apellidos, padre_dni, padre_telefono, padre_correo,\n";
echo "                       madre_nombres, madre_apellidos, madre_dni, madre_telefono, madre_correo,\n";
echo "                       apoderado_nombres, apoderado_apellidos, apoderado_dni, apoderado_telefono, apoderado_correo, apoderado_parentesco,\n";
echo "                       estado) VALUES\n";

$datos_familia = [
    [
        'id' => 'USUARIO_ID_1',
        'padre' => ['Roberto Carlos', 'Pérez Mendoza', '40123456', '987111111', 'roberto.perez@email.com'],
        'madre' => ['Carmen Rosa', 'García Flores', '40123457', '987222222', 'carmen.garcia@email.com'],
        'apoderado' => ['Roberto Carlos', 'Pérez Mendoza', '40123456', '987111111', 'roberto.perez@email.com', 'Padre']
    ],
    [
        'id' => 'USUARIO_ID_2',
        'padre' => [NULL, NULL, NULL, NULL, NULL],
        'madre' => ['Patricia Elena', 'López Castro', '40234568', '987444444', 'patricia.lopez@email.com'],
        'apoderado' => ['Patricia Elena', 'López Castro', '40234568', '987444444', 'patricia.lopez@email.com', 'Madre']
    ]
];

for ($i = 0; $i < count($datos_familia); $i++) {
    $fam = $datos_familia[$i];
    
    echo "({$fam['id']},\n";
    
    // Datos del padre
    $padre_nombres = $fam['padre'][0] ? "'{$fam['padre'][0]}'" : 'NULL';
    $padre_apellidos = $fam['padre'][1] ? "'{$fam['padre'][1]}'" : 'NULL';
    $padre_dni = $fam['padre'][2] ? "'{$fam['padre'][2]}'" : 'NULL';
    $padre_telefono = $fam['padre'][3] ? "'{$fam['padre'][3]}'" : 'NULL';
    $padre_correo = $fam['padre'][4] ? "'{$fam['padre'][4]}'" : 'NULL';
    
    // Datos de la madre
    $madre_nombres = $fam['madre'][0] ? "'{$fam['madre'][0]}'" : 'NULL';
    $madre_apellidos = $fam['madre'][1] ? "'{$fam['madre'][1]}'" : 'NULL';
    $madre_dni = $fam['madre'][2] ? "'{$fam['madre'][2]}'" : 'NULL';
    $madre_telefono = $fam['madre'][3] ? "'{$fam['madre'][3]}'" : 'NULL';
    $madre_correo = $fam['madre'][4] ? "'{$fam['madre'][4]}'" : 'NULL';
    
    // Datos del apoderado
    $apoderado_nombres = $fam['apoderado'][0] ? "'{$fam['apoderado'][0]}'" : 'NULL';
    $apoderado_apellidos = $fam['apoderado'][1] ? "'{$fam['apoderado'][1]}'" : 'NULL';
    $apoderado_dni = $fam['apoderado'][2] ? "'{$fam['apoderado'][2]}'" : 'NULL';
    $apoderado_telefono = $fam['apoderado'][3] ? "'{$fam['apoderado'][3]}'" : 'NULL';
    $apoderado_correo = $fam['apoderado'][4] ? "'{$fam['apoderado'][4]}'" : 'NULL';
    $apoderado_parentesco = $fam['apoderado'][5] ? "'{$fam['apoderado'][5]}'" : 'NULL';
    
    echo " {$padre_nombres}, {$padre_apellidos}, {$padre_dni}, {$padre_telefono}, {$padre_correo},\n";
    echo " {$madre_nombres}, {$madre_apellidos}, {$madre_dni}, {$madre_telefono}, {$madre_correo},\n";
    echo " {$apoderado_nombres}, {$apoderado_apellidos}, {$apoderado_dni}, {$apoderado_telefono}, {$apoderado_correo}, {$apoderado_parentesco},\n";
    echo " 1)";
    
    if ($i < count($datos_familia) - 1) {
        echo ",\n\n";
    } else {
        echo ";\n";
    }
}

echo "</code></pre>\n";
echo "</div>\n";

echo "<h3>📝 PLANTILLA PARA TUS DATOS</h3>\n";
echo "<div style='background: #f0f8ff; padding: 20px; border-left: 4px solid #6f42c1; margin: 20px 0;'>\n";
echo "<h4>🔸 FORMATO SIMPLIFICADO PARA COPIAR Y PEGAR:</h4>\n";
echo "<pre><code>\n";
echo "-- INSERTAR USUARIO\n";
echo "INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado) VALUES\n";
echo "('DNI_8_DIGITOS', 'NOMBRES_COMPLETOS', 'APELLIDOS_COMPLETOS', 'correo@email.com', '999999999', 'DIRECCION_COMPLETA', '" . generarPasswordHash('estudiante123') . "', '" . generarSalt() . "', 4, 1);\n\n";

echo "-- INSERTAR ESTUDIANTE\n";
echo "SET @student_id = LAST_INSERT_ID();\n";
echo "INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) VALUES (@student_id, 'YYYY-MM-DD', 'M_o_F', SECCION_ID, 1);\n\n";

echo "-- INSERTAR APODERADOS\n";
echo "INSERT INTO apoderados (estudiante_id, padre_nombres, padre_apellidos, padre_dni, padre_telefono, padre_correo, madre_nombres, madre_apellidos, madre_dni, madre_telefono, madre_correo, apoderado_nombres, apoderado_apellidos, apoderado_dni, apoderado_telefono, apoderado_correo, apoderado_parentesco, estado) VALUES\n";
echo "(@student_id, 'PADRE_NOMBRES', 'PADRE_APELLIDOS', 'PADRE_DNI', 'PADRE_TELEFONO', 'PADRE_CORREO', 'MADRE_NOMBRES', 'MADRE_APELLIDOS', 'MADRE_DNI', 'MADRE_TELEFONO', 'MADRE_CORREO', 'APODERADO_NOMBRES', 'APODERADO_APELLIDOS', 'APODERADO_DNI', 'APODERADO_TELEFONO', 'APODERADO_CORREO', 'PARENTESCO', 1);\n";
echo "</code></pre>\n";
echo "</div>\n";

echo "<h3>🎯 VALORES DE REFERENCIA</h3>\n";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>\n";
echo "<tr><th>Campo</th><th>Valores Válidos</th><th>Ejemplo</th></tr>\n";
echo "<tr><td><strong>dni</strong></td><td>8 dígitos únicos</td><td>12345678</td></tr>\n";
echo "<tr><td><strong>genero</strong></td><td>'M' o 'F'</td><td>'M'</td></tr>\n";
echo "<tr><td><strong>seccion_id</strong></td><td>1-15</td><td>1 (Primero A)</td></tr>\n";
echo "<tr><td><strong>fecha_nacimiento</strong></td><td>YYYY-MM-DD</td><td>'2010-05-15'</td></tr>\n";
echo "<tr><td><strong>parentesco</strong></td><td>Padre, Madre, Abuelo, Abuela, Tío, Tía, etc.</td><td>'Padre'</td></tr>\n";
echo "<tr><td><strong>password_hash</strong></td><td>Usar función password_hash()</td><td>Generado automáticamente</td></tr>\n";
echo "<tr><td><strong>salt</strong></td><td>32 caracteres hex</td><td>Generado automáticamente</td></tr>\n";
echo "<tr><td><strong>rol_id</strong></td><td>Siempre 4 para estudiantes</td><td>4</td></tr>\n";
echo "<tr><td><strong>estado</strong></td><td>Siempre 1 para activo</td><td>1</td></tr>\n";
echo "</table>\n";

echo "<div style='background: #d4edda; padding: 15px; border-left: 4px solid #155724; margin: 20px 0;'>\n";
echo "<h4>✅ TIPS IMPORTANTES:</h4>\n";
echo "<ul>\n";
echo "<li><strong>Usa transacciones:</strong> START TRANSACTION; ... COMMIT; para asegurar integridad</li>\n";
echo "<li><strong>Campos NULL:</strong> Usa NULL en lugar de cadenas vacías para campos opcionales</li>\n";
echo "<li><strong>DNI único:</strong> Verifica que no existan DNIs duplicados</li>\n";
echo "<li><strong>IDs secuenciales:</strong> Usa LAST_INSERT_ID() para relacionar tablas correctamente</li>\n";
echo "<li><strong>Contraseñas:</strong> Todas están hasheadas con 'estudiante123' como default</li>\n";
echo "</ul>\n";
echo "</div>\n";
?>