<?php
echo "<h2>🔐 GENERACIÓN DE CONTRASEÑAS DIRECTAMENTE EN SQL</h2>\n";
echo "<style>
    .code-block { background: #f8f9fa; padding: 15px; border-left: 4px solid #007bff; margin: 15px 0; }
    .warning { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 15px 0; }
    .success { background: #d4edda; padding: 15px; border-left: 4px solid #28a745; margin: 15px 0; }
    .danger { background: #f8d7da; padding: 15px; border-left: 4px solid #dc3545; margin: 15px 0; }
    pre { white-space: pre-wrap; word-wrap: break-word; }
</style>\n";

echo "<h3>🎯 MÉTODOS PARA GENERAR CONTRASEÑAS EN SQL</h3>\n";

echo "<div class='success'>\n";
echo "<h4>✅ MÉTODO 1: CONTRASEÑA SIMPLE CON SHA2</h4>\n";
echo "<pre><code>\n";
echo "-- Generar hash simple con SHA2 (256 bits)\n";
echo "INSERT INTO usuarios (dni, nombres, apellidos, password_hash, salt, rol_id, estado) VALUES\n";
echo "('12345678', 'Juan Carlos', 'Pérez García', SHA2('estudiante123', 256), '', 4, 1),\n";
echo "('87654321', 'María José', 'González López', SHA2('estudiante123', 256), '', 4, 1);\n";
echo "</code></pre>\n";
echo "<p><strong>Ventaja:</strong> Simple y funciona en cualquier MySQL</p>\n";
echo "<p><strong>Desventaja:</strong> Menos seguro que bcrypt de PHP</p>\n";
echo "</div>\n";

echo "<div class='code-block'>\n";
echo "<h4>🔸 MÉTODO 2: CONTRASEÑA CON SALT ALEATORIO</h4>\n";
echo "<pre><code>\n";
echo "-- Generar salt aleatorio y hash combinado\n";
echo "INSERT INTO usuarios (dni, nombres, apellidos, password_hash, salt, rol_id, estado) VALUES\n";
echo "('12345678', 'Juan Carlos', 'Pérez García', \n";
echo " SHA2(CONCAT('estudiante123', HEX(RANDOM_BYTES(16))), 256), \n";
echo " HEX(RANDOM_BYTES(16)), \n";
echo " 4, 1),\n";
echo "('87654321', 'María José', 'González López', \n";
echo " SHA2(CONCAT('estudiante123', HEX(RANDOM_BYTES(16))), 256), \n";
echo " HEX(RANDOM_BYTES(16)), \n";
echo " 4, 1);\n";
echo "</code></pre>\n";
echo "<p><strong>Ventaja:</strong> Cada usuario tiene salt único</p>\n";
echo "<p><strong>Desventaja:</strong> Más complejo</p>\n";
echo "</div>\n";

echo "<div class='success'>\n";
echo "<h4>⚡ MÉTODO 3: USANDO VARIABLES PARA SALT</h4>\n";
echo "<pre><code>\n";
echo "-- Método más limpio usando variables\n";
echo "SET @salt1 = HEX(RANDOM_BYTES(16));\n";
echo "SET @salt2 = HEX(RANDOM_BYTES(16));\n";
echo "SET @salt3 = HEX(RANDOM_BYTES(16));\n\n";

echo "INSERT INTO usuarios (dni, nombres, apellidos, password_hash, salt, rol_id, estado) VALUES\n";
echo "('12345678', 'Juan Carlos', 'Pérez García', SHA2(CONCAT('estudiante123', @salt1), 256), @salt1, 4, 1),\n";
echo "('87654321', 'María José', 'González López', SHA2(CONCAT('estudiante123', @salt2), 256), @salt2, 4, 1),\n";
echo "('11223344', 'Carlos Alberto', 'Rodríguez Vega', SHA2(CONCAT('estudiante123', @salt3), 256), @salt3, 4, 1);\n";
echo "</code></pre>\n";
echo "<p><strong>Recomendado:</strong> Balance entre seguridad y simplicidad</p>\n";
echo "</div>\n";

echo "<div class='warning'>\n";
echo "<h4>⚠️ MÉTODO 4: CONTRASEÑA BASADA EN DNI (Para facilidad)</h4>\n";
echo "<pre><code>\n";
echo "-- Usar el DNI como contraseña (hasheada por seguridad)\n";
echo "INSERT INTO usuarios (dni, nombres, apellidos, password_hash, salt, rol_id, estado) VALUES\n";
echo "('12345678', 'Juan Carlos', 'Pérez García', SHA2('12345678', 256), '', 4, 1),\n";
echo "('87654321', 'María José', 'González López', SHA2('87654321', 256), '', 4, 1);\n";
echo "</code></pre>\n";
echo "<p><strong>Ventaja:</strong> Los estudiantes pueden usar su DNI como contraseña</p>\n";
echo "<p><strong>Uso:</strong> Para inicio, luego pueden cambiar su contraseña</p>\n";
echo "</div>\n";

echo "<h3>🔧 FORMATO COMPLETO RECOMENDADO</h3>\n";
echo "<div class='success'>\n";
echo "<pre><code>\n";
echo "-- INSERCIÓN COMPLETA DE ESTUDIANTE CON CONTRASEÑA GENERADA\n";
echo "START TRANSACTION;\n\n";

echo "-- Generar salt aleatorio\n";
echo "SET @student_salt = HEX(RANDOM_BYTES(16));\n\n";

echo "-- Insertar usuario con contraseña hasheada\n";
echo "INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado, fecha_creacion) VALUES\n";
echo "('12345678', 'Juan Carlos', 'Pérez García', 'juan@email.com', '987654321', 'Av. Lima 123', \n";
echo " SHA2(CONCAT('estudiante123', @student_salt), 256), @student_salt, 4, 1, NOW());\n\n";

echo "-- Capturar ID del usuario creado\n";
echo "SET @student_id = LAST_INSERT_ID();\n\n";

echo "-- Insertar datos específicos del estudiante\n";
echo "INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) VALUES\n";
echo "(@student_id, '2010-03-15', 'M', 1, 1);\n\n";

echo "-- Insertar información de apoderados\n";
echo "INSERT INTO apoderados (estudiante_id, padre_nombres, padre_apellidos, padre_dni, padre_telefono, padre_correo,\n";
echo "                       madre_nombres, madre_apellidos, madre_dni, madre_telefono, madre_correo,\n";
echo "                       apoderado_nombres, apoderado_apellidos, apoderado_dni, apoderado_telefono, apoderado_correo, apoderado_parentesco, estado) VALUES\n";
echo "(@student_id, 'Roberto', 'Pérez', '40123456', '987111111', 'roberto@email.com',\n";
echo "             'Carmen', 'García', '40123457', '987222222', 'carmen@email.com',\n";
echo "             'Roberto', 'Pérez', '40123456', '987111111', 'roberto@email.com', 'Padre', 1);\n\n";

echo "COMMIT;\n";
echo "</code></pre>\n";
echo "</div>\n";

echo "<h3>📋 INSERCIÓN MASIVA CON CONTRASEÑAS</h3>\n";
echo "<div class='code-block'>\n";
echo "<pre><code>\n";
echo "-- EJEMPLO PARA INSERTAR 5 ESTUDIANTES CON CONTRASEÑAS GENERADAS\n";
echo "START TRANSACTION;\n\n";

echo "-- Generar salts únicos para cada estudiante\n";
echo "SET @salt1 = HEX(RANDOM_BYTES(16));\n";
echo "SET @salt2 = HEX(RANDOM_BYTES(16));\n";
echo "SET @salt3 = HEX(RANDOM_BYTES(16));\n";
echo "SET @salt4 = HEX(RANDOM_BYTES(16));\n";
echo "SET @salt5 = HEX(RANDOM_BYTES(16));\n\n";

echo "-- Insertar usuarios con contraseñas hasheadas\n";
echo "INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado) VALUES\n";
echo "('12345678', 'Juan Carlos', 'Pérez García', 'juan@email.com', '987654321', 'Lima 123', SHA2(CONCAT('estudiante123', @salt1), 256), @salt1, 4, 1),\n";
echo "('87654321', 'María José', 'González López', 'maria@email.com', '987654322', 'Cusco 456', SHA2(CONCAT('estudiante123', @salt2), 256), @salt2, 4, 1),\n";
echo "('11223344', 'Carlos Alberto', 'Rodríguez Vega', NULL, NULL, 'Arequipa 789', SHA2(CONCAT('estudiante123', @salt3), 256), @salt3, 4, 1),\n";
echo "('44332211', 'Ana Sofía', 'Martínez Torres', 'ana@email.com', '987654324', 'Brasil 321', SHA2(CONCAT('estudiante123', @salt4), 256), @salt4, 4, 1),\n";
echo "('55667788', 'Luis Miguel', 'Fernández Silva', 'luis@email.com', '987654325', 'Tacna 654', SHA2(CONCAT('estudiante123', @salt5), 256), @salt5, 4, 1);\n\n";

echo "-- Obtener los IDs generados (asumiendo que fueron 59, 60, 61, 62, 63)\n";
echo "-- Insertar datos de estudiantes\n";
echo "INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) VALUES\n";
echo "(59, '2010-03-15', 'M', 1, 1),\n";
echo "(60, '2010-07-22', 'F', 1, 1),\n";
echo "(61, '2009-11-08', 'M', 2, 1),\n";
echo "(62, '2010-01-30', 'F', 2, 1),\n";
echo "(63, '2009-09-14', 'M', 3, 1);\n\n";

echo "-- Insertar información de apoderados\n";
echo "INSERT INTO apoderados (estudiante_id, padre_nombres, padre_apellidos, madre_nombres, madre_apellidos, apoderado_nombres, apoderado_apellidos, apoderado_parentesco, estado) VALUES\n";
echo "(59, 'Roberto', 'Pérez', 'Carmen', 'García', 'Roberto', 'Pérez', 'Padre', 1),\n";
echo "(60, NULL, NULL, 'Patricia', 'López', 'Patricia', 'López', 'Madre', 1),\n";
echo "(61, 'Alberto', 'Rodríguez', 'Rosa', 'Vega', 'Elena', 'Vega', 'Abuela', 1),\n";
echo "(62, NULL, NULL, 'Sofía', 'Torres', 'Sofía', 'Torres', 'Madre', 1),\n";
echo "(63, 'Miguel', 'Fernández', 'Carmen', 'Silva', 'Miguel', 'Fernández', 'Padre', 1);\n\n";

echo "COMMIT;\n";
echo "</code></pre>\n";
echo "</div>\n";

echo "<h3>🎯 VALIDACIÓN DE LOGIN</h3>\n";
echo "<div class='warning'>\n";
echo "<p><strong>IMPORTANTE:</strong> Para que el login funcione correctamente, necesitas modificar el archivo de autenticación para que valide con SHA2 en lugar de password_verify() de PHP.</p>\n";
echo "<pre><code>\n";
echo "-- Consulta para validar login con SHA2:\n";
echo "SELECT * FROM usuarios \n";
echo "WHERE dni = '12345678' \n";
echo "AND password_hash = SHA2(CONCAT('contraseña_ingresada', salt), 256)\n";
echo "AND estado = 1;\n";
echo "</code></pre>\n";
echo "</div>\n";

echo "<div class='danger'>\n";
echo "<h4>⚠️ COMPATIBILIDAD CON EL SISTEMA ACTUAL</h4>\n";
echo "<p>El sistema actual usa <code>password_hash()</code> y <code>password_verify()</code> de PHP. Si usas SHA2 en SQL:</p>\n";
echo "<ul>\n";
echo "<li>Debes modificar <code>includes/auth.php</code> para validación SHA2</li>\n";
echo "<li>O generar hashes compatibles con PHP desde SQL (más complejo)</li>\n";
echo "<li>O usar un método híbrido</li>\n";
echo "</ul>\n";
echo "</div>\n";

echo "<h3>🔧 FUNCIONES ÚTILES DE MYSQL</h3>\n";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>\n";
echo "<tr><th>Función</th><th>Descripción</th><th>Ejemplo</th></tr>\n";
echo "<tr><td><strong>SHA2()</strong></td><td>Hash SHA-256</td><td>SHA2('password', 256)</td></tr>\n";
echo "<tr><td><strong>MD5()</strong></td><td>Hash MD5 (menos seguro)</td><td>MD5('password')</td></tr>\n";
echo "<tr><td><strong>RANDOM_BYTES()</strong></td><td>Bytes aleatorios</td><td>RANDOM_BYTES(16)</td></tr>\n";
echo "<tr><td><strong>HEX()</strong></td><td>Convierte a hexadecimal</td><td>HEX(RANDOM_BYTES(16))</td></tr>\n";
echo "<tr><td><strong>CONCAT()</strong></td><td>Concatena strings</td><td>CONCAT('pass', 'salt')</td></tr>\n";
echo "<tr><td><strong>UUID()</strong></td><td>ID único universal</td><td>UUID()</td></tr>\n";
echo "</table>\n";

echo "<div class='success'>\n";
echo "<h4>💡 RECOMENDACIÓN FINAL</h4>\n";
echo "<p>Para inserción masiva rápida y compatible:</p>\n";
echo "<ol>\n";
echo "<li>Usa SHA2 con salt para generar contraseñas en SQL</li>\n";
echo "<li>Contraseña inicial: 'estudiante123' para todos</li>\n";
echo "<li>Los estudiantes pueden cambiar su contraseña después del primer login</li>\n";
echo "<li>Modifica la validación de login para usar SHA2 en lugar de password_verify()</li>\n";
echo "</ol>\n";
echo "</div>\n";
?>