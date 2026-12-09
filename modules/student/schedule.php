<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');

$pageTitle = 'Mi Horario - Estudiante';
$db = DatabaseConnection::getInstance();

// Obtener la sección del estudiante (estudiante_id corresponde a usuario_id)
$sql = "SELECT s.seccion_id, s.nombre as seccion_nombre, g.nombre as grado_nombre
        FROM estudiantes e
        JOIN secciones s ON e.seccion_id = s.seccion_id
        JOIN grados g ON s.grado_id = g.grado_id
        WHERE e.estudiante_id = ? AND e.estado = 1";
$stmt = $db->query($sql, [$_SESSION['user_id']]);
$seccion_info = $stmt->fetch();

if (!$seccion_info) {
    die("Error: No se pudo obtener información de la sección");
}

// Obtener horario del estudiante
$sql = "SELECT h.*, c.nombre as curso_nombre, 
        CONCAT(u.nombres, ' ', u.apellidos) as docente_nombre,
        a.nombre as aula_nombre
        FROM horarios h
        JOIN cursosgrados cg ON h.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN usuarios u ON h.docente_id = u.usuario_id
        JOIN aulas a ON h.aula_id = a.aula_id
        WHERE h.seccion_id = ? AND h.estado = 1 AND h.anio_escolar = ?
        ORDER BY 
            CASE h.dia_semana 
                WHEN 'LUNES' THEN 1
                WHEN 'MARTES' THEN 2
                WHEN 'MIERCOLES' THEN 3
                WHEN 'JUEVES' THEN 4
                WHEN 'VIERNES' THEN 5
            END,
            h.hora_inicio";
$anio_actual = date('Y');
$horarios = $db->query($sql, [$seccion_info['seccion_id'], $anio_actual])->fetchAll();

$dias_semana = [
    'LUNES' => 'Lunes',
    'MARTES' => 'Martes', 
    'MIERCOLES' => 'Miércoles',
    'JUEVES' => 'Jueves',
    'VIERNES' => 'Viernes'
];

// Organizar horarios por día y hora
$horario_organizado = [];
foreach ($dias_semana as $dia_key => $dia_nombre) {
    $horario_organizado[$dia_key] = array_filter($horarios, function($h) use ($dia_key) {
        return $h['dia_semana'] == $dia_key;
    });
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
                        <i class="fas fa-calendar-week me-2"></i>
                        Mi Horario de Clases
                    </h2>
                    <div class="text-end">
                        <h5 class="mb-0"><?php echo $seccion_info['grado_nombre'] . ' - ' . $seccion_info['seccion_nombre']; ?></h5>
                        <small class="text-muted">Año Escolar <?php echo $anio_actual; ?></small>
                    </div>
                </div>

                <!-- Vista de horario semanal -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered schedule-table">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th style="width: 120px;">Hora</th>
                                        <?php foreach ($dias_semana as $dia_nombre): ?>
                                            <th class="text-center"><?php echo $dia_nombre; ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Obtener todas las horas únicas
                                    $horas_unicas = [];
                                    foreach ($horarios as $h) {
                                        $hora_key = $h['hora_inicio'] . '-' . $h['hora_fin'];
                                        if (!in_array($hora_key, $horas_unicas)) {
                                            $horas_unicas[] = $hora_key;
                                        }
                                    }
                                    sort($horas_unicas);
                                    
                                    foreach ($horas_unicas as $hora): 
                                        list($hora_inicio, $hora_fin) = explode('-', $hora);
                                    ?>
                                        <tr>
                                            <td class="bg-light fw-bold text-center">
                                                <?php echo date('H:i', strtotime($hora_inicio)) . '<br>' . date('H:i', strtotime($hora_fin)); ?>
                                            </td>
                                            <?php foreach ($dias_semana as $dia_key => $dia_nombre): ?>
                                                <td class="schedule-cell">
                                                    <?php 
                                                    $clase_en_horario = null;
                                                    foreach ($horario_organizado[$dia_key] as $clase) {
                                                        if ($clase['hora_inicio'] == $hora_inicio && $clase['hora_fin'] == $hora_fin) {
                                                            $clase_en_horario = $clase;
                                                            break;
                                                        }
                                                    }
                                                    
                                                    if ($clase_en_horario): ?>
                                                        <div class="schedule-block">
                                                            <div class="fw-bold text-primary"><?php echo $clase_en_horario['curso_nombre']; ?></div>
                                                            <small class="text-muted d-block">
                                                                <i class="fas fa-user me-1"></i><?php echo $clase_en_horario['docente_nombre']; ?>
                                                            </small>
                                                            <small class="text-muted d-block">
                                                                <i class="fas fa-door-open me-1"></i><?php echo $clase_en_horario['aula_nombre']; ?>
                                                            </small>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="text-center text-muted">-</div>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                    
                                    <?php if (empty($horas_unicas)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fas fa-calendar-times fa-2x mb-2"></i><br>
                                                No hay horarios programados
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Resumen de cursos -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-book me-2"></i>Mis Cursos</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($horarios)): ?>
                                    <p class="text-muted text-center">No tienes cursos asignados en tu horario.</p>
                                <?php else: ?>
                                    <div class="row">
                                        <?php 
                                        $cursos_unicos = [];
                                        foreach ($horarios as $h) {
                                            $curso_key = $h['curso_nombre'];
                                            if (!isset($cursos_unicos[$curso_key])) {
                                                $cursos_unicos[$curso_key] = [
                                                    'nombre' => $h['curso_nombre'],
                                                    'docente' => $h['docente_nombre'],
                                                    'horas' => 0
                                                ];
                                            }
                                            $cursos_unicos[$curso_key]['horas']++;
                                        }
                                        
                                        foreach ($cursos_unicos as $curso): ?>
                                            <div class="col-md-4 mb-3">
                                                <div class="card border-primary">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-primary"><?php echo $curso['nombre']; ?></h6>
                                                        <p class="card-text mb-1">
                                                            <small class="text-muted">
                                                                <i class="fas fa-user me-1"></i><?php echo $curso['docente']; ?>
                                                            </small>
                                                        </p>
                                                        <p class="card-text">
                                                            <small class="text-muted">
                                                                <i class="fas fa-clock me-1"></i><?php echo $curso['horas']; ?> horas semanales
                                                            </small>
                                                        </p>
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
    </div>
</div>

<style>
.schedule-table {
    font-size: 0.9em;
}

.schedule-cell {
    padding: 8px;
    vertical-align: top;
    height: 80px;
    position: relative;
}

.schedule-block {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border-radius: 8px;
    padding: 8px;
    height: 100%;
    border-left: 3px solid #2196f3;
}

.schedule-table td {
    border: 1px solid #dee2e6;
}

.schedule-table th {
    border: 1px solid #4caf50;
}
</style>

<?php include '../../includes/footer.php'; ?>