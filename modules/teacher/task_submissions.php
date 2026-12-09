<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');

$tarea_id = $_GET['tarea_id'] ?? 0;
if (!$tarea_id) {
    header('Location: tasks.php');
    exit;
}

$pageTitle = 'Entregas de Tarea - Docente';
$db = DatabaseConnection::getInstance();

$success = '';
$error = '';

// Procesar calificación
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'grade_submission') {
    $entrega_id = $_POST['entrega_id'];
    $calificacion = $_POST['calificacion'];
    $observaciones = trim($_POST['observaciones']);
    
    try {
        $sql = "UPDATE entregastareas SET calificacion = ?, observaciones = ? WHERE entrega_id = ?";
        $db->query($sql, [$calificacion, $observaciones, $entrega_id]);
        $success = "Entrega calificada exitosamente";
    } catch (Exception $e) {
        $error = "Error al calificar: " . $e->getMessage();
    }
}

// Verificar que la tarea pertenece al docente
$sql = "SELECT t.*, c.nombre as curso_nombre, g.nombre as grado_nombre, s.nombre as seccion_nombre
        FROM tareas t
        JOIN cursosgrados cg ON t.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
        JOIN secciones s ON ad.seccion_id = s.seccion_id
        WHERE t.tarea_id = ? AND ad.docente_id = ? AND t.estado = 1";
$stmt = $db->query($sql, [$tarea_id, $_SESSION['user_id']]);
$tarea = $stmt->fetch();

if (!$tarea) {
    die("Error: Tarea no encontrada o no tiene permisos para acceder");
}

// Obtener entregas
$sql = "SELECT et.*, u.nombres, u.apellidos, u.dni,
        CASE 
            WHEN et.calificacion IS NOT NULL THEN 'CALIFICADA'
            ELSE 'PENDIENTE'
        END as estado_calificacion
        FROM entregastareas et
        JOIN usuarios u ON et.estudiante_id = u.usuario_id
        WHERE et.tarea_id = ?
        ORDER BY et.fecha_entrega ASC";
$entregas = $db->query($sql, [$tarea_id])->fetchAll();

// Obtener lista de estudiantes que no entregaron
$sql = "SELECT u.usuario_id, u.nombres, u.apellidos, u.dni
        FROM usuarios u
        JOIN estudiantes e ON u.usuario_id = e.estudiante_id
        JOIN secciones s ON e.seccion_id = s.seccion_id
        JOIN asignaciondocente ad ON s.seccion_id = ad.seccion_id
        JOIN cursosgrados cg ON ad.curso_grado_id = cg.curso_grado_id
        WHERE cg.curso_grado_id = ? AND u.usuario_id NOT IN (
            SELECT estudiante_id FROM entregastareas WHERE tarea_id = ?
        )
        ORDER BY u.apellidos, u.nombres";
$no_entregaron = $db->query($sql, [$tarea['curso_grado_id'], $tarea_id])->fetchAll();

$entregas_pendientes = array_filter($entregas, function($e) { return $e['estado_calificacion'] == 'PENDIENTE'; });
$entregas_calificadas = array_filter($entregas, function($e) { return $e['estado_calificacion'] == 'CALIFICADA'; });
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
                    <div>
                        <h2 class="text-primary">
                            <i class="fas fa-clipboard-check me-2"></i>
                            Entregas: <?php echo htmlspecialchars($tarea['titulo']); ?>
                        </h2>
                        <p class="text-muted mb-0">
                            <?php echo $tarea['curso_nombre'] . ' - ' . $tarea['grado_nombre'] . ' - ' . $tarea['seccion_nombre']; ?>
                        </p>
                    </div>
                    <a href="tasks.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Tareas
                    </a>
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

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card bg-primary text-white">
                            <div class="stats-number"><?php echo count($entregas); ?></div>
                            <div class="stats-label">Total Entregas</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card bg-warning text-white">
                            <div class="stats-number"><?php echo count($entregas_pendientes); ?></div>
                            <div class="stats-label">Pendientes</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card bg-success text-white">
                            <div class="stats-number"><?php echo count($entregas_calificadas); ?></div>
                            <div class="stats-label">Calificadas</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card bg-danger text-white">
                            <div class="stats-number"><?php echo count($no_entregaron); ?></div>
                            <div class="stats-label">No Entregaron</div>
                        </div>
                    </div>
                </div>

                <!-- Pestañas -->
                <ul class="nav nav-tabs mb-4" id="submissionTabs">
                    <li class="nav-item">
                        <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending">
                            Pendientes (<?php echo count($entregas_pendientes); ?>)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="graded-tab" data-bs-toggle="tab" data-bs-target="#graded">
                            Calificadas (<?php echo count($entregas_calificadas); ?>)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="missing-tab" data-bs-toggle="tab" data-bs-target="#missing">
                            No Entregaron (<?php echo count($no_entregaron); ?>)
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Entregas Pendientes -->
                    <div class="tab-pane fade show active" id="pending">
                        <?php if (empty($entregas_pendientes)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h4>¡Excelente!</h4>
                                <p class="text-muted">Todas las entregas han sido calificadas</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($entregas_pendientes as $entrega): ?>
                                    <div class="col-md-6 mb-4">
                                        <div class="card border-warning">
                                            <div class="card-header bg-warning text-dark">
                                                <h5 class="mb-0">
                                                    <?php echo $entrega['nombres'] . ' ' . $entrega['apellidos']; ?>
                                                    <small class="ms-2 text-muted">(<?php echo $entrega['dni']; ?>)</small>
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i>
                                                        Entregado: <?php echo date('d/m/Y H:i', strtotime($entrega['fecha_entrega'])); ?>
                                                    </small>
                                                </div>
                                                
                                                <?php if ($entrega['url_archivo']): ?>
                                                    <div class="mb-3">
                                                        <a href="../../<?php echo $entrega['url_archivo']; ?>" 
                                                           class="btn btn-sm btn-outline-primary" target="_blank">
                                                            <i class="fas fa-download me-1"></i>Descargar Archivo
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if ($entrega['comentario']): ?>
                                                    <div class="mb-3">
                                                        <strong>Comentario del estudiante:</strong>
                                                        <p class="text-muted"><?php echo htmlspecialchars($entrega['comentario']); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <button class="btn btn-primary" 
                                                        onclick="gradeSubmission(<?php echo $entrega['entrega_id']; ?>, '<?php echo $entrega['nombres'] . ' ' . $entrega['apellidos']; ?>')">
                                                    <i class="fas fa-star me-2"></i>Calificar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Entregas Calificadas -->
                    <div class="tab-pane fade" id="graded">
                        <?php if (empty($entregas_calificadas)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <h4>No hay entregas calificadas</h4>
                                <p class="text-muted">Las entregas calificadas aparecerán aquí</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($entregas_calificadas as $entrega): ?>
                                    <div class="col-md-6 mb-4">
                                        <div class="card border-success">
                                            <div class="card-header bg-success text-white">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h5 class="mb-0">
                                                        <?php echo $entrega['nombres'] . ' ' . $entrega['apellidos']; ?>
                                                    </h5>
                                                    <div class="fs-4 fw-bold"><?php echo $entrega['calificacion']; ?></div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i>
                                                        Entregado: <?php echo date('d/m/Y H:i', strtotime($entrega['fecha_entrega'])); ?>
                                                    </small>
                                                </div>
                                                
                                                <?php if ($entrega['url_archivo']): ?>
                                                    <div class="mb-3">
                                                        <a href="../../<?php echo $entrega['url_archivo']; ?>" 
                                                           class="btn btn-sm btn-outline-primary" target="_blank">
                                                            <i class="fas fa-download me-1"></i>Descargar Archivo
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if ($entrega['observaciones']): ?>
                                                    <div class="mb-3">
                                                        <strong>Observaciones:</strong>
                                                        <p class="text-muted"><?php echo htmlspecialchars($entrega['observaciones']); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <button class="btn btn-outline-primary btn-sm" 
                                                        onclick="editGrade(<?php echo $entrega['entrega_id']; ?>, <?php echo $entrega['calificacion']; ?>, '<?php echo htmlspecialchars($entrega['observaciones']); ?>', '<?php echo $entrega['nombres'] . ' ' . $entrega['apellidos']; ?>')">
                                                    <i class="fas fa-edit me-1"></i>Editar Calificación
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- No Entregaron -->
                    <div class="tab-pane fade" id="missing">
                        <?php if (empty($no_entregaron)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h4>¡Excelente!</h4>
                                <p class="text-muted">Todos los estudiantes entregaron la tarea</p>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Los siguientes estudiantes no han entregado la tarea:
                            </div>
                            <div class="row">
                                <?php foreach ($no_entregaron as $estudiante): ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-danger">
                                            <div class="card-body text-center">
                                                <h6 class="card-title"><?php echo $estudiante['nombres'] . ' ' . $estudiante['apellidos']; ?></h6>
                                                <p class="card-text text-muted"><?php echo $estudiante['dni']; ?></p>
                                                <span class="badge bg-danger">No entregó</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Calificar -->
<div class="modal fade" id="gradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Calificar Entrega</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="grade_submission">
                    <input type="hidden" name="entrega_id" id="grade_entrega_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold" id="student_name"></label>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Calificación (0-20) *</label>
                        <input type="number" name="calificacion" id="grade_calificacion" 
                               class="form-control" min="0" max="20" step="0.1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" id="grade_observaciones" 
                                  class="form-control" rows="4" 
                                  placeholder="Comentarios sobre la evaluación..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Calificar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function gradeSubmission(entregaId, studentName) {
    document.getElementById('grade_entrega_id').value = entregaId;
    document.getElementById('student_name').textContent = `Estudiante: ${studentName}`;
    document.getElementById('grade_calificacion').value = '';
    document.getElementById('grade_observaciones').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('gradeModal'));
    modal.show();
}

function editGrade(entregaId, calificacion, observaciones, studentName) {
    document.getElementById('grade_entrega_id').value = entregaId;
    document.getElementById('student_name').textContent = `Estudiante: ${studentName}`;
    document.getElementById('grade_calificacion').value = calificacion;
    document.getElementById('grade_observaciones').value = observaciones;
    
    const modal = new bootstrap.Modal(document.getElementById('gradeModal'));
    modal.show();
}
</script>

<?php include '../../includes/footer.php'; ?>