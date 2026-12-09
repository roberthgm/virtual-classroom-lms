<?php
require_once '../../config/config.php';
require_once '../../classes/Course.php';

// Verificar autenticación y rol
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');

$pageTitle = 'Estudiantes - Docente';

$course = new Course();
$selectedCourse = isset($_GET['course']) ? $_GET['course'] : '';
$students = [];
$courseInfo = null;

if ($selectedCourse) {
    $students = $course->getStudentsByCourse($selectedCourse);
    // Obtener información del curso
    $myCourses = $course->getCoursesByTeacher($_SESSION['user_id']);
    foreach ($myCourses as $c) {
        if ($c['curso_grado_id'] == $selectedCourse) {
            $courseInfo = $c;
            break;
        }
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
                        <i class="fas fa-users me-2"></i>
                        Mis Estudiantes
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>
                
                <?php if ($courseInfo): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-book me-2"></i>
                                <?php echo htmlspecialchars($courseInfo['nombre']); ?> - 
                                <?php echo htmlspecialchars($courseInfo['grado']); ?> 
                                "<?php echo htmlspecialchars($courseInfo['seccion']); ?>"
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($students)): ?>
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-users fa-3x mb-3"></i>
                                    <p>No hay estudiantes matriculados en este curso</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>DNI</th>
                                                <th>Nombres</th>
                                                <th>Apellidos</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($students as $index => $student): ?>
                                                <tr>
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td><?php echo htmlspecialchars($student['dni']); ?></td>
                                                    <td><?php echo htmlspecialchars($student['nombres']); ?></td>
                                                    <td><?php echo htmlspecialchars($student['apellidos']); ?></td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="grades.php?course=<?php echo $selectedCourse; ?>&student=<?php echo $student['usuario_id']; ?>" 
                                                               class="btn btn-outline-primary" title="Ver Calificaciones">
                                                                <i class="fas fa-star"></i>
                                                            </a>
                                                            <a href="attendance.php?course=<?php echo $selectedCourse; ?>&student=<?php echo $student['usuario_id']; ?>" 
                                                               class="btn btn-outline-success" title="Ver Asistencia">
                                                                <i class="fas fa-calendar-check"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="card-title">Resumen</h6>
                                                <p class="card-text">
                                                    <i class="fas fa-users me-2"></i>
                                                    Total de estudiantes: <strong><?php echo count($students); ?></strong>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="card-title">Acciones</h6>
                                                <div class="d-grid gap-2">
                                                    <a href="attendance.php?course=<?php echo $selectedCourse; ?>" class="btn btn-success">
                                                        <i class="fas fa-calendar-check me-2"></i>
                                                        Pasar Asistencia
                                                    </a>
                                                    <a href="grades.php?course=<?php echo $selectedCourse; ?>" class="btn btn-primary">
                                                        <i class="fas fa-star me-2"></i>
                                                        Calificar Grupo
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Por favor selecciona un curso válido.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>