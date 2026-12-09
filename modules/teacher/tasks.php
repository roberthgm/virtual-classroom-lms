<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');

$pageTitle = 'Gestión de Tareas - Docente';
$db = DatabaseConnection::getInstance();

$success = '';
$error = '';

// Procesar formularios
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_task':
                $titulo = trim($_POST['titulo']);
                $descripcion = trim($_POST['descripcion']);
                $curso_grado_id = $_POST['curso_grado_id'];
                $fecha_entrega = $_POST['fecha_entrega'];
                $tipo_evaluacion = $_POST['tipo_evaluacion'];
                
                try {
                    $sql = "INSERT INTO tareas (curso_grado_id, titulo, descripcion, fecha_entrega, tipo_evaluacion, estado) 
                            VALUES (?, ?, ?, ?, ?, 1)";
                    $db->query($sql, [$curso_grado_id, $titulo, $descripcion, $fecha_entrega, $tipo_evaluacion]);
                    $success = "Tarea creada exitosamente";
                } catch (Exception $e) {
                    $error = "Error al crear tarea: " . $e->getMessage();
                }
                break;
                
            case 'grade_task':
                $entrega_id = $_POST['entrega_id'];
                $calificacion = $_POST['calificacion'];
                $observaciones = trim($_POST['observaciones']);
                
                try {
                    $sql = "UPDATE entregastareas SET calificacion = ?, observaciones = ? WHERE entrega_id = ?";
                    $db->query($sql, [$calificacion, $observaciones, $entrega_id]);
                    $success = "Tarea calificada exitosamente";
                } catch (Exception $e) {
                    $error = "Error al calificar tarea: " . $e->getMessage();
                }
                break;
                
            case 'update_task':
                $tarea_id = $_POST['tarea_id'];
                $titulo = trim($_POST['titulo']);
                $descripcion = trim($_POST['descripcion']);
                $fecha_entrega = $_POST['fecha_entrega'];
                
                try {
                    $sql = "UPDATE tareas SET titulo = ?, descripcion = ?, fecha_entrega = ? WHERE tarea_id = ?";
                    $db->query($sql, [$titulo, $descripcion, $fecha_entrega, $tarea_id]);
                    $success = "Tarea actualizada exitosamente";
                } catch (Exception $e) {
                    $error = "Error al actualizar tarea: " . $e->getMessage();
                }
                break;
                
            case 'delete_task':
                $tarea_id = $_POST['tarea_id'];
                
                try {
                    $sql = "UPDATE tareas SET estado = 0 WHERE tarea_id = ?";
                    $db->query($sql, [$tarea_id]);
                    $success = "Tarea eliminada exitosamente";
                } catch (Exception $e) {
                    $error = "Error al eliminar tarea: " . $e->getMessage();
                }
                break;
        }
    }
}

// Obtener cursos asignados al docente
$sql = "SELECT DISTINCT cg.curso_grado_id, c.nombre as curso_nombre, g.nombre as grado_nombre, s.nombre as seccion_nombre
        FROM asignaciondocente ad
        JOIN cursosgrados cg ON ad.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN secciones s ON ad.seccion_id = s.seccion_id
        WHERE ad.docente_id = ? AND ad.estado = 1 AND ad.anio_escolar = ?
        ORDER BY g.nombre, c.nombre, s.nombre";
$cursos_docente = $db->query($sql, [$_SESSION['user_id'], date('Y')])->fetchAll();

// Obtener tareas del docente
$sql = "SELECT t.*, c.nombre as curso_nombre, g.nombre as grado_nombre, s.nombre as seccion_nombre,
        COUNT(et.entrega_id) as total_entregas,
        COUNT(CASE WHEN et.calificacion IS NOT NULL THEN 1 END) as entregas_calificadas,
        COUNT(CASE WHEN et.calificacion IS NULL THEN 1 END) as entregas_pendientes
        FROM tareas t
        JOIN cursosgrados cg ON t.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
        JOIN secciones s ON ad.seccion_id = s.seccion_id
        LEFT JOIN entregastareas et ON t.tarea_id = et.tarea_id
        WHERE ad.docente_id = ? AND t.estado = 1
        GROUP BY t.tarea_id
        ORDER BY t.fecha_entrega DESC";
$tareas = $db->query($sql, [$_SESSION['user_id']])->fetchAll();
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
                        <i class="fas fa-tasks me-2"></i>
                        Gestión de Tareas
                    </h2>
                    <div class="btn-group">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                            <i class="fas fa-plus me-2"></i>Tarea Simple
                        </button>
                        <a href="create_advanced_task.php" class="btn btn-success">
                            <i class="fas fa-plus-circle me-2"></i>Tarea Avanzada
                        </a>
                    </div>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Lista de tareas -->
                <div class="row">
                    <?php if (empty($tareas)): ?>
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <h4>No hay tareas creadas</h4>
                                <p class="text-muted">Comienza creando tu primera tarea</p>
                                <div class="btn-group">
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                                        <i class="fas fa-plus me-2"></i>Tarea Simple
                                    </button>
                                    <a href="create_advanced_task.php" class="btn btn-success">
                                        <i class="fas fa-plus-circle me-2"></i>Tarea Avanzada
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($tareas as $tarea): ?>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0"><?php echo htmlspecialchars($tarea['titulo']); ?></h5>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="view_task.php?tarea_id=<?php echo $tarea['tarea_id']; ?>">
                                                    <i class="fas fa-info-circle me-2"></i>Ver Detalles
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="viewSubmissions(<?php echo $tarea['tarea_id']; ?>)">
                                                    <i class="fas fa-eye me-2"></i>Ver Entregas
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="editTask(<?php echo htmlspecialchars(json_encode($tarea)); ?>)">
                                                    <i class="fas fa-edit me-2"></i>Editar
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="delete_task">
                                                        <input type="hidden" name="tarea_id" value="<?php echo $tarea['tarea_id']; ?>">
                                                        <button type="submit" class="dropdown-item text-danger" 
                                                                onclick="return confirm('¿Está seguro de eliminar esta tarea?')">
                                                            <i class="fas fa-trash me-2"></i>Eliminar
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text"><?php echo htmlspecialchars($tarea['descripcion']); ?></p>
                                        
                                        <div class="mb-3">
                                            <span class="badge bg-primary me-2"><?php echo $tarea['curso_nombre']; ?></span>
                                            <span class="badge bg-secondary me-2"><?php echo $tarea['grado_nombre']; ?></span>
                                            <span class="badge bg-info"><?php echo $tarea['seccion_nombre']; ?></span>
                                        </div>
                                        
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <div class="fw-bold text-primary"><?php echo $tarea['total_entregas']; ?></div>
                                                <small class="text-muted">Entregas</small>
                                            </div>
                                            <div class="col-4">
                                                <div class="fw-bold text-success"><?php echo $tarea['entregas_calificadas']; ?></div>
                                                <small class="text-muted">Calificadas</small>
                                            </div>
                                            <div class="col-4">
                                                <div class="fw-bold text-warning"><?php echo $tarea['entregas_pendientes']; ?></div>
                                                <small class="text-muted">Pendientes</small>
                                            </div>
                                        </div>
                                        
                                        <hr>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                Entrega: <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_entrega'])); ?>
                                            </small>
                                            <?php if ($tarea['fecha_entrega'] < date('Y-m-d H:i:s')): ?>
                                                <span class="badge bg-danger">Vencida</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Activa</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Tarea -->
<div class="modal fade" id="createTaskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nueva Tarea</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create_task">
                    
                    <div class="mb-3">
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
                    
                    <div class="mb-3">
                        <label class="form-label">Título *</label>
                        <input type="text" name="titulo" class="form-control" required maxlength="200"
                               placeholder="Ej: Ensayo sobre el Medio Ambiente">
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
                            <label class="form-label">Tipo de Evaluación</label>
                            <select name="tipo_evaluacion" class="form-select">
                                <option value="TAREA">Tarea Práctica</option>
                                <option value="EXAMEN">Examen</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear Tarea</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Tarea -->
<div class="modal fade" id="editTaskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Tarea</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editTaskForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_task">
                    <input type="hidden" name="tarea_id" id="edit_tarea_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Título *</label>
                        <input type="text" name="titulo" id="edit_titulo" class="form-control" required maxlength="200">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción *</label>
                        <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Fecha y Hora de Entrega *</label>
                        <input type="datetime-local" name="fecha_entrega" id="edit_fecha_entrega" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Tarea</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editTask(tarea) {
    document.getElementById('edit_tarea_id').value = tarea.tarea_id;
    document.getElementById('edit_titulo').value = tarea.titulo;
    document.getElementById('edit_descripcion').value = tarea.descripcion;
    
    // Convertir fecha para input datetime-local
    const fecha = new Date(tarea.fecha_entrega);
    const fechaLocal = new Date(fecha.getTime() - fecha.getTimezoneOffset() * 60000);
    document.getElementById('edit_fecha_entrega').value = fechaLocal.toISOString().slice(0, 16);
    
    const modal = new bootstrap.Modal(document.getElementById('editTaskModal'));
    modal.show();
}

function viewSubmissions(tareaId) {
    window.location.href = `task_submissions.php?tarea_id=${tareaId}`;
}
</script>

<?php include '../../includes/footer.php'; ?>