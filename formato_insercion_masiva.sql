-- ================================================================
-- FORMATO PARA INSERCIÓN MASIVA DE ESTUDIANTES
-- Ejecutar estas consultas en orden secuencial
-- ================================================================

-- PASO 1: INSERTAR EN TABLA USUARIOS (datos base del estudiante)
INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado, fecha_creacion) VALUES
('12345678', 'Juan Carlos', 'Pérez García', 'juan.perez@email.com', '987654321', 'Av. Lima 123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'a1b2c3d4e5f6789012345678', 4, 1, NOW()),
('87654321', 'María José', 'González López', 'maria.gonzalez@email.com', '987654322', 'Jr. Cusco 456', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'b2c3d4e5f6789012345678a1', 4, 1, NOW()),
('11223344', 'Carlos Alberto', 'Rodríguez Vega', 'carlos.rodriguez@email.com', '987654323', 'Av. Arequipa 789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'c3d4e5f6789012345678a1b2', 4, 1, NOW()),
('44332211', 'Ana Sofía', 'Martínez Torres', 'ana.martinez@email.com', '987654324', 'Av. Brasil 321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'd4e5f6789012345678a1b2c3', 4, 1, NOW()),
('55667788', 'Luis Miguel', 'Fernández Silva', NULL, NULL, 'Jr. Tacna 654', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'e5f6789012345678a1b2c3d4', 4, 1, NOW());

-- PASO 2: INSERTAR EN TABLA ESTUDIANTES (datos específicos del estudiante)
-- Nota: Debes obtener los usuario_id generados del paso anterior
INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) VALUES
-- Asumiendo que los usuario_id generados fueron 59, 60, 61, 62, 63
(59, '2010-03-15', 'M', 1, 1),  -- Juan Carlos en Primero A
(60, '2010-07-22', 'F', 1, 1),  -- María José en Primero A
(61, '2009-11-08', 'M', 2, 1),  -- Carlos Alberto en Primero B
(62, '2010-01-30', 'F', 2, 1),  -- Ana Sofía en Primero B
(63, '2009-09-14', 'M', 3, 1);  -- Luis Miguel en Primero C

-- PASO 3: INSERTAR EN TABLA APODERADOS (información familiar)
INSERT INTO apoderados (estudiante_id, 
                       padre_nombres, padre_apellidos, padre_dni, padre_telefono, padre_correo,
                       madre_nombres, madre_apellidos, madre_dni, madre_telefono, madre_correo,
                       apoderado_nombres, apoderado_apellidos, apoderado_dni, apoderado_telefono, apoderado_correo, apoderado_parentesco,
                       estado) VALUES
-- Juan Carlos Pérez García (usuario_id: 59)
(59, 
 'Roberto Carlos', 'Pérez Mendoza', '40123456', '987111111', 'roberto.perez@email.com',
 'Carmen Rosa', 'García Flores', '40123457', '987222222', 'carmen.garcia@email.com',
 'Roberto Carlos', 'Pérez Mendoza', '40123456', '987111111', 'roberto.perez@email.com', 'Padre',
 1),

-- María José González López (usuario_id: 60)
(60,
 'José Luis', 'González Ruiz', '40234567', '987333333', 'jose.gonzalez@email.com',
 'Patricia Elena', 'López Castro', '40234568', '987444444', 'patricia.lopez@email.com',
 'Patricia Elena', 'López Castro', '40234568', '987444444', 'patricia.lopez@email.com', 'Madre',
 1),

-- Carlos Alberto Rodríguez Vega (usuario_id: 61)
(61,
 'Alberto Miguel', 'Rodríguez Soto', '40345678', '987555555', 'alberto.rodriguez@email.com',
 'Rosa María', 'Vega Herrera', '40345679', '987666666', 'rosa.vega@email.com',
 'Elena Carmen', 'Vega Morales', '40345680', '987777777', 'elena.vega@email.com', 'Abuela',
 1),

-- Ana Sofía Martínez Torres (usuario_id: 62)
(62,
 NULL, NULL, NULL, NULL, NULL,  -- Padre no registrado
 'Sofía Isabel', 'Torres Ramírez', '40456789', '987888888', 'sofia.torres@email.com',
 'Sofía Isabel', 'Torres Ramírez', '40456789', '987888888', 'sofia.torres@email.com', 'Madre',
 1),

-- Luis Miguel Fernández Silva (usuario_id: 63)
(63,
 'Miguel Ángel', 'Fernández Díaz', '40567890', '987999999', 'miguel.fernandez@email.com',
 'Carmen Luz', 'Silva Paredes', '40567891', '987000000', 'carmen.silva@email.com',
 'Miguel Ángel', 'Fernández Díaz', '40567890', '987999999', 'miguel.fernandez@email.com', 'Padre',
 1);

-- ================================================================
-- PLANTILLA PARA USAR CON DATOS REALES
-- ================================================================

-- TEMPLATE USUARIOS:
/*
INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado, fecha_creacion) VALUES
('DNI_8_DIGITOS', 'NOMBRES_COMPLETOS', 'APELLIDOS_COMPLETOS', 'correo@email.com', 'TELEFONO', 'DIRECCION', 'PASSWORD_HASH', 'SALT_32_CHARS', 4, 1, NOW());
*/

-- TEMPLATE ESTUDIANTES:
/*
INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) VALUES
(USUARIO_ID_GENERADO, 'YYYY-MM-DD', 'M_o_F', SECCION_ID, 1);
*/

-- TEMPLATE APODERADOS:
/*
INSERT INTO apoderados (estudiante_id, 
                       padre_nombres, padre_apellidos, padre_dni, padre_telefono, padre_correo,
                       madre_nombres, madre_apellidos, madre_dni, madre_telefono, madre_correo,
                       apoderado_nombres, apoderado_apellidos, apoderado_dni, apoderado_telefono, apoderado_correo, apoderado_parentesco,
                       estado) VALUES
(USUARIO_ID_GENERADO,
 'PADRE_NOMBRES', 'PADRE_APELLIDOS', 'PADRE_DNI', 'PADRE_TELEFONO', 'PADRE_CORREO',
 'MADRE_NOMBRES', 'MADRE_APELLIDOS', 'MADRE_DNI', 'MADRE_TELEFONO', 'MADRE_CORREO',
 'APODERADO_NOMBRES', 'APODERADO_APELLIDOS', 'APODERADO_DNI', 'APODERADO_TELEFONO', 'APODERADO_CORREO', 'PARENTESCO',
 1);
*/

-- ================================================================
-- VALORES DE REFERENCIA
-- ================================================================

-- SECCIONES DISPONIBLES:
-- 1 = Primero A,    2 = Primero B,    3 = Primero C
-- 4 = Segundo A,    5 = Segundo B,    6 = Segundo C
-- 7 = Tercero A,    8 = Tercero B,    9 = Tercero C
-- 10 = Cuarto A,    11 = Cuarto B,    12 = Cuarto C
-- 13 = Quinto A,    14 = Quinto B,    15 = Quinto C

-- GÉNEROS:
-- 'M' = Masculino
-- 'F' = Femenino

-- PARENTESCOS:
-- 'Padre', 'Madre', 'Abuelo', 'Abuela', 'Tío', 'Tía', 'Hermano', 'Hermana', 'Tutor Legal', 'Otro'

-- PASSWORD HASH:
-- Usar: PASSWORD('contraseña_deseada') o generar con PHP: password_hash('contraseña', PASSWORD_DEFAULT)

-- SALT:
-- Generar 32 caracteres aleatorios hexadecimales: ejemplo 'a1b2c3d4e5f6789012345678'

-- ================================================================
-- MÉTODO ALTERNATIVO CON AUTO-INCREMENT
-- ================================================================

-- Si quieres obtener automáticamente los IDs:
/*
-- Paso 1: Insertar usuarios uno por uno y capturar el ID
INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado) 
VALUES ('12345678', 'Juan Carlos', 'Pérez García', 'juan@email.com', '987654321', 'Lima 123', 'hash', 'salt', 4, 1);
SET @last_student_id = LAST_INSERT_ID();

-- Paso 2: Usar el ID capturado
INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) 
VALUES (@last_student_id, '2010-03-15', 'M', 1, 1);

INSERT INTO apoderados (estudiante_id, padre_nombres, padre_apellidos, ...) 
VALUES (@last_student_id, 'Roberto', 'Pérez', ...);

-- Repetir para cada estudiante
*/