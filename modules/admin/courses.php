<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ADMINISTRADOR');

$pageTitle = 'Gestión de Cursos - Administrador';
$db = DatabaseConnection::getInstance();

$success = '';
$error = '';

// Procesar formularios
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'assign_teacher':
                $docente_id = $_POST['docente_id'];
                $curso_id = $_POST['curso_id'];
                
                try {
                    // Verificar si ya existe la asignación
                    $sql = "SELECT COUNT(*) as count FROM asignacion_docente_curso 
                            WHERE docente_id = ? AND curso_id = ? AND estado = 1";
                    $stmt = $db->query($sql, [$docente_id, $curso_id]);
                    $existing = $stmt->fetch();
                    
                    if ($existing['count'] > 0) {
                        $error = "El docente ya está asignado a este curso";
                    } else {
                        // Crear asignación simple docente-curso
                        $sql = "INSERT INTO asignacion_docente_curso (docente_id, curso_id, fecha_asignacion, estado) 
                                VALUES (?, ?, NOW(), 1)";
                        $db->query($sql, [$docente_id, $curso_id]);
                        $success = "Docente asignado exitosamente al curso";
                    }
                } catch (Exception $e) {
                    $error = "Error al asignar docente: " . $e->getMessage();
                }
                break;
                
            case 'add_course':
                $nombre = trim($_POST['nombre']);
                $descripcion = trim($_POST['descripcion']);
                $horas_semanales = $_POST['horas_semanales'];
                
                try {
                    $sql = "INSERT INTO cursos (nombre, descripcion, horas_semanales, estado) 
                            VALUES (?, ?, ?, 1)";
                    $db->query($sql, [$nombre, $descripcion, $horas_semanales]);
                    $success = "Curso agregado exitosamente";
                } catch (Exception $e) {
                    $error = "Error al agregar curso: " . $e->getMessage();
                }
                break;
                
            case 'assign_course_grade':
                $curso_id = $_POST['curso_id'];
                $grado_id = $_POST['grado_id'];
                
                try {
                    $sql = "INSERT INTO cursosgrados (curso_id, grado_id, estado) 
                            VALUES (?, ?, 1)";
                    $db->query($sql, [$curso_id, $grado_id]);
                    $success = "Curso asignado al grado exitosamente";
                } catch (Exception $e) {
                    $error = "Error al asignar curso: " . $e->getMessage();
                }
                break;
                
            case 'remove_assignment':
                $asignacion_id = $_POST['asignacion_id'];
                
                try {
                    $sql = "UPDATE asignaciondocente SET estado = 0 WHERE asignacion_id = ?";
                    $db->query($sql, [$asignacion_id]);
                    $success = "Asignación removida exitosamente";
                } catch (Exception $e) {
                    $error = "Error al remover asignación: " . $e->getMessage();
                }
                break;
                
            case 'remove_simple_assignment':
                $assignment_id = $_POST['assignment_id'];
                
                try {
                    $sql = "UPDATE asignacion_docente_curso SET estado = 0 WHERE id = ?";
                    $db->query($sql, [$assignment_id]);
                    $success = "Asignación removida exitosamente";
                } catch (Exception $e) {
                    $error = "Error al remover asignación: " . $e->getMessage();
                }
                break;
        }
    }
}

// Obtener datos
$cursos = $db->query("SELECT * FROM cursos WHERE estado = 1")->fetchAll();
$grados = $db->query("SELECT * FROM grados WHERE estado = 1")->fetchAll();
$secciones = $db->query("SELECT s.*, g.nombre as grado_nombre FROM secciones s 
                        JOIN grados g ON s.grado_id = g.grado_id WHERE s.estado = 1")->fetchAll();
$docentes = $db->query("SELECT u.*, d.especialidad FROM usuarios u 
                       JOIN docentes d ON u.usuario_id = d.docente_id 
                       WHERE u.rol_id = 3 AND u.estado = 1")->fetchAll();

$cursos_grados = $db->query("SELECT cg.*, c.nombre as curso_nombre, g.nombre as grado_nombre 
                            FROM cursosgrados cg 
                            JOIN cursos c ON cg.curso_id = c.curso_id 
                            JOIN grados g ON cg.grado_id = g.grado_id 
                            WHERE cg.estado = 1")->fetchAll();

// Asignaciones simplificadas docente-curso
$asignaciones_simple = $db->query("SELECT adc.*, 
                           u.nombres as docente_nombres, u.apellidos as docente_apellidos,
                           c.nombre as curso_nombre
                           FROM asignacion_docente_curso adc
                           JOIN usuarios u ON adc.docente_id = u.usuario_id
                           JOIN cursos c ON adc.curso_id = c.curso_id
                           WHERE adc.estado = 1")->fetchAll();

// Asignaciones tradicionales (para compatibilidad)
$asignaciones = $db->query("SELECT ad.*, 
                           u.nombres as docente_nombres, u.apellidos as docente_apellidos,
                           c.nombre as curso_nombre, g.nombre as grado_nombre, s.nombre as seccion_nombre
                           FROM asignaciondocente ad
                           JOIN usuarios u ON ad.docente_id = u.usuario_id
                           JOIN cursosgrados cg ON ad.curso_grado_id = cg.curso_grado_id
                           JOIN cursos c ON cg.curso_id = c.curso_id
                           JOIN grados g ON cg.grado_id = g.grado_id
                           JOIN secciones s ON ad.seccion_id = s.seccion_id
                           WHERE ad.estado = 1")->fetchAll();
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
                        <i class="fas fa-book me-2"></i>
                        Gestión de Cursos
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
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

                <!-- Pestañas -->
                <ul class="nav nav-tabs" id="courseTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">
                            <i class="fas fa-user-tie me-2"></i>Asignaciones
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="assign-teacher-tab" data-bs-toggle="tab" data-bs-target="#assign-teacher" type="button" role="tab">
                            <i class="fas fa-plus me-2"></i>Asignar Docente
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">

                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="teachers-tab" data-bs-toggle="tab" data-bs-target="#teachers" type="button" role="tab">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Docentes
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses" type="button" role="tab">
                            <i class="fas fa-book me-2"></i>Cursos
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="add-course-tab" data-bs-toggle="tab" data-bs-target="#add-course" type="button" role="tab">
                            <i class="fas fa-plus me-2"></i>Agregar Curso
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="courseTabsContent">
                    <!-- Asignaciones de Docentes -->
                    <div class="tab-pane fade show active" id="assignments" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-user-tie me-2"></i>Asignaciones Docente-Curso</h5>
                               
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Docente</th>
                                                <th>Curso</th>
                                                <th>Fecha Asignación</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($asignaciones_simple)): ?>
                                                <?php foreach ($asignaciones_simple as $asignacion): ?>
                                                <tr>
                                                    <td><?php echo $asignacion['docente_nombres'] . ' ' . $asignacion['docente_apellidos']; ?></td>
                                                    <td><?php echo $asignacion['curso_nombre']; ?></td>
                                                    <td><?php echo date('d/m/Y', strtotime($asignacion['fecha_asignacion'])); ?></td>
                                                    <td>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="action" value="remove_simple_assignment">
                                                            <input type="hidden" name="assignment_id" value="<?php echo $asignacion['id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Está seguro de remover esta asignación?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No hay asignaciones registradas</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Asignar Docente -->
                    <div class="tab-pane fade" id="assign-teacher" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-plus me-2"></i>Asignar Docente a Curso</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="assign_teacher">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Docente</label>
                                                <select class="form-control" name="docente_id" id="docente_select" required>
                                                    <option value="">Seleccionar docente</option>
                                                    <?php foreach ($docentes as $docente): ?>
                                                    <option value="<?php echo $docente['usuario_id']; ?>">
                                                        <?php echo $docente['nombres'] . ' ' . $docente['apellidos']; ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Curso</label>
                                                <select class="form-control" name="curso_id" id="curso_select" required>
                                                    <option value="">Seleccionar curso</option>
                                                    <?php foreach ($cursos as $curso): ?>
                                                    <option value="<?php echo $curso['curso_id']; ?>">
                                                        <?php echo $curso['nombre']; ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Nota:</strong> Esta asignación permite al docente acceder al curso. Los horarios específicos (grado y sección) se configuran en el módulo "Horarios Dinámicos".
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Asignar Docente
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Gestión de Docentes -->
                    <div class="tab-pane fade" id="teachers" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-chalkboard-teacher me-2"></i>Gestión de Docentes</h5>
                            </div>
                            <div class="card-body">
                                <!-- Filtros de búsqueda -->
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            <input type="text" class="form-control" id="searchTeacher" placeholder="Buscar por nombre o DNI...">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-control" id="filterEspecialidad">
                                            <option value="">Todas las especialidades</option>
                                            <?php 
                                            $especialidades = array_unique(array_column($docentes, 'especialidad'));
                                            foreach ($especialidades as $especialidad): 
                                                if ($especialidad):
                                            ?>
                                            <option value="<?php echo $especialidad; ?>"><?php echo $especialidad; ?></option>
                                            <?php endif; endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                            <i class="fas fa-eraser me-1"></i>Limpiar
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover" id="teachersTable">
                                        <thead>
                                            <tr>
                                                <th>DNI</th>
                                                <th>Nombre Completo</th>
                                                <th>Correo</th>
                                                <th>Especialidad</th>
                                                <th>Teléfono</th>
                                                <th>Asignaciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($docentes as $docente): ?>
                                            <tr class="teacher-row" data-name="<?php echo strtolower($docente['nombres'] . ' ' . $docente['apellidos']); ?>" 
                                                data-dni="<?php echo $docente['dni']; ?>" 
                                                data-especialidad="<?php echo strtolower($docente['especialidad']); ?>">
                                                <td><?php echo $docente['dni']; ?></td>
                                                <td><?php echo $docente['nombres'] . ' ' . $docente['apellidos']; ?></td>
                                                <td><?php echo $docente['correo']; ?></td>
                                                <td><?php echo $docente['especialidad']; ?></td>
                                                <td><?php echo $docente['telefono']; ?></td>
                                                <td>
                                                    <?php
                                                    $asignaciones_docente = 0;
                                                    foreach ($asignaciones as $asignacion) {
                                                        if ($asignacion['docente_id'] == $docente['usuario_id']) {
                                                            $asignaciones_docente++;
                                                        }
                                                    }
                                                    echo $asignaciones_docente . ' asignaciones';
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Asignaciones Actuales -->
                    <div class="tab-pane fade" id="assignments" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-users me-2"></i>Asignaciones Docente-Curso</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Docente</th>
                                                <th>Curso</th>
                                                <th>Fecha Asignación</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($asignaciones_simple as $asignacion): ?>
                                            <tr>
                                                <td><?php echo $asignacion['docente_nombres'] . ' ' . $asignacion['docente_apellidos']; ?></td>
                                                <td><?php echo $asignacion['curso_nombre']; ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($asignacion['fecha_asignacion'])); ?></td>
                                                <td>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="action" value="remove_simple_assignment">
                                                        <input type="hidden" name="assignment_id" value="<?php echo $asignacion['id']; ?>">
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro?')">
                                                            <i class="fas fa-trash me-1"></i>Remover
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php if (empty($asignaciones_simple)): ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No hay asignaciones registradas</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de Cursos -->
                    <div class="tab-pane fade" id="courses" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-book me-2"></i>Lista de Cursos</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Descripción</th>
                                                <th>Horas Semanales</th>
                                                <th>Grados Asignados</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($cursos as $curso): ?>
                                            <tr>
                                                <td><?php echo $curso['nombre']; ?></td>
                                                <td><?php echo $curso['descripcion']; ?></td>
                                                <td><?php echo $curso['horas_semanales']; ?></td>
                                                <td>
                                                    <?php
                                                    $grados_asignados = [];
                                                    foreach ($cursos_grados as $cg) {
                                                        if ($cg['curso_id'] == $curso['curso_id']) {
                                                            $grados_asignados[] = $cg['grado_nombre'];
                                                        }
                                                    }
                                                    echo implode(', ', $grados_asignados);
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Agregar Curso -->
                    <div class="tab-pane fade" id="add-course" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-plus me-2"></i>Agregar Nuevo Curso</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="add_course">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nombre del Curso</label>
                                                <input type="text" class="form-control" name="nombre" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Horas Semanales</label>
                                                <input type="number" class="form-control" name="horas_semanales" required min="1" max="10">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Descripción</label>
                                                <textarea class="form-control" name="descripcion" rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Agregar Curso
                                    </button>
                                </form>
                                
                                <hr>
                                
                                <h6>Asignar Curso a Grado</h6>
                                <form method="POST">
                                    <input type="hidden" name="action" value="assign_course_grade">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Curso</label>
                                                <select class="form-control" name="curso_id" required>
                                                    <option value="">Seleccionar curso</option>
                                                    <?php foreach ($cursos as $curso): ?>
                                                    <option value="<?php echo $curso['curso_id']; ?>">
                                                        <?php echo $curso['nombre']; ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Grado</label>
                                                <select class="form-control" name="grado_id" required>
                                                    <option value="">Seleccionar grado</option>
                                                    <?php foreach ($grados as $grado): ?>
                                                    <option value="<?php echo $grado['grado_id']; ?>">
                                                        <?php echo $grado['nombre']; ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-link me-2"></i>Asignar Curso a Grado
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Datos de secciones agrupadas por grado
const seccionesPorGrado = {
    <?php foreach ($grados as $grado): ?>
    <?php echo $grado['grado_id']; ?>: [
        <?php foreach ($secciones as $seccion): ?>
        <?php if ($seccion['grado_id'] == $grado['grado_id']): ?>
        {id: <?php echo $seccion['seccion_id']; ?>, nombre: '<?php echo $seccion['nombre']; ?>'},
        <?php endif; ?>
        <?php endforeach; ?>
    ],
    <?php endforeach; ?>
};

// Función para actualizar secciones según el grado seleccionado
document.getElementById('grado_select').addEventListener('change', function() {
    const gradoId = this.value;
    const seccionSelect = document.getElementById('seccion_select');
    
    // Limpiar opciones actuales
    seccionSelect.innerHTML = '<option value="">Seleccionar sección</option>';
    
    if (gradoId && seccionesPorGrado[gradoId]) {
        seccionesPorGrado[gradoId].forEach(function(seccion) {
            const option = document.createElement('option');
            option.value = seccion.id;
            option.textContent = seccion.nombre;
            seccionSelect.appendChild(option);
        });
    }
});

// Función para filtrar docentes en el select
document.getElementById('docente_select').addEventListener('keyup', function() {
    // Esta funcionalidad se puede expandir más tarde para búsqueda avanzada
});

// Funciones para búsqueda y filtrado de docentes
function searchAndFilterTeachers() {
    const searchTerm = document.getElementById('searchTeacher').value.toLowerCase();
    const especialidadFilter = document.getElementById('filterEspecialidad').value.toLowerCase();
    const rows = document.querySelectorAll('.teacher-row');
    
    rows.forEach(row => {
        const name = row.getAttribute('data-name');
        const dni = row.getAttribute('data-dni');
        const especialidad = row.getAttribute('data-especialidad');
        
        const matchesSearch = name.includes(searchTerm) || dni.includes(searchTerm);
        const matchesEspecialidad = especialidadFilter === '' || especialidad.includes(especialidadFilter);
        
        if (matchesSearch && matchesEspecialidad) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function clearFilters() {
    document.getElementById('searchTeacher').value = '';
    document.getElementById('filterEspecialidad').value = '';
    searchAndFilterTeachers();
}

// Event listeners para filtros
document.getElementById('searchTeacher').addEventListener('keyup', searchAndFilterTeachers);
document.getElementById('filterEspecialidad').addEventListener('change', searchAndFilterTeachers);
</script>

<?php include '../../includes/footer.php'; ?>