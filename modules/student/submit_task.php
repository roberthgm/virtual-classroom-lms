<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');

$pageTitle = 'Entregar Tarea - Estudiante';
$database = new Database();
$pdo = $database->connect();

$success = '';
$error = '';
$tarea_id = $_GET['tarea_id'] ?? 0;

// Función para manejar subida de archivos de estudiantes
function handleStudentFileUpload($file, $uploadDir) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error en la subida del archivo');
    }
    
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt', 'zip', 'rar'];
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
    
    $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']);
    
    return [
        'nombre_original' => $file['name'],
        'nombre_archivo' => $fileName,
        'ruta_archivo' => $filePath,
        'tipo_archivo' => $file['type'],
        'tamano_archivo' => $file['size'],
        'es_imagen' => $isImage
    ];
}

// Obtener información de la tarea
$sql = "SELECT t.*, c.nombre as curso_nombre, g.nombre as grado_nombre, u.nombres, u.apellidos,
        COUNT(pt.pregunta_id) as total_preguntas
        FROM tareas t
        JOIN cursosgrados cg ON t.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN usuarios u ON t.creado_por = u.usuario_id
        LEFT JOIN preguntas_tarea pt ON t.tarea_id = pt.tarea_id
        WHERE t.tarea_id = ? AND t.estado = 1
        GROUP BY t.tarea_id";

$stmt = $pdo->prepare($sql);
$stmt->execute([$tarea_id]);
$tarea = $stmt->fetch();

if (!$tarea) {
    header('Location: my_tasks.php?error=Tarea no encontrada');
    exit;
}

// Verificar si el estudiante ya entregó la tarea
$sql = "SELECT * FROM entregastareas WHERE tarea_id = ? AND estudiante_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$tarea_id, $_SESSION['user_id']]);
$entrega_existente = $stmt->fetch();

// Obtener preguntas de la tarea
$sql = "SELECT * FROM preguntas_tarea WHERE tarea_id = ? ORDER BY orden";
$stmt = $pdo->prepare($sql);
$stmt->execute([$tarea_id]);
$preguntas = $stmt->fetchAll();

// Obtener archivos de apoyo de la tarea
$sql = "SELECT * FROM archivos_tarea WHERE tarea_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$tarea_id]);
$archivos_apoyo = $stmt->fetchAll();

// Procesar entrega de tarea
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'submit_task') {
    try {
        $pdo->beginTransaction();
        
        // Crear o actualizar la entrega
        if ($entrega_existente) {
            $entrega_id = $entrega_existente['entrega_id'];
            
            // Actualizar entrega existente
            $sql = "UPDATE entregastareas SET 
                    comentario = ?, fecha_entrega = NOW(), estado = 'ENTREGADO'
                    WHERE entrega_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST['comentario'] ?? '', $entrega_id]);
            
        } else {
            // Crear nueva entrega
            $sql = "INSERT INTO entregastareas (tarea_id, estudiante_id, comentario, fecha_entrega, estado)
                    VALUES (?, ?, ?, NOW(), 'ENTREGADO')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tarea_id, $_SESSION['user_id'], $_POST['comentario'] ?? '']);
            $entrega_id = $pdo->lastInsertId();
        }
        
        // Procesar respuestas a preguntas
        if (isset($_POST['respuestas']) && is_array($_POST['respuestas'])) {
            foreach ($_POST['respuestas'] as $pregunta_id => $respuesta) {
                if (empty(trim($respuesta))) continue;
                
                // Eliminar respuesta anterior si existe
                $sql = "DELETE FROM respuestas_tarea_estudiante WHERE entrega_id = ? AND pregunta_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$entrega_id, $pregunta_id]);
                
                // Obtener información de la pregunta para verificar respuesta correcta
                $sql = "SELECT * FROM preguntas_tarea WHERE pregunta_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$pregunta_id]);
                $pregunta = $stmt->fetch();
                
                $es_correcta = false;
                $puntos_obtenidos = 0;
                
                // Calcular puntuación automática para preguntas cerradas
                if ($pregunta['tipo_pregunta'] == 'opcion_multiple' || $pregunta['tipo_pregunta'] == 'verdadero_falso') {
                    if (trim($respuesta) === trim($pregunta['respuesta_correcta'])) {
                        $es_correcta = true;
                        $puntos_obtenidos = $pregunta['puntos'];
                    }
                } elseif ($pregunta['tipo_pregunta'] == 'respuesta_libre') {
                    // Las respuestas libres requieren revisión manual del docente
                    $puntos_obtenidos = 0;
                }
                
                // Insertar nueva respuesta
                $sql = "INSERT INTO respuestas_tarea_estudiante 
                        (entrega_id, pregunta_id, respuesta, puntos_obtenidos, es_correcta)
                        VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$entrega_id, $pregunta_id, $respuesta, $puntos_obtenidos, $es_correcta]);
            }
        }
        
        // Procesar archivos subidos por el estudiante
        if (isset($_FILES['archivos_estudiante']) && $_FILES['archivos_estudiante']['name'][0] != '') {
            // Eliminar archivos anteriores si existe una entrega previa
            if ($entrega_existente) {
                $sql = "SELECT * FROM archivos_entrega_estudiante WHERE entrega_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$entrega_id]);
                $archivos_anteriores = $stmt->fetchAll();
                
                foreach ($archivos_anteriores as $archivo) {
                    if (file_exists($archivo['ruta_archivo'])) {
                        unlink($archivo['ruta_archivo']);
                    }
                }
                
                $sql = "DELETE FROM archivos_entrega_estudiante WHERE entrega_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$entrega_id]);
            }
            
            foreach ($_FILES['archivos_estudiante']['name'] as $key => $name) {
                if ($_FILES['archivos_estudiante']['error'][$key] == UPLOAD_ERR_OK) {
                    $file = [
                        'name' => $_FILES['archivos_estudiante']['name'][$key],
                        'type' => $_FILES['archivos_estudiante']['type'][$key],
                        'tmp_name' => $_FILES['archivos_estudiante']['tmp_name'][$key],
                        'error' => $_FILES['archivos_estudiante']['error'][$key],
                        'size' => $_FILES['archivos_estudiante']['size'][$key]
                    ];
                    
                    $fileInfo = handleStudentFileUpload($file, 'uploads/entregas');
                    $descripcion_archivo = $_POST['descripcion_archivos_estudiante'][$key] ?? '';
                    
                    $sql = "INSERT INTO archivos_entrega_estudiante 
                            (entrega_id, nombre_original, nombre_archivo, ruta_archivo, 
                             tipo_archivo, tamano_archivo, es_imagen, descripcion) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        $entrega_id, $fileInfo['nombre_original'], $fileInfo['nombre_archivo'],
                        $fileInfo['ruta_archivo'], $fileInfo['tipo_archivo'], $fileInfo['tamano_archivo'],
                        $fileInfo['es_imagen'], $descripcion_archivo
                    ]);
                }
            }
        }
        
        $pdo->commit();
        $success = "Tarea entregada exitosamente";
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Error al entregar tarea: " . $e->getMessage();
    }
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
                        <i class="fas fa-upload me-2"></i>
                        Entregar Tarea
                    </h2>
                    <a href="my_tasks.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Mis Tareas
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

                <!-- Información de la Tarea -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Información de la Tarea
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Título:</strong> <?php echo htmlspecialchars($tarea['titulo']); ?></p>
                                <p><strong>Curso:</strong> <?php echo htmlspecialchars($tarea['curso_nombre'] . ' - ' . $tarea['grado_nombre']); ?></p>
                                <p><strong>Docente:</strong> <?php echo htmlspecialchars($tarea['nombres'] . ' ' . $tarea['apellidos']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Tipo:</strong> 
                                    <span class="badge bg-<?php echo $tarea['tipo_evaluacion'] == 'EXAMEN' ? 'danger' : 'success'; ?>">
                                        <?php echo $tarea['tipo_evaluacion'] == 'TAREA' ? 'Tarea Práctica' : 'Examen'; ?>
                                    </span>
                                </p>
                                <p><strong>Puntaje Máximo:</strong> <?php echo $tarea['puntaje_maximo']; ?> puntos</p>
                                <p><strong>Fecha de Entrega:</strong> 
                                    <span class="<?php echo strtotime($tarea['fecha_entrega']) < time() ? 'text-danger' : 'text-success'; ?>">
                                        <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_entrega'])); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        
                        <?php if (!empty($tarea['descripcion'])): ?>
                            <div class="mt-3">
                                <strong>Descripción:</strong>
                                <p class="mt-2"><?php echo nl2br(htmlspecialchars($tarea['descripcion'])); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($tarea['instrucciones_especiales'])): ?>
                            <div class="mt-3 p-3 bg-light rounded">
                                <strong><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Instrucciones Especiales:</strong>
                                <p class="mt-2 mb-0"><?php echo nl2br(htmlspecialchars($tarea['instrucciones_especiales'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Archivos de Apoyo -->
                <?php if (!empty($archivos_apoyo)): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-paperclip me-2"></i>
                                Material de Apoyo (<?php echo count($archivos_apoyo); ?> archivos)
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($archivos_apoyo as $archivo): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-pdf me-2 text-danger fs-4"></i>
                                                <div>
                                                    <a href="<?php echo htmlspecialchars($archivo['ruta_archivo']); ?>" 
                                                       target="_blank" class="text-decoration-none">
                                                        <strong><?php echo htmlspecialchars($archivo['nombre_original']); ?></strong>
                                                    </a>
                                                    <br>
                                                    <small class="text-muted">
                                                        Tamaño: <?php echo round($archivo['tamano_archivo'] / 1024, 2); ?> KB
                                                    </small>
                                                    <?php if (!empty($archivo['descripcion'])): ?>
                                                        <br><small class="text-info"><?php echo htmlspecialchars($archivo['descripcion']); ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <a href="/<?php echo htmlspecialchars($archivo['ruta_archivo']); ?>" 
                                                   target="_blank" class="btn btn-sm btn-outline-primary me-1">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                                <a href="/<?php echo htmlspecialchars($archivo['ruta_archivo']); ?>" 
                                                   download class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-download"></i> Descargar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Estado de Entrega -->
                <?php if ($entrega_existente): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Ya has entregado esta tarea el <?php echo date('d/m/Y H:i', strtotime($entrega_existente['fecha_entrega'])); ?>.
                        Puedes actualizarla enviando el formulario nuevamente.
                    </div>
                <?php endif; ?>

                <!-- Formulario de Entrega -->
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="action" value="submit_task">

                    <!-- Preguntas de la Tarea -->
                    <?php if (!empty($preguntas)): ?>
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-question-circle me-2"></i>
                                    Preguntas (<?php echo count($preguntas); ?> preguntas)
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($preguntas as $index => $pregunta): ?>
                                    <div class="mb-4 p-3 border rounded">
                                        <h6><strong>Pregunta <?php echo $index + 1; ?> (<?php echo $pregunta['puntos']; ?> puntos):</strong></h6>
                                        <p><?php echo htmlspecialchars($pregunta['pregunta']); ?></p>
                                        
                                        <?php if ($pregunta['tipo_pregunta'] == 'opcion_multiple'): ?>
                                            <?php $opciones = json_decode($pregunta['opciones'], true); ?>
                                            <?php foreach ($opciones as $opcion): ?>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" 
                                                           name="respuestas[<?php echo $pregunta['pregunta_id']; ?>]" 
                                                           value="<?php echo htmlspecialchars($opcion); ?>" 
                                                           id="pregunta_<?php echo $pregunta['pregunta_id']; ?>_<?php echo md5($opcion); ?>">
                                                    <label class="form-check-label" 
                                                           for="pregunta_<?php echo $pregunta['pregunta_id']; ?>_<?php echo md5($opcion); ?>">
                                                        <?php echo htmlspecialchars($opcion); ?>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                            
                                        <?php elseif ($pregunta['tipo_pregunta'] == 'verdadero_falso'): ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" 
                                                       name="respuestas[<?php echo $pregunta['pregunta_id']; ?>]" 
                                                       value="Verdadero" 
                                                       id="pregunta_<?php echo $pregunta['pregunta_id']; ?>_verdadero">
                                                <label class="form-check-label" for="pregunta_<?php echo $pregunta['pregunta_id']; ?>_verdadero">
                                                    Verdadero
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" 
                                                       name="respuestas[<?php echo $pregunta['pregunta_id']; ?>]" 
                                                       value="Falso" 
                                                       id="pregunta_<?php echo $pregunta['pregunta_id']; ?>_falso">
                                                <label class="form-check-label" for="pregunta_<?php echo $pregunta['pregunta_id']; ?>_falso">
                                                    Falso
                                                </label>
                                            </div>
                                            
                                        <?php elseif ($pregunta['tipo_pregunta'] == 'respuesta_libre'): ?>
                                            <textarea class="form-control" 
                                                      name="respuestas[<?php echo $pregunta['pregunta_id']; ?>]" 
                                                      rows="4" 
                                                      placeholder="Escribe tu respuesta aquí..."></textarea>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Subida de Archivos -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-upload me-2"></i>
                                Subir Archivos (Imágenes, PDFs, Documentos)
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Puedes subir fotos de tus trabajos, documentos PDF, archivos Word, etc. Máximo 10MB por archivo.
                            </p>
                            
                            <div id="archivos-container">
                                <div class="archivo-item mb-3">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="file" class="form-control" 
                                                   name="archivos_estudiante[]" 
                                                   accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt,.zip,.rar">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" 
                                                   name="descripcion_archivos_estudiante[]" 
                                                   placeholder="Descripción (opcional)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="agregarArchivoEstudiante()">
                                <i class="fas fa-plus me-2"></i>Agregar otro archivo
                            </button>
                        </div>
                    </div>

                    <!-- Comentarios -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-comment me-2"></i>
                                Comentarios Adicionales
                            </h5>
                        </div>
                        <div class="card-body">
                            <textarea class="form-control" name="comentario" rows="4" 
                                      placeholder="Agregar cualquier comentario o explicación sobre tu entrega (opcional)..."><?php echo $entrega_existente ? htmlspecialchars($entrega_existente['comentario']) : ''; ?></textarea>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-success btn-lg me-2">
                            <i class="fas fa-paper-plane me-2"></i>
                            <?php echo $entrega_existente ? 'Actualizar Entrega' : 'Entregar Tarea'; ?>
                        </button>
                        <a href="my_tasks.php" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Función para agregar más campos de archivo para estudiantes
function agregarArchivoEstudiante() {
    const container = document.getElementById('archivos-container');
    const newItem = document.createElement('div');
    newItem.className = 'archivo-item mb-3';
    newItem.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <input type="file" class="form-control" 
                       name="archivos_estudiante[]" 
                       accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt,.zip,.rar">
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" class="form-control" 
                           name="descripcion_archivos_estudiante[]" 
                           placeholder="Descripción (opcional)">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.archivo-item').remove()">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.appendChild(newItem);
}

// Validación del formulario
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>

<?php include '../../includes/footer.php'; ?>