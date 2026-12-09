<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ADMINISTRADOR');

$pageTitle = 'Gestión de Horarios - Administrador';
$db = DatabaseConnection::getInstance();

$success = '';
$error = '';

// Procesar formularios
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_schedule':
                $seccion_id = $_POST['seccion_id'];
                $curso_grado_id = $_POST['curso_grado_id'];
                $docente_id = $_POST['docente_id'];
                $aula_id = $_POST['aula_id'];
                $dia_semana = $_POST['dia_semana'];
                $hora_inicio = $_POST['hora_inicio'];
                $hora_fin = $_POST['hora_fin'];
                $anio_escolar = $_POST['anio_escolar'];
                
                try {
                    $db->beginTransaction();
                    
                    // Validar horarios según el horario escolar real
                    $hora_inicio_time = strtotime($hora_inicio);
                    $hora_fin_time = strtotime($hora_fin);
                    $recreo_inicio = strtotime('10:30');  // Recreo corregido: 10:30-10:40
                    $recreo_fin = strtotime('10:40');
                    $almuerzo_inicio = strtotime('12:00'); // Almuerzo corregido: 12:00-12:50
                    $almuerzo_fin = strtotime('12:50');
                    $inicio_jornada = strtotime('08:30');  // Inicio: 8:30 AM
                    $fin_jornada = strtotime('15:30');     // Fin: 3:30 PM
                    
                    // Verificar que esté dentro del horario escolar
                    if ($hora_inicio_time < $inicio_jornada || $hora_fin_time > $fin_jornada) {
                        throw new Exception("El horario debe estar entre 8:30 AM y 3:30 PM");
                    }
                    
                    // Verificar conflicto con recreo (10:00-10:30)
                    if (($hora_inicio_time < $recreo_fin && $hora_fin_time > $recreo_inicio)) {
                        throw new Exception("No se puede crear horario durante el recreo (10:00 - 10:30)");
                    }
                    
                    // Verificar conflicto con almuerzo (12:00-13:00)
                    if (($hora_inicio_time < $almuerzo_fin && $hora_fin_time > $almuerzo_inicio)) {
                        throw new Exception("No se puede crear horario durante el almuerzo (12:00 - 13:00)");
                    }
                    
                    // Verificar que no haya conflictos de horario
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
                    
                    $sql = "INSERT INTO horarios (seccion_id, curso_grado_id, docente_id, aula_id, dia_semana, hora_inicio, hora_fin, anio_escolar, estado) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
                    $db->query($sql, [$seccion_id, $curso_grado_id, $docente_id, $aula_id, $dia_semana, $hora_inicio, $hora_fin, $anio_escolar]);
                    
                    $db->commit();
                    $success = "Horario creado exitosamente";
                } catch (Exception $e) {
                    $db->rollBack();
                    $error = "Error al crear horario: " . $e->getMessage();
                }
                break;
                
            case 'update_schedule':
                $horario_id = $_POST['horario_id'];
                $seccion_id = $_POST['seccion_id'];
                $curso_grado_id = $_POST['curso_grado_id'];
                $docente_id = $_POST['docente_id'];
                $aula_id = $_POST['aula_id'];
                $dia_semana = $_POST['dia_semana'];
                $hora_inicio = $_POST['hora_inicio'];
                $hora_fin = $_POST['hora_fin'];
                
                try {
                    // Validar horarios según el horario escolar real
                    $hora_inicio_time = strtotime($hora_inicio);
                    $hora_fin_time = strtotime($hora_fin);
                    $recreo_inicio = strtotime('10:30');  // Recreo corregido: 10:30-10:40
                    $recreo_fin = strtotime('10:40');
                    $almuerzo_inicio = strtotime('12:00'); // Almuerzo corregido: 12:00-12:50
                    $almuerzo_fin = strtotime('12:50');
                    $inicio_jornada = strtotime('08:30');  // Inicio: 8:30 AM
                    $fin_jornada = strtotime('15:30');     // Fin: 3:30 PM
                    
                    // Verificar que esté dentro del horario escolar
                    if ($hora_inicio_time < $inicio_jornada || $hora_fin_time > $fin_jornada) {
                        throw new Exception("El horario debe estar entre 8:30 AM y 3:30 PM");
                    }
                    
                    // Verificar conflicto con recreo (10:00-10:30)
                    if (($hora_inicio_time < $recreo_fin && $hora_fin_time > $recreo_inicio)) {
                        throw new Exception("No se puede crear horario durante el recreo (10:00 - 10:30)");
                    }
                    
                    // Verificar conflicto con almuerzo (12:00-13:00)
                    if (($hora_inicio_time < $almuerzo_fin && $hora_fin_time > $almuerzo_inicio)) {
                        throw new Exception("No se puede crear horario durante el almuerzo (12:00 - 13:00)");
                    }
                    
                    $sql = "UPDATE horarios SET seccion_id = ?, curso_grado_id = ?, docente_id = ?, aula_id = ?, 
                            dia_semana = ?, hora_inicio = ?, hora_fin = ? WHERE horario_id = ?";
                    $db->query($sql, [$seccion_id, $curso_grado_id, $docente_id, $aula_id, $dia_semana, $hora_inicio, $hora_fin, $horario_id]);
                    $success = "Horario actualizado exitosamente";
                } catch (Exception $e) {
                    $error = "Error al actualizar horario: " . $e->getMessage();
                }
                break;
                
            case 'delete_schedule':
                $horario_id = $_POST['horario_id'];
                
                try {
                    $sql = "UPDATE horarios SET estado = 0 WHERE horario_id = ?";
                    $db->query($sql, [$horario_id]);
                    $success = "Horario eliminado exitosamente";
                } catch (Exception $e) {
                    $error = "Error al eliminar horario: " . $e->getMessage();
                }
                break;
        }
    }
}

// Obtener datos para los formularios
$sql = "SELECT * FROM secciones WHERE estado = 1 ORDER BY nombre";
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

// Obtener horarios existentes
$anio_actual = date('Y');
$sql = "SELECT h.*, s.nombre as seccion_nombre, 
        CONCAT(c.nombre, ' - ', g.nombre) as curso_grado,
        CONCAT(u.nombres, ' ', u.apellidos) as docente_nombre,
        a.nombre as aula_nombre
        FROM horarios h
        JOIN secciones s ON h.seccion_id = s.seccion_id
        JOIN cursosgrados cg ON h.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN usuarios u ON h.docente_id = u.usuario_id
        JOIN aulas a ON h.aula_id = a.aula_id
        WHERE h.estado = 1 AND h.anio_escolar = ?
        ORDER BY h.dia_semana, h.hora_inicio";
$horarios = $db->query($sql, [$anio_actual])->fetchAll();

$dias_semana = [
    'LUNES' => 'Lunes',
    'MARTES' => 'Martes', 
    'MIERCOLES' => 'Miércoles',
    'JUEVES' => 'Jueves',
    'VIERNES' => 'Viernes'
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
                        <i class="fas fa-calendar-alt me-2"></i>
                        Gestión de Horarios
                    </h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addScheduleModal">
                        <i class="fas fa-plus me-2"></i>Nuevo Horario
                    </button>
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

                <!-- Vista de horarios por día -->
                <div class="row">
                    <?php foreach ($dias_semana as $dia_key => $dia_nombre): ?>
                        <div class="col-md-12 mb-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fas fa-calendar-day me-2"></i><?php echo $dia_nombre; ?></h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Hora</th>
                                                    <th>Curso</th>
                                                    <th>Sección</th>
                                                    <th>Docente</th>
                                                    <th>Aula</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $horarios_dia = array_filter($horarios, function($h) use ($dia_key) {
                                                    return $h['dia_semana'] == $dia_key;
                                                });
                                                
                                                if (empty($horarios_dia)): ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center text-muted">No hay clases programadas</td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php foreach ($horarios_dia as $horario): ?>
                                                        <tr>
                                                            <td><?php echo date('H:i', strtotime($horario['hora_inicio'])) . ' - ' . date('H:i', strtotime($horario['hora_fin'])); ?></td>
                                                            <td><?php echo $horario['curso_grado']; ?></td>
                                                            <td><?php echo $horario['seccion_nombre']; ?></td>
                                                            <td><?php echo $horario['docente_nombre']; ?></td>
                                                            <td><?php echo $horario['aula_nombre']; ?></td>
                                                            <td>
                                                                <button class="btn btn-sm btn-outline-primary me-1" 
                                                                        onclick="editSchedule(<?php echo htmlspecialchars(json_encode($horario)); ?>)">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                                <form method="POST" style="display: inline;">
                                                                    <input type="hidden" name="action" value="delete_schedule">
                                                                    <input type="hidden" name="horario_id" value="<?php echo $horario['horario_id']; ?>">
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                            onclick="return confirm('¿Está seguro de eliminar este horario?')">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Agregar Horario -->
<div class="modal fade" id="addScheduleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo Horario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create_schedule">
                    <input type="hidden" name="anio_escolar" value="<?php echo $anio_actual; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sección *</label>
                            <select name="seccion_id" class="form-select" required>
                                <option value="">Seleccionar sección</option>
                                <?php foreach ($secciones as $seccion): ?>
                                    <option value="<?php echo $seccion['seccion_id']; ?>">
                                        <?php echo $seccion['nombre']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Curso *</label>
                            <select name="curso_grado_id" class="form-select" required>
                                <option value="">Seleccionar curso</option>
                                <?php foreach ($cursos_grados as $cg): ?>
                                    <option value="<?php echo $cg['curso_grado_id']; ?>">
                                        <?php echo $cg['curso_nombre'] . ' - ' . $cg['grado_nombre']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Docente *</label>
                            <select name="docente_id" class="form-select" required>
                                <option value="">Seleccionar docente</option>
                                <?php foreach ($docentes as $docente): ?>
                                    <option value="<?php echo $docente['usuario_id']; ?>">
                                        <?php echo $docente['nombres'] . ' ' . $docente['apellidos']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aula *</label>
                            <select name="aula_id" class="form-select" required>
                                <option value="">Seleccionar aula</option>
                                <?php foreach ($aulas as $aula): ?>
                                    <option value="<?php echo $aula['aula_id']; ?>">
                                        <?php echo $aula['nombre']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Día *</label>
                            <select name="dia_semana" class="form-select" required>
                                <option value="">Seleccionar día</option>
                                <?php foreach ($dias_semana as $key => $nombre): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $nombre; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Hora Inicio *</label>
                            <input type="time" name="hora_inicio" class="form-control" id="hora_inicio" required>
                            <div class="form-text text-danger" id="hora_warning" style="display: none;"></div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Hora Fin *</label>
                            <input type="time" name="hora_fin" class="form-control" id="hora_fin" required>
                            <small class="form-text text-muted">
                                Horarios restringidos: 10:00-10:30 (Recreo), 12:00-13:00 (Almuerzo)
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear Horario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Horario -->
<div class="modal fade" id="editScheduleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Horario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editScheduleForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_schedule">
                    <input type="hidden" name="horario_id" id="edit_horario_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sección *</label>
                            <select name="seccion_id" id="edit_seccion_id" class="form-select" required>
                                <option value="">Seleccionar sección</option>
                                <?php foreach ($secciones as $seccion): ?>
                                    <option value="<?php echo $seccion['seccion_id']; ?>">
                                        <?php echo $seccion['nombre']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Curso *</label>
                            <select name="curso_grado_id" id="edit_curso_grado_id" class="form-select" required>
                                <option value="">Seleccionar curso</option>
                                <?php foreach ($cursos_grados as $cg): ?>
                                    <option value="<?php echo $cg['curso_grado_id']; ?>">
                                        <?php echo $cg['curso_nombre'] . ' - ' . $cg['grado_nombre']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Docente *</label>
                            <select name="docente_id" id="edit_docente_id" class="form-select" required>
                                <option value="">Seleccionar docente</option>
                                <?php foreach ($docentes as $docente): ?>
                                    <option value="<?php echo $docente['usuario_id']; ?>">
                                        <?php echo $docente['nombres'] . ' ' . $docente['apellidos']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aula *</label>
                            <select name="aula_id" id="edit_aula_id" class="form-select" required>
                                <option value="">Seleccionar aula</option>
                                <?php foreach ($aulas as $aula): ?>
                                    <option value="<?php echo $aula['aula_id']; ?>">
                                        <?php echo $aula['nombre']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Día *</label>
                            <select name="dia_semana" id="edit_dia_semana" class="form-select" required>
                                <option value="">Seleccionar día</option>
                                <?php foreach ($dias_semana as $key => $nombre): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $nombre; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Hora Inicio *</label>
                            <input type="time" name="hora_inicio" id="edit_hora_inicio" class="form-control" required>
                            <div class="form-text text-danger" id="edit_hora_warning" style="display: none;"></div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Hora Fin *</label>
                            <input type="time" name="hora_fin" id="edit_hora_fin" class="form-control" required>
                            <small class="form-text text-muted">
                                Horarios restringidos: 10:00-10:30 (Recreo), 12:00-13:00 (Almuerzo)
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar Horario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editSchedule(horario) {
    document.getElementById('edit_horario_id').value = horario.horario_id;
    document.getElementById('edit_seccion_id').value = horario.seccion_id;
    document.getElementById('edit_curso_grado_id').value = horario.curso_grado_id;
    document.getElementById('edit_docente_id').value = horario.docente_id;
    document.getElementById('edit_aula_id').value = horario.aula_id;
    document.getElementById('edit_dia_semana').value = horario.dia_semana;
    document.getElementById('edit_hora_inicio').value = horario.hora_inicio;
    document.getElementById('edit_hora_fin').value = horario.hora_fin;
    
    const modal = new bootstrap.Modal(document.getElementById('editScheduleModal'));
    modal.show();
}

// Función para validar horarios restringidos
function validateRestrictedHours(horaInicio, horaFin, warningId) {
    const horaInicioTime = new Date('2000-01-01 ' + horaInicio);
    const horaFinTime = new Date('2000-01-01 ' + horaFin);
    const recreoInicio = new Date('2000-01-01 10:00');
    const recreoFin = new Date('2000-01-01 10:30');
    const almuerzoInicio = new Date('2000-01-01 12:00');
    const almuerzoFin = new Date('2000-01-01 13:00');
    
    const warningElement = document.getElementById(warningId);
    
    // Verificar conflicto con recreo
    if (horaInicioTime < recreoFin && horaFinTime > recreoInicio) {
        warningElement.textContent = 'Conflicto con horario de recreo (10:00 - 10:30)';
        warningElement.style.display = 'block';
        return false;
    }
    
    // Verificar conflicto con almuerzo
    if (horaInicioTime < almuerzoFin && horaFinTime > almuerzoInicio) {
        warningElement.textContent = 'Conflicto con horario de almuerzo (12:00 - 13:00)';
        warningElement.style.display = 'block';
        return false;
    }
    
    warningElement.style.display = 'none';
    return true;
}

// Validación en tiempo real para formulario de crear
document.addEventListener('DOMContentLoaded', function() {
    const horaInicio = document.getElementById('hora_inicio');
    const horaFin = document.getElementById('hora_fin');
    const editHoraInicio = document.getElementById('edit_hora_inicio');
    const editHoraFin = document.getElementById('edit_hora_fin');
    
    function validateCreate() {
        if (horaInicio.value && horaFin.value) {
            validateRestrictedHours(horaInicio.value, horaFin.value, 'hora_warning');
        }
    }
    
    function validateEdit() {
        if (editHoraInicio.value && editHoraFin.value) {
            validateRestrictedHours(editHoraInicio.value, editHoraFin.value, 'edit_hora_warning');
        }
    }
    
    horaInicio.addEventListener('change', validateCreate);
    horaFin.addEventListener('change', validateCreate);
    editHoraInicio.addEventListener('change', validateEdit);
    editHoraFin.addEventListener('change', validateEdit);
});
</script>

<?php include '../../includes/footer.php'; ?>