<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');
$pageTitle = 'Materiales - Docente';

$db = new Database();
$pdo = $db->connect();

// Obtener cursos del docente desde horarios dinámicos (con grado y sección específicos)
$sql = "SELECT DISTINCT 
            h.curso_grado_id,
            c.nombre as curso_nombre, 
            g.nombre as grado_nombre,
            s.nombre as seccion_nombre,
            CONCAT(c.nombre, ' - ', g.nombre, ' ', s.nombre) as curso_completo
        FROM horarios h
        JOIN cursosgrados cg ON h.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN secciones s ON h.seccion_id = s.seccion_id
        WHERE h.docente_id = ? AND h.estado = 1
        ORDER BY c.nombre, g.nombre, s.nombre";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$cursos_docente = $stmt->fetchAll();

// Si no hay horarios asignados, usar el sistema simplificado
if (empty($cursos_docente)) {
    $sql = "SELECT DISTINCT adc.curso_id, c.nombre as curso_nombre, adc.id as asignacion_id,
                   'Sin asignar' as grado_nombre, 'Sin asignar' as seccion_nombre,
                   CONCAT(c.nombre, ' (Pendiente de horario)') as curso_completo
            FROM asignacion_docente_curso adc
            JOIN cursos c ON adc.curso_id = c.curso_id
            WHERE adc.docente_id = ? AND adc.estado = 1
            ORDER BY c.nombre";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]);
    $cursos_docente = $stmt->fetchAll();
}

// Obtener materiales del docente sin duplicados
$sql = "SELECT DISTINCT m.material_id, m.titulo, m.descripcion, m.url_archivo, m.tipo_archivo, 
               m.tamano_archivo, m.fecha_subida, c.nombre as curso_nombre, g.nombre as grado_nombre
        FROM materiales m
        JOIN cursosgrados cg ON m.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        LEFT JOIN grados g ON cg.grado_id = g.grado_id
        WHERE m.subido_por = ? AND m.estado = 1
        ORDER BY m.fecha_subida DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$materiales = $stmt->fetchAll();

// Procesar subida de archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_material') {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $curso_grado_id = $_POST['curso_grado_id'];
    
    if (empty($titulo) || empty($curso_grado_id)) {
        $error = "El título y el curso son obligatorios.";
    } else {
        // VALIDAR QUE EL DOCENTE TENGA ACCESO A ESTE CURSO_GRADO_ID
        $sql_validation = "SELECT COUNT(*) as count FROM horarios 
                          WHERE docente_id = ? AND curso_grado_id = ? AND estado = 1";
        $stmt_validation = $pdo->prepare($sql_validation);
        $stmt_validation->execute([$_SESSION['user_id'], $curso_grado_id]);
        $is_assigned = $stmt_validation->fetch();
        
        if ($is_assigned['count'] == 0) {
            $error = "No tienes permiso para subir materiales a esta sección. Solo puedes subir materiales a las secciones que tienes asignadas.";
        }
        
        if (!isset($error)) {
            // Crear directorio si no existe
            $upload_dir = '../../uploads/materiales/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $archivo_subido = '';
            $url_externa = '';
            
            if (!empty($_FILES['archivo']['name'])) {
            // Subir archivo
            $extension = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'mp4', 'mp3'];
            
            if (in_array($extension, $allowed_extensions)) {
                $nombre_archivo = uniqid() . '.' . $extension;
                $ruta_archivo = $upload_dir . $nombre_archivo;
                
                if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_archivo)) {
                    $archivo_subido = 'uploads/materiales/' . $nombre_archivo;
                    $tipo_archivo = $extension;
                    $tamano_archivo = $_FILES['archivo']['size'];
                } else {
                    $error = "Error al subir el archivo.";
                }
            } else {
                $error = "Tipo de archivo no permitido.";
            }
        } else {
            $error = "Debe seleccionar un archivo para subir.";
        }
        
        if (!isset($error)) {
            // Insertar material directamente usando el curso_grado_id del horario
            $sql = "INSERT INTO materiales (curso_grado_id, titulo, descripcion, url_archivo, tipo_archivo, tamano_archivo, subido_por) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$curso_grado_id, $titulo, $descripcion, $archivo_subido, $tipo_archivo, $tamano_archivo, $_SESSION['user_id']]);
            
            $success = "Material subido exitosamente.";
            header("Location: materials.php?success=1");
            exit;
            }
        }
    }
}

// Eliminar material
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_material') {
    $material_id = $_POST['material_id'];
    
    // Obtener información del archivo para eliminarlo
    $sql = "SELECT url_archivo FROM materiales WHERE material_id = ? AND 
            curso_grado_id IN (SELECT curso_grado_id FROM asignaciondocente WHERE docente_id = ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$material_id, $_SESSION['user_id']]);
    $material = $stmt->fetch();
    
    if ($material) {
        // Eliminar archivo físico si existe
        if (!empty($material['url_archivo']) && file_exists('../../' . $material['url_archivo'])) {
            unlink('../../' . $material['url_archivo']);
        }
        
        // Eliminar de base de datos
        $sql = "UPDATE materiales SET estado = 0 WHERE material_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$material_id]);
        
        $success = "Material eliminado exitosamente.";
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
                        <i class="fas fa-folder me-2"></i>
                        Materiales del Curso
                    </h2>
                    <div>
                        <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#uploadModal">
                            <i class="fas fa-plus me-2"></i>Subir Material
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                        </a>
                    </div>
                </div>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Lista de Materiales -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-list me-2"></i>Mis Materiales Subidos</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($materiales)): ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-folder-open fa-3x mb-3"></i>
                                <p>No has subido materiales aún.</p>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                                    <i class="fas fa-plus me-2"></i>Subir tu primer material
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Título</th>
                                            <th>Curso</th>
                                            <th>Tipo</th>
                                            <th>Fecha</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($materiales as $material): ?>
                                            <tr>
                                                <td>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($material['titulo']); ?></strong>
                                                        <?php if (!empty($material['descripcion'])): ?>
                                                            <br><small class="text-muted"><?php echo htmlspecialchars($material['descripcion']); ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        <?php echo htmlspecialchars($material['curso_nombre']); ?>
                                                    </span>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($material['grado_nombre']); ?></small>
                                                </td>
                                                <td>
                                                    <?php
                                                    $badge_class = '';
                                                    $tipo = $material['tipo_archivo'] ?? 'unknown';
                                                    switch(strtolower($tipo)) {
                                                        case 'pdf': $badge_class = 'bg-danger'; break;
                                                        case 'doc': 
                                                        case 'docx': $badge_class = 'bg-info'; break;
                                                        case 'ppt':
                                                        case 'pptx': $badge_class = 'bg-warning'; break;
                                                        case 'mp4': $badge_class = 'bg-success'; break;
                                                        case 'mp3': $badge_class = 'bg-primary'; break;
                                                        default: $badge_class = 'bg-dark';
                                                    }
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>">
                                                        <?php echo strtoupper($tipo); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo date('d/m/Y H:i', strtotime($material['fecha_subida'])); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <?php if (!empty($material['url_archivo'])): ?>
                                                            <a href="../../<?php echo $material['url_archivo']; ?>" target="_blank" class="btn btn-outline-primary">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <button class="btn btn-outline-danger" onclick="deleteMaterial(<?php echo $material['material_id']; ?>)">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para subir material -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-upload me-2"></i>Subir Material de Apoyo
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="upload_material">
                    
                    <div class="mb-3">
                        <label class="form-label">Título del Material *</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Curso *</label>
                        <select name="curso_grado_id" class="form-control" required>
                            <option value="">Seleccionar curso...</option>
                            <?php foreach ($cursos_docente as $curso): ?>
                                <option value="<?php echo $curso['curso_grado_id']; ?>">
                                    <?php echo htmlspecialchars($curso['curso_completo']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tipo de Material</label>
                        <select name="tipo_material" class="form-control">
                            <option value="DOCUMENTO">Documento</option>
                            <option value="PRESENTACION">Presentación</option>
                            <option value="VIDEO">Video</option>
                            <option value="AUDIO">Audio</option>
                            <option value="ENLACE">Enlace Web</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Subir Archivo</label>
                        <input type="file" name="archivo" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png,.mp4,.mp3">
                        <small class="text-muted">Formatos permitidos: PDF, DOC, DOCX, PPT, PPTX, JPG, PNG, MP4, MP3</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">O URL Externa</label>
                        <input type="url" name="url_externa" class="form-control" placeholder="https://...">
                        <small class="text-muted">Para enlaces de YouTube, Google Drive, etc.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload me-2"></i>Subir Material
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form para eliminar material -->
<form id="deleteForm" method="POST" style="display: none;">
    <input type="hidden" name="action" value="delete_material">
    <input type="hidden" name="material_id" id="deleteMaterialId">
</form>

<script>
function deleteMaterial(materialId) {
    if (confirm('¿Estás seguro de que quieres eliminar este material?')) {
        document.getElementById('deleteMaterialId').value = materialId;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php include '../../includes/footer.php'; ?>