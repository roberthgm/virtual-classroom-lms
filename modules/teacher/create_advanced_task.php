<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');

$pageTitle = 'Crear Tarea Avanzada - Docente';
$db = DatabaseConnection::getInstance();

$success = '';
$error = '';

// Función para manejar subida de archivos
function handleFileUpload($file, $uploadDir) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error en la subida del archivo');
    }
    
    $allowedTypes = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif', 'txt', 'zip', 'rar'];
    $maxSize = 10 * 1024 * 1024; // 10MB
    
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileExtension, $allowedTypes)) {
        throw new Exception('Tipo de archivo no permitido. Tipos permitidos: ' . implode(', ', $allowedTypes));
    }
    
    if ($file['size'] > $maxSize) {
        throw new Exception('El archivo es demasiado grande. Máximo 10MB');
    }
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $fileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
    $filePath = $uploadDir . '/' . $fileName;
    
    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        throw new Exception('No se pudo guardar el archivo');
    }
    
    return [
        'nombre_original' => $file['name'],
        'nombre_archivo' => $fileName,
        'ruta_archivo' => $filePath,
        'tipo_archivo' => $file['type'],
        'tamano_archivo' => $file['size']
    ];
}

// Procesar formulario de creación de tarea
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'create_advanced_task') {
    try {
        $db->beginTransaction();
        
        // Datos básicos de la tarea
        $titulo = trim($_POST['titulo']);
        $descripcion = trim($_POST['descripcion']);
        $curso_grado_id = $_POST['curso_grado_id'];
        $fecha_entrega = $_POST['fecha_entrega'];
        $tipo_evaluacion = $_POST['tipo_evaluacion'];
        $puntaje_maximo = $_POST['puntaje_maximo'] ?? 20;
        $permite_multiples_archivos = isset($_POST['permite_multiples_archivos']) ? 1 : 0;
        $instrucciones_especiales = trim($_POST['instrucciones_especiales']);
        
        // Crear la tarea principal
        $sql = "INSERT INTO tareas (curso_grado_id, titulo, descripcion, fecha_asignacion, fecha_entrega, tipo_evaluacion, 
                puntaje_maximo, permite_multiples_archivos, instrucciones_especiales, estado, creado_por) 
                VALUES (?, ?, ?, NOW(), ?, ?, ?, ?, ?, 1, ?)";
        
        $result = $db->query($sql, [
            $curso_grado_id, $titulo, $descripcion, $fecha_entrega, $tipo_evaluacion,
            $puntaje_maximo, $permite_multiples_archivos, $instrucciones_especiales, $_SESSION['user_id']
        ]);
        
        $tarea_id = $db->lastInsertId();
        
        // Procesar archivos PDF de apoyo
        if (isset($_FILES['archivos_apoyo']) && $_FILES['archivos_apoyo']['name'][0] != '') {
            foreach ($_FILES['archivos_apoyo']['name'] as $key => $name) {
                if ($_FILES['archivos_apoyo']['error'][$key] == UPLOAD_ERR_OK) {
                    $file = [
                        'name' => $_FILES['archivos_apoyo']['name'][$key],
                        'type' => $_FILES['archivos_apoyo']['type'][$key],
                        'tmp_name' => $_FILES['archivos_apoyo']['tmp_name'][$key],
                        'error' => $_FILES['archivos_apoyo']['error'][$key],
                        'size' => $_FILES['archivos_apoyo']['size'][$key]
                    ];
                    
                    $fileInfo = handleFileUpload($file, 'uploads/tareas');
                    $descripcion_archivo = $_POST['descripcion_archivos'][$key] ?? '';
                    
                    $sql = "INSERT INTO archivos_tarea (tarea_id, nombre_original, nombre_archivo, ruta_archivo, 
                            tipo_archivo, tamano_archivo, descripcion, subido_por) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $db->query($sql, [
                        $tarea_id, $fileInfo['nombre_original'], $fileInfo['nombre_archivo'],
                        $fileInfo['ruta_archivo'], $fileInfo['tipo_archivo'], $fileInfo['tamano_archivo'],
                        $descripcion_archivo, $_SESSION['user_id']
                    ]);
                }
            }
        }
        
        // Procesar preguntas
        if (isset($_POST['preguntas']) && is_array($_POST['preguntas'])) {
            foreach ($_POST['preguntas'] as $index => $pregunta_data) {
                if (empty(trim($pregunta_data['texto']))) continue;
                
                $tipo_pregunta = $pregunta_data['tipo'];
                $pregunta_texto = trim($pregunta_data['texto']);
                $puntos = $pregunta_data['puntos'] ?? 1;
                $opciones = null;
                $respuesta_correcta = null;
                
                // Procesar según tipo de pregunta
                switch ($tipo_pregunta) {
                    case 'opcion_multiple':
                        $opciones = json_encode($pregunta_data['opciones'] ?? []);
                        $respuesta_correcta = $pregunta_data['respuesta_correcta'] ?? '';
                        break;
                    case 'verdadero_falso':
                        $opciones = json_encode(['Verdadero', 'Falso']);
                        $respuesta_correcta = $pregunta_data['respuesta_correcta'] ?? '';
                        break;
                    case 'respuesta_libre':
                        // No necesita opciones ni respuesta correcta predefinida
                        break;
                }
                
                $sql = "INSERT INTO preguntas_tarea (tarea_id, tipo_pregunta, pregunta, opciones, 
                        respuesta_correcta, puntos, orden) VALUES (?, ?, ?, ?, ?, ?, ?)";
                
                $db->query($sql, [
                    $tarea_id, $tipo_pregunta, $pregunta_texto, $opciones,
                    $respuesta_correcta, $puntos, $index + 1
                ]);
            }
        }
        
        $db->commit();
        $success = "Tarea avanzada creada exitosamente";
        
    } catch (Exception $e) {
        $db->rollback();
        $error = "Error al crear tarea: " . $e->getMessage();
    }
}

// Obtener cursos asignados al docente desde horarios dinámicos (igual que materials.php)
$sql = "SELECT DISTINCT 
            h.curso_grado_id,
            c.nombre as curso_nombre, 
            g.nombre as grado_nombre,
            s.nombre as seccion_nombre
        FROM horarios h
        JOIN cursosgrados cg ON h.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN secciones s ON h.seccion_id = s.seccion_id
        WHERE h.docente_id = ? AND h.estado = 1
        ORDER BY c.nombre, g.nombre, s.nombre";
$cursos_docente = $db->query($sql, [$_SESSION['user_id']])->fetchAll();

// Si no hay horarios asignados, usar el sistema simplificado
if (empty($cursos_docente)) {
    $sql = "SELECT DISTINCT adc.curso_id as curso_grado_id, c.nombre as curso_nombre, adc.id as asignacion_id,
                   'Sin asignar' as grado_nombre, 'Sin asignar' as seccion_nombre
            FROM asignacion_docente_curso adc
            JOIN cursos c ON adc.curso_id = c.curso_id
            WHERE adc.docente_id = ? AND adc.estado = 1
            ORDER BY c.nombre";
    $cursos_docente = $db->query($sql, [$_SESSION['user_id']])->fetchAll();
}

?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/navbar.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-3">
            <?php include '../../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-md-9">
            <div class="fade-in">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-primary">
                        <i class="fas fa-plus-circle me-2"></i>
                        Crear Tarea Avanzada
                    </h2>
                    <a href="tasks.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Tareas
                    </a>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" id="advancedTaskForm">
                            <input type="hidden" name="action" value="create_advanced_task">
                            
                            <!-- Información básica -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Curso *</label>
                                    <select name="curso_grado_id" class="form-select" required>
                                        <option value="">Seleccionar curso</option>
                                        <?php foreach ($cursos_docente as $curso): ?>
                                            <option value="<?php echo $curso['curso_grado_id']; ?>">
                                                <?php echo $curso['curso_nombre'] . ' - ' . $curso['grado_nombre'] . ' - ' . $curso['seccion_nombre']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipo de Evaluación *</label>
                                    <select name="tipo_evaluacion" class="form-select" required>
                                        <option value="TAREA">Tarea Práctica</option>
                                        <option value="EXAMEN">Examen</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Título *</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="255"
                                       placeholder="Ej: Ensayo sobre el Cambio Climático">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción *</label>
                                <textarea name="descripcion" class="form-control" rows="4" required
                                          placeholder="Describe los objetivos, requisitos y criterios de evaluación..."></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha y Hora de Entrega *</label>
                                    <input type="datetime-local" name="fecha_entrega" class="form-control" required
                                           min="<?php echo date('Y-m-d\TH:i'); ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Puntaje Máximo</label>
                                    <input type="number" name="puntaje_maximo" class="form-control" 
                                           value="20" min="1" max="100" step="0.1">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Instrucciones Especiales</label>
                                <textarea name="instrucciones_especiales" class="form-control" rows="3"
                                          placeholder="Instrucciones adicionales para los estudiantes..."></textarea>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permite_multiples_archivos" 
                                           id="permite_multiples_archivos" checked>
                                    <label class="form-check-label" for="permite_multiples_archivos">
                                        Permitir múltiples archivos en las entregas de estudiantes
                                    </label>
                                </div>
                            </div>

                            <!-- Archivos de apoyo -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5><i class="fas fa-file-pdf me-2"></i>Archivos de Apoyo (PDF, DOC, etc.)</h5>
                                </div>
                                <div class="card-body">
                                    <div id="archivos-container">
                                        <div class="archivo-item mb-3">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="file" name="archivos_apoyo[]" class="form-control"
                                                           accept=".pdf,.doc,.docx,.txt">
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="text" name="descripcion_archivos[]" class="form-control"
                                                           placeholder="Descripción del archivo">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addArchivo()">
                                        <i class="fas fa-plus me-2"></i>Agregar Otro Archivo
                                    </button>
                                </div>
                            </div>

                            <!-- Preguntas -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5><i class="fas fa-question-circle me-2"></i>Preguntas del Examen/Evaluación</h5>
                                </div>
                                <div class="card-body">
                                    <div id="preguntas-container">
                                        <!-- Las preguntas se agregarán dinámicamente -->
                                    </div>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-success btn-sm" 
                                                onclick="addPregunta('opcion_multiple')">
                                            <i class="fas fa-list me-2"></i>Opción Múltiple
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-sm" 
                                                onclick="addPregunta('respuesta_libre')">
                                            <i class="fas fa-edit me-2"></i>Respuesta Libre
                                        </button>
                                        <button type="button" class="btn btn-outline-warning btn-sm" 
                                                onclick="addPregunta('verdadero_falso')">
                                            <i class="fas fa-check-circle me-2"></i>Verdadero/Falso
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>Crear Tarea Avanzada
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let preguntaIndex = 0;

function addArchivo() {
    const container = document.getElementById('archivos-container');
    const div = document.createElement('div');
    div.className = 'archivo-item mb-3';
    div.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <input type="file" name="archivos_apoyo[]" class="form-control" accept=".pdf,.doc,.docx,.txt">
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" name="descripcion_archivos[]" class="form-control" placeholder="Descripción del archivo">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeArchivo(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.appendChild(div);
}

function removeArchivo(button) {
    button.closest('.archivo-item').remove();
}

function addPregunta(tipo) {
    const container = document.getElementById('preguntas-container');
    const div = document.createElement('div');
    div.className = 'pregunta-item card mb-3';
    
    let preguntaHTML = `
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Pregunta ${preguntaIndex + 1} - ${getTipoPreguntaLabel(tipo)}</h6>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removePregunta(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="card-body">
            <input type="hidden" name="preguntas[${preguntaIndex}][tipo]" value="${tipo}">
            
            <div class="mb-3">
                <label class="form-label">Texto de la Pregunta</label>
                <textarea name="preguntas[${preguntaIndex}][texto]" class="form-control" rows="2" required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Puntos</label>
                    <input type="number" name="preguntas[${preguntaIndex}][puntos]" class="form-control" 
                           value="1" min="0.5" max="20" step="0.5">
                </div>
    `;
    
    if (tipo === 'opcion_multiple') {
        preguntaHTML += `
                <div class="col-md-6">
                    <label class="form-label">Respuesta Correcta</label>
                    <select name="preguntas[${preguntaIndex}][respuesta_correcta]" class="form-select" required>
                        <option value="">Seleccionar</option>
                        <option value="A">Opción A</option>
                        <option value="B">Opción B</option>
                        <option value="C">Opción C</option>
                        <option value="D">Opción D</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-3">
                <label class="form-label">Opciones</label>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <div class="input-group">
                            <span class="input-group-text">A</span>
                            <input type="text" name="preguntas[${preguntaIndex}][opciones][]" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="input-group">
                            <span class="input-group-text">B</span>
                            <input type="text" name="preguntas[${preguntaIndex}][opciones][]" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="input-group">
                            <span class="input-group-text">C</span>
                            <input type="text" name="preguntas[${preguntaIndex}][opciones][]" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="input-group">
                            <span class="input-group-text">D</span>
                            <input type="text" name="preguntas[${preguntaIndex}][opciones][]" class="form-control" required>
                        </div>
                    </div>
                </div>
            </div>
        `;
    } else if (tipo === 'verdadero_falso') {
        preguntaHTML += `
                <div class="col-md-6">
                    <label class="form-label">Respuesta Correcta</label>
                    <select name="preguntas[${preguntaIndex}][respuesta_correcta]" class="form-select" required>
                        <option value="">Seleccionar</option>
                        <option value="Verdadero">Verdadero</option>
                        <option value="Falso">Falso</option>
                    </select>
                </div>
            </div>
        `;
    } else {
        preguntaHTML += `
                <div class="col-md-6">
                    <label class="form-label">Tipo de Respuesta</label>
                    <select class="form-select" disabled>
                        <option>Respuesta Libre</option>
                    </select>
                </div>
            </div>
        `;
    }
    
    preguntaHTML += `
        </div>
    `;
    
    div.innerHTML = preguntaHTML;
    container.appendChild(div);
    preguntaIndex++;
}

function removePregunta(button) {
    button.closest('.pregunta-item').remove();
}

function getTipoPreguntaLabel(tipo) {
    switch (tipo) {
        case 'opcion_multiple': return 'Opción Múltiple';
        case 'respuesta_libre': return 'Respuesta Libre';
        case 'verdadero_falso': return 'Verdadero/Falso';
        default: return tipo;
    }
}

// Validación del formulario
document.getElementById('advancedTaskForm').addEventListener('submit', function(e) {
    const titulo = document.querySelector('[name="titulo"]').value.trim();
    const descripcion = document.querySelector('[name="descripcion"]').value.trim();
    const curso = document.querySelector('[name="curso_grado_id"]').value;
    const fecha = document.querySelector('[name="fecha_entrega"]').value;
    
    if (!titulo || !descripcion || !curso || !fecha) {
        e.preventDefault();
        alert('Por favor complete todos los campos obligatorios');
        return;
    }
    
    // Confirmar creación
    if (!confirm('¿Está seguro de crear esta tarea avanzada?')) {
        e.preventDefault();
    }
});
</script>

<?php include '../../includes/footer.php'; ?>