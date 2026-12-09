<?php
echo "<h2>📊 MAPEO DE DATOS DEL FORMULARIO A LA BASE DE DATOS</h2>\n";
echo "<style>
    table { border-collapse: collapse; width: 100%; margin: 20px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; font-weight: bold; }
    .obligatorio { background-color: #ffebee; }
    .opcional { background-color: #e8f5e8; }
    .seccion { background-color: #e3f2fd; font-weight: bold; }
</style>\n";

echo "<h3>🎯 PROCESO DE INSERCIÓN (3 TABLAS):</h3>\n";
echo "<ol>\n";
echo "<li><strong>TABLA USUARIOS</strong> - Se crea primero el usuario base</li>\n";
echo "<li><strong>TABLA ESTUDIANTES</strong> - Se vincula con el usuario_id</li>\n";
echo "<li><strong>TABLA APODERADOS</strong> - Se guarda información familiar</li>\n";
echo "</ol>\n";

echo "<table>\n";
echo "<tr class='seccion'>\n";
echo "<th>CAMPO DEL FORMULARIO</th>\n";
echo "<th>TABLA DESTINO</th>\n";
echo "<th>CAMPO EN BD</th>\n";
echo "<th>TIPO</th>\n";
echo "<th>OBLIGATORIO</th>\n";
echo "<th>PROCESAMIENTO</th>\n";
echo "</tr>\n";

// Datos del estudiante
echo "<tr class='seccion'><td colspan='6'>🎓 INFORMACIÓN DEL ESTUDIANTE</td></tr>\n";

$campos_estudiante = [
    ['DNI', 'usuarios', 'dni', 'VARCHAR(8)', 'SÍ', 'Directo - debe ser único'],
    ['Nombres', 'usuarios', 'nombres', 'VARCHAR(100)', 'SÍ', 'Directo'],
    ['Apellidos', 'usuarios', 'apellidos', 'VARCHAR(100)', 'SÍ', 'Directo'],
    ['Correo', 'usuarios', 'correo', 'VARCHAR(100)', 'NO', 'NULL si está vacío'],
    ['Teléfono', 'usuarios', 'telefono', 'VARCHAR(15)', 'NO', 'NULL si está vacío'],
    ['Dirección', 'usuarios', 'direccion', 'VARCHAR(255)', 'NO', 'Directo'],
    ['Contraseña', 'usuarios', 'password_hash', 'VARCHAR(255)', 'SÍ', 'password_hash() + salt'],
    ['', 'usuarios', 'salt', 'VARCHAR(50)', 'SÍ', 'bin2hex(random_bytes(16))'],
    ['', 'usuarios', 'rol_id', 'INT(11)', 'SÍ', 'Automático = 4 (ESTUDIANTE)'],
    ['', 'usuarios', 'estado', 'TINYINT(1)', 'SÍ', 'Automático = 1 (activo)'],
    ['', 'usuarios', 'fecha_creacion', 'TIMESTAMP', 'SÍ', 'CURRENT_TIMESTAMP automático'],
    ['Fecha Nacimiento', 'estudiantes', 'fecha_nacimiento', 'DATE', 'SÍ', 'Formato YYYY-MM-DD'],
    ['Género', 'estudiantes', 'genero', 'CHAR(1)', 'SÍ', 'M o F'],
    ['Sección', 'estudiantes', 'seccion_id', 'INT(11)', 'SÍ', 'ID de la sección elegida'],
    ['', 'estudiantes', 'estudiante_id', 'INT(11)', 'SÍ', 'FK = usuario_id creado'],
    ['', 'estudiantes', 'estado', 'TINYINT(1)', 'SÍ', 'Automático = 1 (activo)']
];

foreach ($campos_estudiante as $campo) {
    $clase = $campo[4] == 'SÍ' ? 'obligatorio' : 'opcional';
    echo "<tr class='$clase'>\n";
    echo "<td>{$campo[0]}</td>\n";
    echo "<td><strong>{$campo[1]}</strong></td>\n";
    echo "<td><code>{$campo[2]}</code></td>\n";
    echo "<td>{$campo[3]}</td>\n";
    echo "<td>{$campo[4]}</td>\n";
    echo "<td>{$campo[5]}</td>\n";
    echo "</tr>\n";
}

// Información del padre
echo "<tr class='seccion'><td colspan='6'>👨 INFORMACIÓN DEL PADRE</td></tr>\n";

$campos_padre = [
    ['Nombres Padre', 'apoderados', 'padre_nombres', 'VARCHAR(100)', 'NO', 'NULL si vacío'],
    ['Apellidos Padre', 'apoderados', 'padre_apellidos', 'VARCHAR(100)', 'NO', 'NULL si vacío'],
    ['DNI Padre', 'apoderados', 'padre_dni', 'VARCHAR(8)', 'NO', 'NULL si vacío'],
    ['Teléfono Padre', 'apoderados', 'padre_telefono', 'VARCHAR(15)', 'NO', 'NULL si vacío'],
    ['Correo Padre', 'apoderados', 'padre_correo', 'VARCHAR(100)', 'NO', 'NULL si vacío']
];

foreach ($campos_padre as $campo) {
    echo "<tr class='opcional'>\n";
    echo "<td>{$campo[0]}</td>\n";
    echo "<td><strong>{$campo[1]}</strong></td>\n";
    echo "<td><code>{$campo[2]}</code></td>\n";
    echo "<td>{$campo[3]}</td>\n";
    echo "<td>{$campo[4]}</td>\n";
    echo "<td>{$campo[5]}</td>\n";
    echo "</tr>\n";
}

// Información de la madre
echo "<tr class='seccion'><td colspan='6'>👩 INFORMACIÓN DE LA MADRE</td></tr>\n";

$campos_madre = [
    ['Nombres Madre', 'apoderados', 'madre_nombres', 'VARCHAR(100)', 'NO', 'NULL si vacío'],
    ['Apellidos Madre', 'apoderados', 'madre_apellidos', 'VARCHAR(100)', 'NO', 'NULL si vacío'],
    ['DNI Madre', 'apoderados', 'madre_dni', 'VARCHAR(8)', 'NO', 'NULL si vacío'],
    ['Teléfono Madre', 'apoderados', 'madre_telefono', 'VARCHAR(15)', 'NO', 'NULL si vacío'],
    ['Correo Madre', 'apoderados', 'madre_correo', 'VARCHAR(100)', 'NO', 'NULL si vacío']
];

foreach ($campos_madre as $campo) {
    echo "<tr class='opcional'>\n";
    echo "<td>{$campo[0]}</td>\n";
    echo "<td><strong>{$campo[1]}</strong></td>\n";
    echo "<td><code>{$campo[2]}</code></td>\n";
    echo "<td>{$campo[3]}</td>\n";
    echo "<td>{$campo[4]}</td>\n";
    echo "<td>{$campo[5]}</td>\n";
    echo "</tr>\n";
}

// Información del apoderado
echo "<tr class='seccion'><td colspan='6'>🛡️ INFORMACIÓN DEL APODERADO</td></tr>\n";

$campos_apoderado = [
    ['Nombres Apoderado', 'apoderados', 'apoderado_nombres', 'VARCHAR(100)', 'NO', 'NULL si vacío'],
    ['Apellidos Apoderado', 'apoderados', 'apoderado_apellidos', 'VARCHAR(100)', 'NO', 'NULL si vacío'],
    ['DNI Apoderado', 'apoderados', 'apoderado_dni', 'VARCHAR(8)', 'NO', 'NULL si vacío'],
    ['Teléfono Apoderado', 'apoderados', 'apoderado_telefono', 'VARCHAR(15)', 'NO', 'NULL si vacío'],
    ['Correo Apoderado', 'apoderados', 'apoderado_correo', 'VARCHAR(100)', 'NO', 'NULL si vacío'],
    ['Parentesco', 'apoderados', 'apoderado_parentesco', 'VARCHAR(50)', 'NO', 'NULL si vacío'],
    ['', 'apoderados', 'estudiante_id', 'INT(11)', 'SÍ', 'FK = usuario_id del estudiante'],
    ['', 'apoderados', 'estado', 'TINYINT(1)', 'SÍ', 'Automático = 1 (activo)']
];

foreach ($campos_apoderado as $campo) {
    $clase = $campo[4] == 'SÍ' ? 'obligatorio' : 'opcional';
    echo "<tr class='$clase'>\n";
    echo "<td>{$campo[0]}</td>\n";
    echo "<td><strong>{$campo[1]}</strong></td>\n";
    echo "<td><code>{$campo[2]}</code></td>\n";
    echo "<td>{$campo[3]}</td>\n";
    echo "<td>{$campo[4]}</td>\n";
    echo "<td>{$campo[5]}</td>\n";
    echo "</tr>\n";
}

echo "</table>\n";

echo "<h3>🔄 SECUENCIA DE EJECUCIÓN SQL:</h3>\n";
echo "<div style='background: #f5f5f5; padding: 15px; border-left: 4px solid #2196F3;'>\n";
echo "<h4>PASO 1: INSERT en USUARIOS</h4>\n";
echo "<code>INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 4, 1)</code>\n";
echo "<br><br>\n";
echo "<h4>PASO 2: INSERT en ESTUDIANTES</h4>\n";
echo "<code>INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) VALUES (LAST_INSERT_ID(), ?, ?, ?, 1)</code>\n";
echo "<br><br>\n";
echo "<h4>PASO 3: INSERT en APODERADOS</h4>\n";
echo "<code>INSERT INTO apoderados (estudiante_id, padre_nombres, padre_apellidos, ..., madre_nombres, madre_apellidos, ..., apoderado_nombres, apoderado_apellidos, ..., estado) VALUES (LAST_INSERT_ID(), ?, ?, ..., 1)</code>\n";
echo "</div>\n";

echo "<h3>⚡ TRANSACCIÓN:</h3>\n";
echo "<ul>\n";
echo "<li><strong>BEGIN TRANSACTION</strong> - Inicia transacción</li>\n";
echo "<li><strong>INSERT usuarios</strong> - Obtiene usuario_id</li>\n";
echo "<li><strong>INSERT estudiantes</strong> - Usa usuario_id como FK</li>\n";
echo "<li><strong>INSERT apoderados</strong> - Usa usuario_id como FK</li>\n";
echo "<li><strong>COMMIT</strong> - Confirma todos los cambios</li>\n";
echo "<li><strong>ROLLBACK</strong> - Si hay error, deshace todo</li>\n";
echo "</ul>\n";

echo "<div style='background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0;'>\n";
echo "<strong>⚠️ IMPORTANTE:</strong>\n";
echo "<ul>\n";
echo "<li>La contraseña se encripta con <code>password_hash()</code></li>\n";
echo "<li>El salt se genera automáticamente con <code>bin2hex(random_bytes(16))</code></li>\n";
echo "<li>El rol_id se asigna automáticamente como 4 (ESTUDIANTE)</li>\n";
echo "<li>Los campos vacíos se guardan como NULL en la base de datos</li>\n";
echo "<li>Si falla cualquier INSERT, toda la transacción se revierte</li>\n";
echo "</ul>\n";
echo "</div>\n";
?>