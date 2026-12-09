<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');

$pageTitle = 'Mi Asistencia - Estudiante';
$db = DatabaseConnection::getInstance();

// Obtener información del estudiante
$sql = "SELECT e.*, s.nombre as seccion_nombre, g.nombre as grado_nombre
        FROM estudiantes e
        JOIN secciones s ON e.seccion_id = s.seccion_id
        JOIN grados g ON s.grado_id = g.grado_id
        WHERE e.estudiante_id = ?";
$stmt = $db->query($sql, [$_SESSION['user_id']]);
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
$asistencias = $db->query($sql, [$_SESSION['user_id'], $anio_actual])->fetchAll();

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
$estadisticas_cursos = $db->query($sql, [$_SESSION['user_id'], $anio_actual])->fetchAll();

// Obtener estadísticas generales
$sql = "SELECT 
        COUNT(*) as total_registros,
        SUM(CASE WHEN estado = 'PRESENTE' THEN 1 ELSE 0 END) as total_presentes,
        SUM(CASE WHEN estado = 'TARDANZA' THEN 1 ELSE 0 END) as total_tardanzas,
        SUM(CASE WHEN estado = 'FALTA' THEN 1 ELSE 0 END) as total_faltas
        FROM asistencia 
        WHERE estudiante_id = ? AND YEAR(fecha) = ?";
$stmt = $db->query($sql, [$_SESSION['user_id'], $anio_actual]);
$estadisticas_generales = $stmt->fetch();

$porcentaje_general = $estadisticas_generales['total_registros'] > 0 
    ? round(($estadisticas_generales['total_presentes'] * 100) / $estadisticas_generales['total_registros'], 1) 
    : 0;

// Filtros
$curso_filtro = $_GET['curso'] ?? '';
$mes_filtro = $_GET['mes'] ?? '';

$where_conditions = [];
$params = [$_SESSION['user_id'], $anio_actual];

if ($curso_filtro) {
    $where_conditions[] = "c.curso_id = ?";
    $params[] = $curso_filtro;
}

if ($mes_filtro) {
    $where_conditions[] = "MONTH(a.fecha) = ?";
    $params[] = $mes_filtro;
}

$where_clause = !empty($where_conditions) ? " AND " . implode(" AND ", $where_conditions) : "";

// Obtener asistencias filtradas
$sql = "SELECT a.*, c.nombre as curso_nombre, 
        CONCAT(u.nombres, ' ', u.apellidos) as docente_nombre
        FROM asistencias a
        JOIN cursosgrados cg ON a.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
        JOIN usuarios u ON ad.docente_id = u.usuario_id
        WHERE a.estudiante_id = ? AND YEAR(a.fecha) = ? $where_clause
        ORDER BY a.fecha DESC, c.nombre";
$asistencias_filtradas = $db->query($sql, $params)->fetchAll();

// Obtener lista de cursos para filtro
$sql = "SELECT DISTINCT c.curso_id, c.nombre
        FROM asistencias a
        JOIN cursosgrados cg ON a.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        WHERE a.estudiante_id = ? AND YEAR(a.fecha) = ?
        ORDER BY c.nombre";
$cursos_disponibles = $db->query($sql, [$_SESSION['user_id'], $anio_actual])->fetchAll();

$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];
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
                    <div class="text-end">
                        <h5 class="mb-0"><?php echo $estudiante_info['grado_nombre'] . ' - ' . $estudiante_info['seccion_nombre']; ?></h5>
                        <small class="text-muted">Año Escolar <?php echo $anio_actual; ?></small>
                    </div>
                </div>

                <!-- Estadísticas Generales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card bg-success text-white">
                            <div class="stats-number"><?php echo $estadisticas_generales['total_presentes']; ?></div>
                            <div class="stats-label">Presentes</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card bg-warning text-white">
                            <div class="stats-number"><?php echo $estadisticas_generales['total_tardanzas']; ?></div>
                            <div class="stats-label">Tardanzas</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card bg-danger text-white">
                            <div class="stats-number"><?php echo $estadisticas_generales['total_faltas']; ?></div>
                            <div class="stats-label">Faltas</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card bg-primary text-white">
                            <div class="stats-number"><?php echo $porcentaje_general; ?>%</div>
                            <div class="stats-label">% Asistencia</div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Filtrar por Curso</label>
                                <select name="curso" class="form-select">
                                    <option value="">Todos los cursos</option>
                                    <?php foreach ($cursos_disponibles as $curso): ?>
                                        <option value="<?php echo $curso['curso_id']; ?>" 
                                                <?php echo ($curso_filtro == $curso['curso_id']) ? 'selected' : ''; ?>>
                                            <?php echo $curso['nombre']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Filtrar por Mes</label>
                                <select name="mes" class="form-select">
                                    <option value="">Todos los meses</option>
                                    <?php foreach ($meses as $num => $nombre): ?>
                                        <option value="<?php echo $num; ?>" 
                                                <?php echo ($mes_filtro == $num) ? 'selected' : ''; ?>>
                                            <?php echo $nombre; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-filter me-1"></i>Filtrar
                                </button>
                                <a href="attendance.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Limpiar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Pestañas -->
                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#resumen">
                            Resumen por Curso
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#detalle">
                            Detalle de Asistencias
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Resumen por Curso -->
                    <div class="tab-pane fade show active" id="resumen">
                        <?php if (empty($estadisticas_cursos)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <h4>No hay registros de asistencia</h4>
                                <p class="text-muted">Los registros de asistencia aparecerán aquí cuando los docentes los registren</p>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($estadisticas_cursos as $curso): ?>
                                    <div class="col-md-6 mb-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0"><?php echo $curso['curso_nombre']; ?></h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row text-center mb-3">
                                                    <div class="col-3">
                                                        <div class="fw-bold text-primary"><?php echo $curso['total_clases']; ?></div>
                                                        <small class="text-muted">Total</small>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="fw-bold text-success"><?php echo $curso['presentes']; ?></div>
                                                        <small class="text-muted">Presentes</small>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="fw-bold text-warning"><?php echo $curso['tardanzas']; ?></div>
                                                        <small class="text-muted">Tardanzas</small>
                                                    </div>
                                                    <div class="col-3">
                                                        <div class="fw-bold text-danger"><?php echo $curso['faltas']; ?></div>
                                                        <small class="text-muted">Faltas</small>
                                                    </div>
                                                </div>
                                                
                                                <!-- Barra de progreso -->
                                                <div class="mb-2">
                                                    <div class="d-flex justify-content-between">
                                                        <small>Porcentaje de Asistencia</small>
                                                        <small class="fw-bold"><?php echo $curso['porcentaje_asistencia']; ?>%</small>
                                                    </div>
                                                    <div class="progress">
                                                        <div class="progress-bar <?php echo ($curso['porcentaje_asistencia'] >= 85) ? 'bg-success' : (($curso['porcentaje_asistencia'] >= 70) ? 'bg-warning' : 'bg-danger'); ?>" 
                                                             style="width: <?php echo $curso['porcentaje_asistencia']; ?>%">
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <?php if ($curso['porcentaje_asistencia'] < 70): ?>
                                                    <div class="alert alert-warning alert-sm mt-2">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        Asistencia por debajo del mínimo requerido (70%)
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Detalle de Asistencias -->
                    <div class="tab-pane fade" id="detalle">
                        <?php if (empty($asistencias_filtradas)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                <h4>No se encontraron registros</h4>
                                <p class="text-muted">No hay registros de asistencia con los filtros seleccionados</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Curso</th>
                                            <th>Docente</th>
                                            <th>Estado</th>
                                            <th>Observaciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($asistencias_filtradas as $asistencia): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y', strtotime($asistencia['fecha'])); ?></td>
                                                <td><?php echo $asistencia['curso_nombre']; ?></td>
                                                <td><?php echo $asistencia['docente_nombre']; ?></td>
                                                <td>
                                                    <?php 
                                                    $badge_class = '';
                                                    $icon = '';
                                                    switch ($asistencia['estado']) {
                                                        case 'PRESENTE':
                                                            $badge_class = 'bg-success';
                                                            $icon = 'fas fa-check';
                                                            break;
                                                        case 'TARDANZA':
                                                            $badge_class = 'bg-warning';
                                                            $icon = 'fas fa-clock';
                                                            break;
                                                        case 'FALTA':
                                                            $badge_class = 'bg-danger';
                                                            $icon = 'fas fa-times';
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>">
                                                        <i class="<?php echo $icon; ?> me-1"></i>
                                                        <?php echo $asistencia['estado']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php echo $asistencia['observaciones'] ? htmlspecialchars($asistencia['observaciones']) : '-'; ?>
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

<style>
.alert-sm {
    padding: 0.5rem;
    font-size: 0.875rem;
}

.stats-card {
    border-radius: 10px;
    padding: 1.5rem;
    text-align: center;
    margin-bottom: 1rem;
}

.stats-number {
    font-size: 2rem;
    font-weight: bold;
}

.stats-label {
    font-size: 0.9rem;
    opacity: 0.9;
}
</style>

<?php include '../../includes/footer.php'; ?>