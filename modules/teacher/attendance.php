<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');
$pageTitle = 'Control de Asistencia - Docente';

$db = new Database();
$pdo = $db->connect();

$fecha_actual = date('Y-m-d');
$dia_semana = strtoupper(date('l')); // MONDAY, TUESDAY, etc.

// Convertir días al español
$dias_es = [
    'MONDAY' => 'LUNES',
    'TUESDAY' => 'MARTES', 
    'WEDNESDAY' => 'MIERCOLES',
    'THURSDAY' => 'JUEVES',
    'FRIDAY' => 'VIERNES',
    'SATURDAY' => 'SABADO',
    'SUNDAY' => 'DOMINGO'
];
$dia_hoy = $dias_es[$dia_semana];

// Obtener horarios del docente para hoy
$sql = "SELECT DISTINCT h.*, c.nombre as curso_nombre, s.nombre as seccion_nombre, 
        g.nombre as grado_nombre, cg.curso_grado_id
        FROM horarios h
        JOIN cursosgrados cg ON h.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN secciones s ON h.seccion_id = s.seccion_id
        JOIN grados g ON s.grado_id = g.grado_id
        WHERE h.docente_id = ? AND h.dia_semana = ? AND h.estado = 1
        ORDER BY h.hora_inicio";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id'], $dia_hoy]);
$horarios_hoy = $stmt->fetchAll();

// Obtener estudiantes por sección para los cursos de hoy
$estudiantes_por_seccion = [];
foreach ($horarios_hoy as $horario) {
    if (!isset($estudiantes_por_seccion[$horario['seccion_id']])) {
        $sql = "SELECT e.estudiante_id, u.nombres, u.apellidos, u.dni
                FROM estudiantes e
                JOIN usuarios u ON e.estudiante_id = u.usuario_id
                WHERE e.seccion_id = ? AND e.estado = 1
                ORDER BY u.apellidos, u.nombres";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$horario['seccion_id']]);
        $estudiantes_por_seccion[$horario['seccion_id']] = $stmt->fetchAll();
    }
}

// Procesar registro de asistencia
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'guardar_asistencia') {
    $curso_grado_id = $_POST['curso_grado_id'];
    $seccion_id = $_POST['seccion_id'];
    $fecha = $_POST['fecha'];
    $asistencias = $_POST['asistencias'] ?? [];
    
    // Verificar que el docente tiene horario para este curso/sección en esta fecha
    $dia_registro = strtoupper(date('l', strtotime($fecha)));
    $dia_registro_es = $dias_es[$dia_registro];
    
    $sql = "SELECT COUNT(*) FROM horarios 
            WHERE docente_id = ? AND curso_grado_id = ? AND seccion_id = ? 
            AND dia_semana = ? AND estado = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user_id'], $curso_grado_id, $seccion_id, $dia_registro_es]);
    
    if ($stmt->fetchColumn() == 0) {
        $error = "No tienes horario asignado para este curso/sección en el día seleccionado.";
    } else {
        // Eliminar registros existentes para esta fecha/curso/sección
        $sql = "DELETE FROM asistencia 
                WHERE curso_grado_id = ? AND fecha = ? AND estudiante_id IN (
                    SELECT estudiante_id FROM estudiantes WHERE seccion_id = ?
                )";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$curso_grado_id, $fecha, $seccion_id]);
        
        // Insertar nuevos registros
        $sql = "INSERT INTO asistencia (estudiante_id, curso_grado_id, fecha, estado, observaciones, registrado_por, fecha_registro) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        
        $registros_guardados = 0;
        foreach ($asistencias as $estudiante_id => $data) {
            $estado = $data['estado'] ?? 'PRESENTE';
            $observaciones = trim($data['observaciones'] ?? '');
            
            $stmt->execute([$estudiante_id, $curso_grado_id, $fecha, $estado, $observaciones, $_SESSION['user_id']]);
            $registros_guardados++;
        }
        
        $success = "Asistencia guardada exitosamente. $registros_guardados registros procesados.";
    }
}

// Obtener historial de asistencias del docente (solo sus cursos/secciones asignadas)
$sql = "SELECT a.*, c.nombre as curso_nombre, s.nombre as seccion_nombre,
        u.nombres, u.apellidos, u.dni, g.nombre as grado_nombre
        FROM asistencia a
        JOIN cursosgrados cg ON a.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN estudiantes e ON a.estudiante_id = e.estudiante_id
        JOIN secciones s ON e.seccion_id = s.seccion_id
        JOIN grados g ON s.grado_id = g.grado_id
        JOIN usuarios u ON e.estudiante_id = u.usuario_id
        JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
        WHERE ad.docente_id = ? AND a.registrado_por = ? 
        AND a.fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        AND ad.estado = 1
        ORDER BY a.fecha DESC, c.nombre, s.nombre, u.apellidos";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$historial_asistencias = $stmt->fetchAll();

// Agrupar historial por fecha, curso y sección
$historial_agrupado = [];
foreach ($historial_asistencias as $asistencia) {
    $key = $asistencia['fecha'] . '_' . $asistencia['curso_nombre'] . '_' . $asistencia['seccion_nombre'];
    if (!isset($historial_agrupado[$key])) {
        $historial_agrupado[$key] = [
            'fecha' => $asistencia['fecha'],
            'curso' => $asistencia['curso_nombre'],
            'seccion' => $asistencia['grado_nombre'] . ' - ' . $asistencia['seccion_nombre'],
            'registros' => []
        ];
    }
    $historial_agrupado[$key]['registros'][] = $asistencia;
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
                        <i class="fas fa-calendar-check me-2"></i>
                        Control de Asistencia
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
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

                <!-- Horarios de Hoy -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-calendar-day me-2"></i>Mis Clases de Hoy - <?php echo date('d/m/Y'); ?> (<?php echo ucfirst(strtolower($dia_hoy)); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($horarios_hoy)): ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                <p>No tienes clases programadas para hoy.</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($horarios_hoy as $horario): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-primary">
                                            <div class="card-body">
                                                <h6 class="card-title text-primary">
                                                    <?php echo htmlspecialchars($horario['curso_nombre']); ?>
                                                </h6>
                                                <p class="card-text">
                                                    <strong>Sección:</strong> <?php echo htmlspecialchars($horario['grado_nombre'] . ' - ' . $horario['seccion_nombre']); ?><br>
                                                    <strong>Horario:</strong> <?php echo date('H:i', strtotime($horario['hora_inicio'])); ?> - <?php echo date('H:i', strtotime($horario['hora_fin'])); ?>
                                                </p>
                                                <button class="btn btn-success btn-sm" onclick="marcarAsistencia(<?php echo $horario['curso_grado_id']; ?>, <?php echo $horario['seccion_id']; ?>, '<?php echo $horario['curso_nombre']; ?>', '<?php echo $horario['seccion_nombre']; ?>')">
                                                    <i class="fas fa-check me-1"></i>Marcar Asistencia
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Historial de Asistencias -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-history me-2"></i>Historial de Asistencias (Últimos 30 días)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($historial_agrupado)): ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                                <p>No has registrado asistencias en los últimos 30 días.</p>
                            </div>
                        <?php else: ?>
                            <div class="accordion" id="historialAccordion">
                                <?php foreach ($historial_agrupado as $key => $grupo): ?>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading<?php echo md5($key); ?>">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo md5($key); ?>">
                                                <div class="d-flex justify-content-between align-items-center w-100">
                                                    <div>
                                                        <strong><?php echo date('d/m/Y', strtotime($grupo['fecha'])); ?></strong> - 
                                                        <span class="badge bg-primary me-2"><?php echo htmlspecialchars($grupo['curso']); ?></span>
                                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($grupo['seccion']); ?></span>
                                                    </div>
                                                    <small class="text-muted"><?php echo count($grupo['registros']); ?> estudiantes</small>
                                                </div>
                                            </button>
                                        </h2>
                                        <div id="collapse<?php echo md5($key); ?>" class="accordion-collapse collapse" data-bs-parent="#historialAccordion">
                                            <div class="accordion-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Estudiante</th>
                                                                <th>DNI</th>
                                                                <th>Estado</th>
                                                                <th>Observaciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($grupo['registros'] as $registro): ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($registro['apellidos'] . ', ' . $registro['nombres']); ?></td>
                                                                    <td><?php echo htmlspecialchars($registro['dni']); ?></td>
                                                                    <td>
                                                                        <?php
                                                                        $badge_class = '';
                                                                        switch($registro['estado']) {
                                                                            case 'PRESENTE': $badge_class = 'bg-success'; break;
                                                                            case 'TARDANZA': $badge_class = 'bg-warning'; break;
                                                                            case 'FALTA': $badge_class = 'bg-danger'; break;
                                                                        }
                                                                        ?>
                                                                        <span class="badge <?php echo $badge_class; ?>">
                                                                            <?php echo ucfirst(strtolower($registro['estado'])); ?>
                                                                        </span>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($registro['observaciones'] ?: '-'); ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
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

<!-- Modal para marcar asistencia -->
<div class="modal fade" id="asistenciaModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-check me-2"></i>Marcar Asistencia
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="asistenciaForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="guardar_asistencia">
                    <input type="hidden" name="curso_grado_id" id="cursoGradoId">
                    <input type="hidden" name="seccion_id" id="seccionId">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Curso</label>
                            <input type="text" class="form-control" id="cursoNombre" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha</label>
                            <input type="date" name="fecha" class="form-control" value="<?php echo $fecha_actual; ?>" max="<?php echo $fecha_actual; ?>">
                        </div>
                    </div>
                    
                    <div id="estudiantesContainer">
                        <!-- Se llenará dinámicamente -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Guardar Asistencia
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const estudiantesPorSeccion = <?php echo json_encode($estudiantes_por_seccion); ?>;

function marcarAsistencia(cursoGradoId, seccionId, cursoNombre, seccionNombre) {
    document.getElementById('cursoGradoId').value = cursoGradoId;
    document.getElementById('seccionId').value = seccionId;
    document.getElementById('cursoNombre').value = cursoNombre + ' - ' + seccionNombre;
    
    const estudiantes = estudiantesPorSeccion[seccionId] || [];
    const container = document.getElementById('estudiantesContainer');
    
    let html = '<div class="table-responsive"><table class="table table-hover">';
    html += '<thead><tr><th>Estudiante</th><th>DNI</th><th>Estado</th><th>Observaciones</th></tr></thead><tbody>';
    
    estudiantes.forEach(estudiante => {
        html += `
            <tr>
                <td>${estudiante.apellidos}, ${estudiante.nombres}</td>
                <td>${estudiante.dni}</td>
                <td>
                    <select name="asistencias[${estudiante.estudiante_id}][estado]" class="form-select form-select-sm">
                        <option value="PRESENTE">Presente</option>
                        <option value="TARDANZA">Tardanza</option>
                        <option value="FALTA">Falta</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="asistencias[${estudiante.estudiante_id}][observaciones]" 
                           class="form-control form-control-sm" placeholder="Observaciones...">
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table></div>';
    container.innerHTML = html;
    
    new bootstrap.Modal(document.getElementById('asistenciaModal')).show();
}
</script>

<?php include '../../includes/footer.php'; ?>