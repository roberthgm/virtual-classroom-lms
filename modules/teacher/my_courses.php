<?php
require_once '../../config/config.php';
require_once '../../classes/Course.php';

// Verificar autenticación y rol
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');

$pageTitle = 'Mis Cursos - Docente';

$course = new Course();
$myCourses = $course->getCoursesByTeacher($_SESSION['user_id']);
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
                        Mis Cursos
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>
                
                <?php if (empty($myCourses)): ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-book fa-4x text-muted mb-4"></i>
                            <h5 class="text-muted">No tienes cursos asignados</h5>
                            <p class="text-muted">Contacta con el administrador para que te asigne cursos.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($myCourses as $courseItem): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-book me-2"></i>
                                            <?php echo htmlspecialchars($courseItem['nombre']); ?>
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-graduation-cap me-1"></i>
                                                <strong>Grado:</strong> <?php echo htmlspecialchars($courseItem['grado']); ?>
                                            </small>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-users me-1"></i>
                                                <strong>Sección:</strong> <?php echo htmlspecialchars($courseItem['seccion']); ?>
                                            </small>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-success">
                                                <i class="fas fa-user-graduate me-1"></i>
                                                <strong>Estudiantes:</strong> 
                                                <?php 
                                                $students = $course->getStudentsByCourse($courseItem['curso_grado_id']);
                                                echo count($students); 
                                                ?>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-light">
                                        <div class="row g-1">
                                            <div class="col-6">
                                                <a href="students.php?course=<?php echo $courseItem['curso_grado_id']; ?>" 
                                                   class="btn btn-outline-info btn-sm w-100" title="Ver Estudiantes">
                                                    <i class="fas fa-users"></i> Estudiantes
                                                </a>
                                            </div>
                                            <div class="col-6">
                                                <a href="grades.php?course=<?php echo $courseItem['curso_grado_id']; ?>" 
                                                   class="btn btn-outline-primary btn-sm w-100" title="Calificar">
                                                    <i class="fas fa-star"></i> Calificar
                                                </a>
                                            </div>
                                        </div>
                                        <div class="row g-1 mt-1">
                                            <div class="col-6">
                                                <a href="attendance.php?course=<?php echo $courseItem['curso_grado_id']; ?>" 
                                                   class="btn btn-outline-success btn-sm w-100" title="Asistencia">
                                                    <i class="fas fa-calendar-check"></i> Asistencia
                                                </a>
                                            </div>
                                            <div class="col-6">
                                                <a href="tasks.php?course=<?php echo $courseItem['curso_grado_id']; ?>" 
                                                   class="btn btn-outline-warning btn-sm w-100" title="Tareas">
                                                    <i class="fas fa-tasks"></i> Tareas
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Resumen -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-chart-bar me-2"></i>
                                        Resumen de mis cursos
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-primary"><?php echo count($myCourses); ?></h4>
                                                <small class="text-muted">Cursos Totales</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-success">
                                                    <?php
                                                    $totalStudents = 0;
                                                    foreach ($myCourses as $courseItem) {
                                                        $students = $course->getStudentsByCourse($courseItem['curso_grado_id']);
                                                        $totalStudents += count($students);
                                                    }
                                                    echo $totalStudents;
                                                    ?>
                                                </h4>
                                                <small class="text-muted">Estudiantes Totales</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-info">
                                                    <?php
                                                    $uniqueGrades = [];
                                                    foreach ($myCourses as $courseItem) {
                                                        $uniqueGrades[$courseItem['grado']] = true;
                                                    }
                                                    echo count($uniqueGrades);
                                                    ?>
                                                </h4>
                                                <small class="text-muted">Grados</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-warning">
                                                    <?php
                                                    $uniqueSections = [];
                                                    foreach ($myCourses as $courseItem) {
                                                        $uniqueSections[$courseItem['grado'] . '-' . $courseItem['seccion']] = true;
                                                    }
                                                    echo count($uniqueSections);
                                                    ?>
                                                </h4>
                                                <small class="text-muted">Secciones</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>