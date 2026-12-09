<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ADMINISTRADOR');

$pageTitle = 'Gestión Dinámica de Horarios - Administrador';
$db = DatabaseConnection::getInstance();

$success = '';
$error = '';

// Función para validar horarios del sistema escolar
function validateScheduleTime($hora_inicio, $hora_fin) {
    $hora_inicio_time = strtotime($hora_inicio);
    $hora_fin_time = strtotime($hora_fin);
    $recreo_inicio = strtotime('10:30');  // Recreo: 10:30-10:40
    $recreo_fin = strtotime('10:40');
    $almuerzo_inicio = strtotime('12:00'); // Almuerzo: 12:00-12:50
    $almuerzo_fin = strtotime('12:50');
    $inicio_jornada = strtotime('08:30');  // Inicio: 8:30 AM
    $fin_jornada = strtotime('15:30');     // Fin: 3:30 PM

    // Verificar que esté dentro del horario escolar
    if ($hora_inicio_time < $inicio_jornada || $hora_fin_time > $fin_jornada) {
        throw new Exception("El horario debe estar entre 8:30 AM y 3:30 PM");
    }

    // Verificar conflicto con recreo (10:30-10:40)
    if (($hora_inicio_time < $recreo_fin && $hora_fin_time > $recreo_inicio)) {
        throw new Exception("No se puede crear horario durante el recreo (10:30 - 10:40)");
    }

    // Verificar conflicto con almuerzo (12:00-12:50)
    if (($hora_inicio_time < $almuerzo_fin && $hora_fin_time > $almuerzo_inicio)) {
        throw new Exception("No se puede crear horario durante el almuerzo (12:00 - 12:50)");
    }

    return true;
}

// Procesar acciones AJAX
if ($_POST && isset($_POST['action'])) {
    header('Content-Type: application/json');

    try {
        switch ($_POST['action']) {
            case 'add_schedule_slot':
                $seccion_id = $_POST['seccion_id'];
                $curso_grado_id = $_POST['curso_grado_id'];
                $docente_id = $_POST['docente_id'];
                $aula_id = $_POST['aula_id'];
                $dia_semana = $_POST['dia_semana'];
                $hora_inicio = $_POST['hora_inicio'];
                $hora_fin = $_POST['hora_fin'];
                $anio_escolar = date('Y');

                // Validar horarios
                validateScheduleTime($hora_inicio, $hora_fin);

                // Verificar conflictos
                $sql = "SELECT COUNT(*) as conflicts FROM horarios 
                        WHERE (seccion_id = ? OR docente_id = ? OR aula_id = ?) 
                        AND dia_semana = ? 
                        AND ((hora_inicio < ? AND hora_fin > ?) OR (hora_inicio < ? AND hora_fin > ?))
                        AND estado = 1 AND anio_escolar = ?";
                $stmt = $db->query($sql, [$seccion_id, $docente_id, $aula_id, $dia_semana, $hora_fin, $hora_inicio, $hora_inicio, $hora_fin, $anio_escolar]);
                $conflicts = $stmt->fetch()['conflicts'];

                if ($conflicts > 0) {
                    throw new Exception("Conflicto de horario detectado. Verifique sección, docente o aula en ese horario.");
                }

                // Insertar horario
                $sql = "INSERT INTO horarios (seccion_id, curso_grado_id, docente_id, aula_id, dia_semana, hora_inicio, hora_fin, anio_escolar, estado) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
                $db->query($sql, [$seccion_id, $curso_grado_id, $docente_id, $aula_id, $dia_semana, $hora_inicio, $hora_fin, $anio_escolar]);
                $horario_id = $db->lastInsertId();

                echo json_encode(['success' => true, 'message' => 'Horario agregado exitosamente', 'horario_id' => $horario_id]);
                exit;

            case 'remove_schedule_slot':
                $horario_id = $_POST['horario_id'];
                $sql = "UPDATE horarios SET estado = 0 WHERE horario_id = ?";
                $db->query($sql, [$horario_id]);

                echo json_encode(['success' => true, 'message' => 'Horario eliminado exitosamente']);
                exit;

            case 'get_schedule_data':
                $seccion_id = $_POST['seccion_id'];
                $anio_actual = date('Y');

                $sql = "SELECT h.*, c.nombre as curso_nombre, 
                        CONCAT(u.nombres, ' ', u.apellidos) as docente_nombre,
                        a.nombre as aula_nombre
                        FROM horarios h
                        JOIN cursosgrados cg ON h.curso_grado_id = cg.curso_grado_id
                        JOIN cursos c ON cg.curso_id = c.curso_id
                        JOIN usuarios u ON h.docente_id = u.usuario_id
                        JOIN aulas a ON h.aula_id = a.aula_id
                        WHERE h.seccion_id = ? AND h.estado = 1 AND h.anio_escolar = ?
                        ORDER BY h.dia_semana, h.hora_inicio";

                $horarios = $db->query($sql, [$seccion_id, $anio_actual])->fetchAll();
                echo json_encode(['success' => true, 'horarios' => $horarios]);
                exit;

            case 'get_courses_by_grade':
                $grado = trim($_POST['grado']);

                $sql = "SELECT cg.curso_grado_id, c.nombre as curso_nombre
                        FROM cursosgrados cg
                        JOIN cursos c ON cg.curso_id = c.curso_id
                        JOIN grados g ON cg.grado_id = g.grado_id
                        WHERE g.nombre = ? AND cg.estado = 1
                        ORDER BY c.nombre";

                $cursos = $db->query($sql, [$grado])->fetchAll();
                echo json_encode(['success' => true, 'cursos' => $cursos]);
                exit;

            case 'get_teachers_by_course':
                $curso_grado_id = $_POST['curso_grado_id'];
                
                // Buscar docentes que enseñan este curso específico
                $sql = "SELECT DISTINCT u.usuario_id, u.nombres, u.apellidos 
                        FROM usuarios u 
                        JOIN roles r ON u.rol_id = r.rol_id 
                        JOIN horarios h ON u.usuario_id = h.docente_id
                        WHERE r.nombre = 'DOCENTE' AND u.estado = 1 
                        AND h.curso_grado_id = ? AND h.estado = 1
                        ORDER BY u.apellidos, u.nombres";
                        
                $docentes = $db->query($sql, [$curso_grado_id])->fetchAll();
                
                // Si no hay docentes asignados a este curso, mostrar todos los docentes disponibles
                if (empty($docentes)) {
                    $sql = "SELECT u.usuario_id, u.nombres, u.apellidos 
                            FROM usuarios u 
                            JOIN roles r ON u.rol_id = r.rol_id 
                            WHERE r.nombre = 'DOCENTE' AND u.estado = 1 
                            ORDER BY u.apellidos, u.nombres";
                    $docentes = $db->query($sql)->fetchAll();
                }
                
                echo json_encode(['success' => true, 'docentes' => $docentes]);
                exit;

            case 'clean_courses':
                // Cursos oficiales que deben existir
                $cursos_oficiales = [
                    'Matemáticas',
                    'Comunicación', 
                    'Ciencia y tecnología',
                    'Ciencias sociales',
                    'Religión',
                    'Educación física',
                    'Educación por el trabajo',
                    'Inglés',
                    'Arte y cultura',
                    'DPCC'
                ];

                $db->beginTransaction();
                
                try {
                    // 1. Desactivar todas las relaciones curso-grado existentes
                    $sql = "UPDATE cursosgrados SET estado = 0";
                    $db->query($sql);
                    
                    // 2. Desactivar todos los cursos existentes
                    $sql = "UPDATE cursos SET estado = 0";
                    $db->query($sql);
                    
                    // 3. Crear/reactivar los cursos oficiales
                    $cursos_ids = [];
                    foreach ($cursos_oficiales as $curso_nombre) {
                        // Verificar si el curso ya existe
                        $sql = "SELECT curso_id FROM cursos WHERE nombre = ?";
                        $existing = $db->query($sql, [$curso_nombre])->fetch();
                        
                        if ($existing) {
                            // Reactivar curso existente
                            $sql = "UPDATE cursos SET estado = 1 WHERE curso_id = ?";
                            $db->query($sql, [$existing['curso_id']]);
                            $cursos_ids[] = $existing['curso_id'];
                        } else {
                            // Crear nuevo curso
                            $sql = "INSERT INTO cursos (nombre, estado) VALUES (?, 1)";
                            $db->query($sql, [$curso_nombre]);
                            $cursos_ids[] = $db->lastInsertId();
                        }
                    }
                    
                    // 4. Obtener todos los grados (1ro a 5to)
                    $sql = "SELECT grado_id FROM grados WHERE estado = 1 ORDER BY grado_id";
                    $grados = $db->query($sql)->fetchAll();
                    
                    // 5. Crear relaciones curso-grado para cada combinación
                    $relaciones_creadas = 0;
                    foreach ($grados as $grado) {
                        foreach ($cursos_ids as $curso_id) {
                            // Verificar si ya existe la relación
                            $sql = "SELECT curso_grado_id FROM cursosgrados WHERE curso_id = ? AND grado_id = ?";
                            $existing_rel = $db->query($sql, [$curso_id, $grado['grado_id']])->fetch();
                            
                            if ($existing_rel) {
                                // Reactivar relación existente
                                $sql = "UPDATE cursosgrados SET estado = 1 WHERE curso_grado_id = ?";
                                $db->query($sql, [$existing_rel['curso_grado_id']]);
                            } else {
                                // Crear nueva relación
                                $sql = "INSERT INTO cursosgrados (curso_id, grado_id, estado) VALUES (?, ?, 1)";
                                $db->query($sql, [$curso_id, $grado['grado_id']]);
                            }
                            $relaciones_creadas++;
                        }
                    }
                    
                    $db->commit();
                    
                    echo json_encode([
                        'success' => true, 
                        'message' => "Cursos organizados exitosamente. {$relaciones_creadas} relaciones curso-grado activas.",
                        'cursos_activos' => count($cursos_oficiales),
                        'grados_procesados' => count($grados)
                    ]);
                    
                } catch (Exception $e) {
                    $db->rollBack();
                    throw $e;
                }
                exit;
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

// Obtener datos para los formularios
$sql = "SELECT s.*, g.nombre as grado_nombre FROM secciones s 
        JOIN grados g ON s.grado_id = g.grado_id 
        WHERE s.estado = 1 ORDER BY g.nombre, s.nombre";
$secciones = $db->query($sql)->fetchAll();

$sql = "SELECT cg.*, c.nombre as curso_nombre, g.nombre as grado_nombre 
        FROM cursosgrados cg 
        JOIN cursos c ON cg.curso_id = c.curso_id 
        JOIN grados g ON cg.grado_id = g.grado_id 
        WHERE cg.estado = 1 
        ORDER BY g.nombre, c.nombre";
$cursos_grados = $db->query($sql)->fetchAll();

$sql = "SELECT u.usuario_id, u.nombres, u.apellidos 
        FROM usuarios u 
        JOIN roles r ON u.rol_id = r.rol_id 
        WHERE r.nombre = 'DOCENTE' AND u.estado = 1 
        ORDER BY u.apellidos, u.nombres";
$docentes = $db->query($sql)->fetchAll();

$sql = "SELECT * FROM aulas WHERE estado = 1 ORDER BY nombre";
$aulas = $db->query($sql)->fetchAll();

// Definir horarios reales del colegio con recreo y almuerzo integrados
$horarios_completos = [
    ['inicio' => '08:30', 'fin' => '09:10', 'periodo' => '1ra', 'tipo' => 'clase'],
    ['inicio' => '09:10', 'fin' => '09:50', 'periodo' => '2da', 'tipo' => 'clase'],
    ['inicio' => '09:50', 'fin' => '10:30', 'periodo' => '3ra', 'tipo' => 'clase'],
    ['inicio' => '10:30', 'fin' => '10:40', 'periodo' => 'RECREO', 'tipo' => 'recreo'],
    ['inicio' => '10:40', 'fin' => '11:20', 'periodo' => '4ta', 'tipo' => 'clase'],
    ['inicio' => '11:20', 'fin' => '12:00', 'periodo' => '5ta', 'tipo' => 'clase'],
    ['inicio' => '12:00', 'fin' => '12:50', 'periodo' => 'ALMUERZO', 'tipo' => 'almuerzo'],
    ['inicio' => '12:50', 'fin' => '13:30', 'periodo' => '6ta', 'tipo' => 'clase'],
    ['inicio' => '13:30', 'fin' => '14:10', 'periodo' => '7ma', 'tipo' => 'clase'],
    ['inicio' => '14:10', 'fin' => '14:50', 'periodo' => '8va', 'tipo' => 'clase'],
    ['inicio' => '14:50', 'fin' => '15:30', 'periodo' => '9na', 'tipo' => 'clase']
];

$dias_semana = [
    'LUNES' => 'L',
    'MARTES' => 'M', 
    'MIERCOLES' => 'X',
    'JUEVES' => 'J',
    'VIERNES' => 'V'
];
?>

<?php include '../../includes/header.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php include '../../includes/navbar.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-3">
            <?php include '../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9">
            <div class="fade-in">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="text-primary">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Gestión de Horarios
                    </h2>
                    <div class="d-flex align-items-center">
                        <div class="text-muted me-3">
                            <small>8:30-15:30 | Recreo: 10:30-10:40 | Almuerzo: 12:00-12:50</small>
                        </div>
                        <button id="cleanCourses" class="btn btn-warning btn-sm">
                            <i class="fas fa-broom me-1"></i>Organizar Cursos
                        </button>
                    </div>
                </div>

                <!-- Alertas -->
                <div id="alertContainer"></div>

                <!-- Controles Principales -->
                <div class="row mb-3">
                    <!-- Selector de Sección -->
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header bg-primary text-white py-2">
                                <h6 class="mb-0"><i class="fas fa-school me-1"></i>Sección</h6>
                            </div>
                            <div class="card-body py-2">
                                <select id="seccionSelect" class="form-select form-select-sm">
                                    <option value="">Seleccionar sección...</option>
                                    <?php foreach ($secciones as $seccion): ?>
                                        <option value="<?php echo $seccion['seccion_id']; ?>">
                                            <?php echo $seccion['grado_nombre'] . ' - ' . $seccion['nombre']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="mt-2">
                                    <button id="loadSchedule" class="btn btn-success btn-sm w-100" disabled>
                                        <i class="fas fa-calendar-check me-1"></i>Cargar Horario
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel de Asignación -->
                    <div class="col-md-8">
                        <div id="assignmentPanel" class="card h-100" style="display: none;">
                            <div class="card-header bg-success text-white py-2">
                                <h6 class="mb-0"><i class="fas fa-plus-circle me-1"></i>Asignar Curso</h6>
                            </div>
                            <div class="card-body py-2">
                                <div class="row">
                                    <div class="col-md-3">
                                        <select id="cursoSelect" class="form-select form-select-sm">
                                            <option value="">Curso</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select id="docenteSelect" class="form-select form-select-sm">
                                            <option value="">Docente</option>
                                            <?php foreach ($docentes as $docente): ?>
                                                <option value="<?php echo $docente['usuario_id']; ?>">
                                                    <?php echo $docente['apellidos'] . ', ' . $docente['nombres']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select id="aulaSelect" class="form-select form-select-sm">
                                            <option value="">Aula</option>
                                            <?php foreach ($aulas as $aula): ?>
                                                <option value="<?php echo $aula['aula_id']; ?>">
                                                    <?php echo $aula['nombre']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button id="enableAssignment" class="btn btn-primary btn-sm w-100" disabled>
                                            <i class="fas fa-hand-pointer me-1"></i>Activar
                                        </button>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <div class="alert alert-info py-2 mb-0">
                                        <small>
                                            <i class="fas fa-info-circle me-1"></i>
                                            <strong>Modo múltiple:</strong> Selecciona los datos y activa la asignación. Luego haz clic en varias celdas verdes para asignar el mismo curso.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Horario Compacto -->
                <div id="scheduleContainer" style="display: none;">
                    <div class="card">
                        <div class="card-header bg-info text-white py-2 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-calendar-week me-1"></i>
                                Horario: <span id="currentSectionName"></span>
                            </h6>
                            <button id="clearSchedule" class="btn btn-warning btn-sm" disabled>
                                <i class="fas fa-eraser me-1"></i>Limpiar Todo
                            </button>
                        </div>
                        <div class="card-body p-2">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm schedule-grid mb-0">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th style="width: 80px; font-size: 0.8em;">Hora</th>
                                            <?php foreach ($dias_semana as $dia_key => $dia_nombre): ?>
                                                <th class="text-center" style="width: 140px; font-size: 0.8em;"><?php echo $dia_nombre; ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody id="scheduleGrid">
                                        <?php foreach ($horarios_completos as $horario): ?>
                                            <?php if ($horario['tipo'] == 'recreo'): ?>
                                                <tr class="break-row recreo-row">
                                                    <td class="bg-warning text-center fw-bold">
                                                        <div style="font-size: 0.7em;">RECREO</div>
                                                        <small style="font-size: 0.6em;"><?php echo $horario['inicio'] . '-' . $horario['fin']; ?></small>
                                                    </td>
                                                    <?php foreach ($dias_semana as $dia_key => $dia_nombre): ?>
                                                        <td class="bg-warning text-center">
                                                            <i class="fas fa-coffee" style="font-size: 0.8em;"></i>
                                                            <div style="font-size: 0.6em;">Recreo</div>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php elseif ($horario['tipo'] == 'almuerzo'): ?>
                                                <tr class="break-row almuerzo-row">
                                                    <td class="bg-danger text-white text-center fw-bold">
                                                        <div style="font-size: 0.7em;">ALMUERZO</div>
                                                        <small style="font-size: 0.6em;"><?php echo $horario['inicio'] . '-' . $horario['fin']; ?></small>
                                                    </td>
                                                    <?php foreach ($dias_semana as $dia_key => $dia_nombre): ?>
                                                        <td class="bg-danger text-white text-center">
                                                            <i class="fas fa-utensils" style="font-size: 0.8em;"></i>
                                                            <div style="font-size: 0.6em;">Almuerzo</div>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php else: ?>
                                                <tr>
                                                    <td class="bg-light fw-bold text-center time-cell">
                                                        <div style="font-size: 0.7em;"><?php echo $horario['periodo']; ?></div>
                                                        <small style="font-size: 0.6em;"><?php echo $horario['inicio'] . '-' . $horario['fin']; ?></small>
                                                    </td>
                                                    <?php foreach ($dias_semana as $dia_key => $dia_nombre): ?>
                                                        <td class="schedule-slot" 
                                                            data-dia="<?php echo $dia_key; ?>"
                                                            data-inicio="<?php echo $horario['inicio']; ?>"
                                                            data-fin="<?php echo $horario['fin']; ?>">
                                                            <div class="slot-content">
                                                                <i class="fas fa-plus text-success"></i>
                                                                <div class="available-text">Libre</div>
                                                            </div>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.schedule-grid {
    font-size: 0.75em;
}

.schedule-slot {
    height: 50px;
    vertical-align: middle;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 1px solid #dee2e6;
    position: relative;
}

.schedule-slot:hover {
    background-color: #e8f4f8;
    border-color: #0dcaf0;
}

.schedule-slot.assignable {
    background-color: #d4edda;
    border-color: #28a745;
    cursor: pointer;
}

.schedule-slot.assignable:hover {
    background-color: #c3e6cb;
    border-color: #1e7e34;
    box-shadow: 0 0 5px rgba(40, 167, 69, 0.5);
}

.schedule-slot.occupied {
    background-color: #cce5ff;
    border-color: #0d6efd;
    cursor: default;
}

.schedule-slot.occupied:hover {
    background-color: #b3d9ff;
}

.schedule-slot.processing {
    pointer-events: none;
    opacity: 0.7;
    background-color: #fff3cd;
}

.slot-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    padding: 2px;
    font-size: 0.8em;
}

.slot-course {
    font-weight: bold;
    color: #0d6efd;
    margin-bottom: 1px;
    font-size: 0.9em;
    line-height: 1;
}

.slot-teacher {
    color: #6c757d;
    margin-bottom: 1px;
    font-size: 0.7em;
    line-height: 1;
}

.slot-room {
    color: #6c757d;
    font-size: 0.7em;
    line-height: 1;
}

.available-text {
    font-size: 0.7em;
    color: #6c757d;
    margin-top: 1px;
}

.break-row td {
    height: 35px;
    vertical-align: middle;
}

.time-cell {
    min-width: 80px;
}

.assignment-active {
    animation: pulse-green 1.5s infinite;
}

.remove-btn {
    position: absolute;
    top: 1px;
    right: 1px;
    font-size: 0.6em;
    padding: 1px 3px;
    line-height: 1;
}

.btn[disabled] {
    pointer-events: none;
}

@keyframes pulse-green {
    0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
    70% { box-shadow: 0 0 0 8px rgba(40, 167, 69, 0); }
    100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .schedule-grid {
        font-size: 0.6em;
    }

    .schedule-slot {
        height: 40px;
    }

    .time-cell {
        min-width: 60px;
    }
}
</style>

<script>
let assignmentMode = false;
let currentAssignment = {};
let currentSection = null;
let isProcessingClick = false;

$(document).ready(function() {
    // Inicializar botones como deshabilitados
    $('#loadSchedule').prop('disabled', true);
    $('#clearSchedule').prop('disabled', true);

    // Eventos
    $('#seccionSelect').change(function() {
        const seccionId = $(this).val();
        if (seccionId) {
            $('#loadSchedule').prop('disabled', false);
            $('#clearSchedule').prop('disabled', false);
        } else {
            $('#loadSchedule').prop('disabled', true);
            $('#clearSchedule').prop('disabled', true);
            hideSchedule();
        }
    });

    $('#loadSchedule').click(loadScheduleForSection);
    $('#clearSchedule').click(clearAllSchedule);
    $('#cleanCourses').click(cleanCourses);

    // Validar formulario de asignación
    $('#cursoSelect, #docenteSelect, #aulaSelect').change(checkFormComplete);
    
    // Filtrar docentes cuando cambie el curso
    $('#cursoSelect').change(function() {
        const cursoGradoId = $(this).val();
        if (cursoGradoId) {
            filterTeachersByCourse(cursoGradoId);
        } else {
            // Si no hay curso seleccionado, limpiar docentes
            $('#docenteSelect').html('<option value="">Docente</option>');
        }
        checkFormComplete();
    });

    // Clicks en las celdas del horario
    $(document).off('click', '.schedule-slot').on('click', '.schedule-slot', handleSlotClick);

    // Ocultar horario al inicio
    hideSchedule();
});

function hideSchedule() {
    $('#scheduleContainer').hide();
    $('#assignmentPanel').hide();
    cancelAssignmentMode();
}

function validateAssignmentForm() {
    const curso = $('#cursoSelect').val();
    const docente = $('#docenteSelect').val();
    const aula = $('#aulaSelect').val();

    const isComplete = !!(curso && docente && aula);
    $('#enableAssignment').prop('disabled', !isComplete);

    if (isComplete && !$('#enableAssignment').hasClass('event-bound')) {
        $('#enableAssignment').addClass('event-bound').off('click').on('click', enableAssignmentMode);
    }
}

function checkFormComplete() {
    validateAssignmentForm();
}

function filterCoursesByGrade(grado) {
    const cursoSelect = $('#cursoSelect');

    if (!cursoSelect.data('original-options')) {
        cursoSelect.data('original-options', cursoSelect.html());
    }

    $.post('', {
        action: 'get_courses_by_grade',
        grado: grado.trim()
    }, function(response) {
        if (response.success) {
            let options = '<option value="">Curso</option>';
            response.cursos.forEach(function(curso) {
                options += `<option value="${curso.curso_grado_id}">${curso.curso_nombre}</option>`;
            });
            cursoSelect.html(options);
        } else {
            cursoSelect.html(cursoSelect.data('original-options'));
        }
        cursoSelect.val('');
        // Limpiar docentes cuando cambien los cursos
        $('#docenteSelect').html('<option value="">Docente</option>');  
        checkFormComplete();
    }, 'json').fail(function() {
        cursoSelect.html(cursoSelect.data('original-options'));
        cursoSelect.val('');
        $('#docenteSelect').html('<option value="">Docente</option>');
        checkFormComplete();
    });
}

function filterTeachersByCourse(cursoGradoId) {
    console.log('Filtrando docentes para curso:', cursoGradoId);
    
    const docenteSelect = $('#docenteSelect');
    
    if (!cursoGradoId) {
        docenteSelect.html('<option value="">Docente</option>');
        return;
    }

    $.post('', {
        action: 'get_teachers_by_course',
        curso_grado_id: cursoGradoId
    }, function(response) {
        if (response.success) {
            let options = '<option value="">Seleccionar docente</option>';
            response.docentes.forEach(function(docente) {
                options += `<option value="${docente.usuario_id}">${docente.apellidos}, ${docente.nombres}</option>`;
            });
            docenteSelect.html(options);
            console.log('Docentes filtrados para curso:', response.docentes.length);
        } else {
            docenteSelect.html('<option value="">Error cargando docentes</option>');
        }
    }, 'json').fail(function() {
        docenteSelect.html('<option value="">Error de conexión</option>');
    });
}

function loadScheduleForSection() {
    const seccionId = $('#seccionSelect').val();
    const seccionText = $('#seccionSelect option:selected').text();

    if (!seccionId) return;

    currentSection = seccionId;

    $('#scheduleContainer').show();
    $('#assignmentPanel').show();
    $('#currentSectionName').text(seccionText);

    const gradoSeccion = seccionText.split(' - ')[0];
    filterCoursesByGrade(gradoSeccion);

    clearScheduleGrid();

    $.post('', {
        action: 'get_schedule_data',
        seccion_id: seccionId
    }, function(response) {
        if (response.success) {
            populateScheduleGrid(response.horarios);
        } else {
            showAlert('error', response.message);
        }
    }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
        showAlert('error', 'Error de conexión: ' + textStatus);
    });
}

function clearScheduleGrid() {
    $('.schedule-slot').each(function() {
        $(this).removeClass('occupied assignable assignment-active')
               .removeData('horario-id')
               .html(`
                   <div class="slot-content">
                       <i class="fas fa-plus text-success"></i>
                       <div class="available-text">Libre</div>
                   </div>
               `);
    });
}

function populateScheduleGrid(horarios) {
    horarios.forEach(function(horario) {
        let horaInicio = horario.hora_inicio;
        if (horaInicio.includes(':')) {
            horaInicio = horaInicio.substring(0, 5);
        }

        const slot = $(`.schedule-slot[data-dia="${horario.dia_semana}"][data-inicio="${horaInicio}"]`);

        if (slot.length) {
            slot.addClass('occupied')
                .removeClass('assignable')
                .data('horario-id', horario.horario_id)
                .html(`
                    <div class="slot-content">
                        <div class="slot-course">${horario.curso_nombre}</div>
                        <div class="slot-teacher">${horario.docente_nombre}</div>
                        <div class="slot-room">${horario.aula_nombre}</div>
                        <button class="btn btn-outline-danger remove-btn" onclick="removeScheduleSlot(${horario.horario_id}); event.stopPropagation();" title="Eliminar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `);
        }
    });
}

function enableAssignmentMode() {
    const curso = $('#cursoSelect').val();
    const docente = $('#docenteSelect').val();
    const aula = $('#aulaSelect').val();

    if (!curso || !docente || !aula) {
        showAlert('error', 'Por favor seleccione curso, docente y aula antes de activar la asignación.');
        return;
    }

    console.log('Activando modo de asignación múltiple...');

    assignmentMode = true;
    currentAssignment = {
        curso_id: curso,
        docente_id: docente,
        aula_id: aula,
        curso_text: $('#cursoSelect option:selected').text(),
        docente_text: $('#docenteSelect option:selected').text(),
        aula_text: $('#aulaSelect option:selected').text()
    };

    // Marcar slots disponibles
    $('.schedule-slot:not(.occupied)').addClass('assignable assignment-active');

    // Cambiar botón a modo cancelar
    $('#enableAssignment')
        .html('<i class="fas fa-times me-1"></i>Cancelar')
        .removeClass('btn-primary')
        .addClass('btn-secondary')
        .off('click')
        .on('click', cancelAssignmentMode);

    // Deshabilitar otros controles durante la asignación
    $('#cursoSelect, #docenteSelect, #aulaSelect, #seccionSelect, #loadSchedule, #clearSchedule').prop('disabled', true);

    showAlert('success', 'Modo de asignación múltiple activado. Haz clic en las celdas verdes para asignar cursos. Puedes hacer múltiples asignaciones.');
}

function cancelAssignmentMode() {
    assignmentMode = false;
    currentAssignment = {};
    $('.schedule-slot').removeClass('assignable assignment-active');

    // Restaurar botón
    $('#enableAssignment')
        .html('<i class="fas fa-hand-pointer me-1"></i>Activar')
        .removeClass('btn-secondary')
        .addClass('btn-primary')
        .off('click')
        .on('click', enableAssignmentMode);

    // Rehabilitar controles
    $('#cursoSelect, #docenteSelect, #aulaSelect, #seccionSelect, #loadSchedule, #clearSchedule').prop('disabled', false);

    // Verificar estado de botones basado en selecciones
    const seccionId = $('#seccionSelect').val();
    if (!seccionId) {
        $('#loadSchedule, #clearSchedule').prop('disabled', true);
    }

    checkFormComplete();
    showAlert('info', 'Modo de asignación cancelado.');
}

function handleSlotClick(event) {
    event.preventDefault();
    event.stopPropagation();

    if (isProcessingClick) {
        return;
    }

    if (!assignmentMode) {
        return;
    }

    if ($(this).hasClass('occupied')) {
        showAlert('warning', 'Esta casilla ya está ocupada.');
        return;
    }

    if (!currentAssignment.curso_id || !currentAssignment.docente_id || !currentAssignment.aula_id) {
        showAlert('error', 'Error: Datos de asignación incompletos.');
        cancelAssignmentMode();
        return;
    }

    const dia = $(this).data('dia');
    const inicio = $(this).data('inicio');
    const fin = $(this).data('fin');

    // Marcar como procesando
    isProcessingClick = true;
    const $slot = $(this);

    // Mostrar indicador de carga
    $slot.addClass('processing').html('<div class="slot-content"><i class="fas fa-spinner fa-spin"></i><div style="font-size: 0.7em;">Guardando...</div></div>');

    $.post('', {
        action: 'add_schedule_slot',
        seccion_id: currentSection,
        curso_grado_id: currentAssignment.curso_id,
        docente_id: currentAssignment.docente_id,
        aula_id: currentAssignment.aula_id,
        dia_semana: dia,
        hora_inicio: inicio + ':00',
        hora_fin: fin + ':00'
    }, function(response) {
        if (response.success) {
            // Actualizar la celda específica
            $slot.addClass('occupied')
                 .removeClass('assignable assignment-active processing')
                 .data('horario-id', response.horario_id)
                 .html(`
                     <div class="slot-content">
                         <div class="slot-course">${currentAssignment.curso_text}</div>
                         <div class="slot-teacher">${currentAssignment.docente_text}</div>
                         <div class="slot-room">${currentAssignment.aula_text}</div>
                         <button class="btn btn-outline-danger remove-btn" onclick="removeScheduleSlot(${response.horario_id}); event.stopPropagation();" title="Eliminar">
                             <i class="fas fa-times"></i>
                         </button>
                     </div>
                 `);

            showAlert('success', `Horario asignado: ${dia} ${inicio}-${fin}. Puedes seguir asignando en otras celdas.`);

            // NO cancelar el modo de asignación, permitir múltiples asignaciones
        } else {
            // Restaurar slot en caso de error
            $slot.removeClass('occupied processing')
                 .html(`
                     <div class="slot-content">
                         <i class="fas fa-plus text-success"></i>
                         <div class="available-text">Libre</div>
                     </div>
                 `);
            showAlert('error', response.message);
        }
    }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
        // Restaurar slot en caso de error
        $slot.removeClass('occupied processing')
             .html(`
                 <div class="slot-content">
                     <i class="fas fa-plus text-success"></i>
                     <div class="available-text">Libre</div>
                 </div>
             `);
        showAlert('error', 'Error de conexión al servidor: ' + textStatus);
    }).always(function() {
        isProcessingClick = false;
    });
}

function removeScheduleSlot(horarioId) {
    event.stopPropagation();

    if (!confirm('¿Eliminar este horario?')) return;

    $.post('', {
        action: 'remove_schedule_slot',
        horario_id: horarioId
    }, function(response) {
        if (response.success) {
            showAlert('success', response.message);
            loadScheduleForSection();
        } else {
            showAlert('error', response.message);
        }
    }, 'json');
}

function clearAllSchedule() {
    if (!confirm('¿Eliminar TODOS los horarios de esta sección?')) return;

    const horarioIds = [];
    $('.schedule-slot.occupied').each(function() {
        const id = $(this).data('horario-id');
        if (id) horarioIds.push(id);
    });

    if (horarioIds.length === 0) {
        showAlert('info', 'No hay horarios para eliminar.');
        return;
    }

    let completed = 0;
    let errors = 0;

    horarioIds.forEach(function(id) {
        $.post('', {
            action: 'remove_schedule_slot',
            horario_id: id
        }, function(response) {
            completed++;
            if (!response.success) errors++;

            if (completed === horarioIds.length) {
                if (errors === 0) {
                    showAlert('success', 'Todos los horarios eliminados');
                } else {
                    showAlert('warning', `${completed - errors} de ${horarioIds.length} horarios eliminados. ${errors} con errores.`);
                }
                loadScheduleForSection();
            }
        }, 'json').fail(function() {
            completed++;
            errors++;

            if (completed === horarioIds.length) {
                showAlert('error', `${completed - errors} de ${horarioIds.length} horarios eliminados.`);
                loadScheduleForSection();
            }
        });
    });
}

function cleanCourses() {
    if (!confirm('⚠️ ATENCIÓN: Esta acción organizará los cursos del sistema.\n\n' +
                'Se mantendrán ÚNICAMENTE estos 10 cursos para todos los grados:\n' +
                '• Matemáticas\n• Comunicación\n• Ciencia y tecnología\n' +
                '• Ciencias sociales\n• Religión\n• Educación física\n' +
                '• Educación por el trabajo\n• Inglés\n• Arte y cultura\n• DPCC\n\n' +
                '¿Continuar?')) {
        return;
    }
    
    // Mostrar indicador de carga
    $('#cleanCourses').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Organizando...');
    
    $.post('', {
        action: 'clean_courses'
    }, function(response) {
        if (response.success) {
            showAlert('success', response.message + 
                     ` (${response.cursos_activos} cursos × ${response.grados_procesados} grados)`);
            
            // Recargar la página después de 2 segundos para actualizar todos los datos
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        } else {
            showAlert('error', 'Error: ' + response.message);
            $('#cleanCourses').prop('disabled', false).html('<i class="fas fa-broom me-1"></i>Organizar Cursos');
        }
    }, 'json').fail(function() {
        showAlert('error', 'Error de conexión al organizar cursos');
        $('#cleanCourses').prop('disabled', false).html('<i class="fas fa-broom me-1"></i>Organizar Cursos');
    });
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 
                      type === 'error' ? 'alert-danger' : 
                      type === 'warning' ? 'alert-warning' : 'alert-info';

    const alert = $(`
        <div class="alert ${alertClass} alert-dismissible fade show py-2">
            <small>${message}</small>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);

    $('#alertContainer').html(alert);

    setTimeout(() => {
        alert.alert('close');
    }, 4000);
}
</script>

<?php include '../../includes/footer.php'; ?>