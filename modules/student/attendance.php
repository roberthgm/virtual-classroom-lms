<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');

$pageTitle = 'Mi Asistencia - Estudiante';
$db = new Database();
$pdo = $db->connect();

// Obtener información del estudiante
$sql = "SELECT e.*, s.nombre as seccion_nombre, g.nombre as grado_nombre
        FROM estudiantes e
        JOIN secciones s ON e.seccion_id = s.seccion_id
        JOIN grados g ON s.grado_id = g.grado_id
        WHERE e.estudiante_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$estudiante_info = $stmt->fetch();

if (!$estudiante_info) {
    die("Error: No se pudo obtener información del estudiante");
}

// Obtener asistencias por curso
$anio_actual = date('Y');
$sql = "SELECT a.*, c.nombre as curso_nombre, 
        CONCAT(u.nombres, ' ', u.apellidos) as docente_nombre
        FROM asistencia a
        JOIN cursosgrados cg ON a.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
        JOIN usuarios u ON ad.docente_id = u.usuario_id
        WHERE a.estudiante_id = ? AND YEAR(a.fecha) = ?
        ORDER BY a.fecha DESC, c.nombre";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id'], $anio_actual]);
$asistencias = $stmt->fetchAll();

// Calcular estadísticas por curso
$sql = "SELECT c.nombre as curso_nombre,
        COUNT(*) as total_clases,
        SUM(CASE WHEN a.estado = 'PRESENTE' THEN 1 ELSE 0 END) as presentes,
        SUM(CASE WHEN a.estado = 'TARDANZA' THEN 1 ELSE 0 END) as tardanzas,
        SUM(CASE WHEN a.estado = 'FALTA' THEN 1 ELSE 0 END) as faltas,
        ROUND((SUM(CASE WHEN a.estado = 'PRESENTE' THEN 1 ELSE 0 END) * 100.0 / COUNT(*)), 1) as porcentaje_asistencia
        FROM asistencia a
        JOIN cursosgrados cg ON a.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        WHERE a.estudiante_id = ? AND YEAR(a.fecha) = ?
        GROUP BY c.curso_id, c.nombre
        ORDER BY c.nombre";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id'], $anio_actual]);
$estadisticas_cursos = $stmt->fetchAll();

// Obtener estadísticas generales
$sql = "SELECT 
        COUNT(*) as total_registros,
        SUM(CASE WHEN estado = 'PRESENTE' THEN 1 ELSE 0 END) as total_presentes,
        SUM(CASE WHEN estado = 'TARDANZA' THEN 1 ELSE 0 END) as total_tardanzas,
        SUM(CASE WHEN estado = 'FALTA' THEN 1 ELSE 0 END) as total_faltas
        FROM asistencia 
        WHERE estudiante_id = ? AND YEAR(fecha) = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id'], $anio_actual]);
$estadisticas_generales = $stmt->fetch();

$porcentaje_general = $estadisticas_generales['total_registros'] > 0 
    ? round(($estadisticas_generales['total_presentes'] * 100) / $estadisticas_generales['total_registros'], 1) 
    : 0;

// Si no hay asistencias, generar datos de ejemplo
if (empty($asistencias)) {
    echo "<script>
    if(confirm('No hay registros de asistencia para este estudiante. ¿Quieres generar algunos datos de ejemplo?')) {
        window.location.href = '../../create_sample_attendance.php?student_id=" . $_SESSION['user_id'] . "';
    }
    </script>";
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
                        Mi Asistencia
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>

                <!-- Información del Estudiante -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-user me-2"></i>Información Personal</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Sección:</strong> <?php echo htmlspecialchars($estudiante_info['seccion_nombre']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Grado:</strong> <?php echo htmlspecialchars($estudiante_info['grado_nombre']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas Generales -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-pie me-2"></i>Resumen de Asistencia <?php echo $anio_actual; ?></h5>
                    </div>
                    <div class="card-body">
                        <?php if ($estadisticas_generales['total_registros'] > 0): ?>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card border-success">
                                        <div class="card-body text-center">
                                            <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                            <h4 class="text-success"><?php echo $estadisticas_generales['total_presentes']; ?></h4>
                                            <small>Presente</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-warning">
                                        <div class="card-body text-center">
                                            <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                                            <h4 class="text-warning"><?php echo $estadisticas_generales['total_tardanzas']; ?></h4>
                                            <small>Tardanzas</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-danger">
                                        <div class="card-body text-center">
                                            <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                                            <h4 class="text-danger"><?php echo $estadisticas_generales['total_faltas']; ?></h4>
                                            <small>Faltas</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-primary">
                                        <div class="card-body text-center">
                                            <i class="fas fa-percentage fa-2x text-primary mb-2"></i>
                                            <h4 class="text-primary"><?php echo $porcentaje_general; ?>%</h4>
                                            <small>Asistencia General</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-calendar-check fa-3x mb-3"></i>
                                <p>No hay registros de asistencia para este año escolar.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Estadísticas por Curso -->
                <?php if (!empty($estadisticas_cursos)): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar me-2"></i>Asistencia por Curso</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Curso</th>
                                        <th>Total Clases</th>
                                        <th>Presente</th>
                                        <th>Tardanzas</th>
                                        <th>Faltas</th>
                                        <th>% Asistencia</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($estadisticas_cursos as $stat): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?php echo htmlspecialchars($stat['curso_nombre']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $stat['total_clases']; ?></td>
                                            <td>
                                                <span class="text-success fw-bold">
                                                    <?php echo $stat['presentes']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-warning fw-bold">
                                                    <?php echo $stat['tardanzas']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-danger fw-bold">
                                                    <?php echo $stat['faltas']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $porcentaje = $stat['porcentaje_asistencia'];
                                                $color_class = $porcentaje >= 90 ? 'text-success' : ($porcentaje >= 80 ? 'text-warning' : 'text-danger');
                                                ?>
                                                <span class="fw-bold <?php echo $color_class; ?>">
                                                    <?php echo $porcentaje; ?>%
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Registro Detallado -->
                <?php if (!empty($asistencias)): ?>
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-list me-2"></i>Registro Detallado</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="attendanceTable">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Curso</th>
                                        <th>Estado</th>
                                        <th>Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($asistencias as $asistencia): ?>
                                        <tr>
                                            <td>
                                                <small class="text-muted">
                                                    <?php echo date('d/m/Y', strtotime($asistencia['fecha'])); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?php echo htmlspecialchars($asistencia['curso_nombre']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $estado = $asistencia['estado'];
                                                $badge_class = '';
                                                $icon = '';
                                                
                                                switch($estado) {
                                                    case 'PRESENTE':
                                                        $badge_class = 'bg-success';
                                                        $icon = 'fa-check-circle';
                                                        break;
                                                    case 'TARDANZA':
                                                        $badge_class = 'bg-warning';
                                                        $icon = 'fa-clock';
                                                        break;
                                                    case 'FALTA':
                                                        $badge_class = 'bg-danger';
                                                        $icon = 'fa-times-circle';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>">
                                                    <i class="fas <?php echo $icon; ?> me-1"></i>
                                                    <?php echo ucfirst(strtolower($estado)); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars($asistencia['observaciones'] ?? '-'); ?>
                                                </small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>