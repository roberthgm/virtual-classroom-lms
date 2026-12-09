<?php
require_once '../../config/config.php';
require_once '../../classes/User.php';
require_once '../../classes/Course.php';
require_once '../../classes/Grade.php';

// Verificar autenticación y rol
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');

$pageTitle = 'Calificaciones - Docente';

$course = new Course();
$grade = new Grade();

$myCourses = $course->getCoursesByTeacher($_SESSION['user_id']);
$selectedCourse = isset($_GET['course']) ? $_GET['course'] : '';
$students = [];
$courseInfo = null;

if ($selectedCourse) {
    $students = $course->getStudentsByCourse($selectedCourse);
    // Obtener información del curso
    foreach ($myCourses as $c) {
        if ($c['curso_grado_id'] == $selectedCourse) {
            $courseInfo = $c;
            break;
        }
    }
}

// Procesar formulario de calificación
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'save_grade') {
    $studentId = $_POST['student_id'];
    $courseGradeId = $_POST['course_grade_id'];
    $typeEvaluation = $_POST['type_evaluation'];
    $gradeValue = $_POST['grade_value'];
    $date = $_POST['date'];
    
    if ($grade->saveGrade($studentId, $courseGradeId, $typeEvaluation, $gradeValue, $date, $_SESSION['user_id'])) {
        $success = "Calificación guardada exitosamente";
    } else {
        $error = "Error al guardar la calificación";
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
                        <i class="fas fa-star me-2"></i>
                        Gestión de Calificaciones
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
                
                <!-- Selector de Curso -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-book me-2"></i>Seleccionar Curso</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="row">
                            <div class="col-md-8">
                                <select name="course" class="form-control" onchange="this.form.submit()">
                                    <option value="">Seleccione un curso...</option>
                                    <?php foreach ($myCourses as $c): ?>
                                        <option value="<?php echo $c['curso_grado_id']; ?>" 
                                                <?php echo ($selectedCourse == $c['curso_grado_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($c['nombre']) . ' - ' . htmlspecialchars($c['grado']) . ' ' . htmlspecialchars($c['seccion']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php if ($selectedCourse && $courseInfo): ?>
                    <!-- Información del Curso -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-info-circle me-2"></i>Información del Curso</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Curso:</strong><br>
                                    <?php echo htmlspecialchars($courseInfo['nombre']); ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Grado:</strong><br>
                                    <?php echo htmlspecialchars($courseInfo['grado']); ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Sección:</strong><br>
                                    <?php echo htmlspecialchars($courseInfo['seccion']); ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Estudiantes:</strong><br>
                                    <?php echo count($students); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Lista de Estudiantes -->
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-users me-2"></i>Estudiantes - Calificaciones</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($students)): ?>
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-users fa-3x mb-3"></i>
                                    <p>No hay estudiantes en este curso</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Estudiante</th>
                                                <th>DNI</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($students as $student): ?>
                                                <tr>
                                                    <td>
                                                        <i class="fas fa-user me-2"></i>
                                                        <?php echo htmlspecialchars($student['apellidos'] . ', ' . $student['nombres']); ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($student['dni']); ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary" 
                                                                onclick="openGradeModal(<?php echo $student['usuario_id']; ?>, '<?php echo htmlspecialchars($student['nombres'] . ' ' . $student['apellidos']); ?>')">
                                                            <i class="fas fa-star me-1"></i>Calificar
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-info" 
                                                                onclick="viewGrades(<?php echo $student['usuario_id']; ?>)">
                                                            <i class="fas fa-eye me-1"></i>Ver Notas
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Calificar -->
<div class="modal fade" id="gradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-star me-2"></i>Calificar Estudiante
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="save_grade">
                    <input type="hidden" name="student_id" id="student_id">
                    <input type="hidden" name="course_grade_id" value="<?php echo $selectedCourse; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Estudiante:</label>
                        <div id="student_name" class="fw-bold text-primary"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="type_evaluation" class="form-label">Tipo de Evaluación:</label>
                        <select class="form-control" id="type_evaluation" name="type_evaluation" required>
                            <option value="">Seleccione...</option>
                            <option value="Examen Parcial">Examen Parcial</option>
                            <option value="Examen Final">Examen Final</option>
                            <option value="Práctica">Práctica</option>
                            <option value="Tarea">Tarea</option>
                            <option value="Participación">Participación</option>
                            <option value="Proyecto">Proyecto</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="grade_value" class="form-label">Calificación (0-20):</label>
                        <input type="number" class="form-control" id="grade_value" name="grade_value" 
                               min="0" max="20" step="0.5" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="date" class="form-label">Fecha de Evaluación:</label>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Guardar Calificación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script>
function openGradeModal(studentId, studentName) {
    document.getElementById('student_id').value = studentId;
    document.getElementById('student_name').textContent = studentName;
    
    const modal = new bootstrap.Modal(document.getElementById('gradeModal'));
    modal.show();
}

function viewGrades(studentId) {
    window.open('student_grades.php?student_id=' + studentId, '_blank');
}
</script>