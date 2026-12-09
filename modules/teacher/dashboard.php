<?php
require_once '../../config/config.php';
require_once '../../classes/User.php';
require_once '../../classes/Course.php';
require_once '../../classes/Grade.php';
require_once '../../classes/Attendance.php';

// Verificar autenticación y rol
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');

$pageTitle = 'Dashboard Docente - Aula Virtual';

// Obtener datos del docente
$user = new User();
$course = new Course();
$grade = new Grade();
$attendance = new Attendance();

$userInfo = $user->getUserById($_SESSION['user_id']);
$myCourses = $course->getCoursesByTeacher($_SESSION['user_id']);

// Estadísticas rápidas
$totalCourses = count($myCourses);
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
                        <i class="fas fa-chalkboard-teacher me-2"></i>
                        Panel de Docente
                    </h2>
                    <div class="text-end">
                        <small class="text-muted">Bienvenido, <?php echo $userInfo['nombres']; ?></small><br>
                        <small class="text-muted"><?php echo date('d/m/Y'); ?></small>
                    </div>
                </div>
                
                <!-- Tarjetas de estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $totalCourses; ?></div>
                            <div class="stats-label">Cursos Asignados</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="stats-number">
                                <?php
                                $totalStudents = 0;
                                foreach ($myCourses as $courseItem) {
                                    $students = $course->getStudentsByCourse($courseItem['curso_grado_id']);
                                    $totalStudents += count($students);
                                }
                                echo $totalStudents;
                                ?>
                            </div>
                            <div class="stats-label">Estudiantes</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo date('W'); ?></div>
                            <div class="stats-label">Semana Actual</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Mis Cursos -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-book me-2"></i>Mis Cursos</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($myCourses)): ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-book fa-3x mb-3"></i>
                                        <p>No tienes cursos asignados</p>
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($myCourses as $courseItem): ?>
                                            <div class="col-md-6 mb-3">
                                                <div class="card border-primary">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-primary">
                                                            <i class="fas fa-book me-2"></i>
                                                            <?php echo htmlspecialchars($courseItem['nombre']); ?>
                                                        </h6>
                                                        <p class="card-text">
                                                            <small class="text-muted">
                                                                <i class="fas fa-graduation-cap me-1"></i>
                                                                <?php echo htmlspecialchars($courseItem['grado']); ?> - 
                                                                Sección <?php echo htmlspecialchars($courseItem['seccion']); ?>
                                                            </small>
                                                        </p>
                                                        <p class="card-text">
                                                            <small class="text-success">
                                                                <i class="fas fa-user-graduate me-1"></i>
                                                                <?php 
                                                                $students = $course->getStudentsByCourse($courseItem['curso_grado_id']);
                                                                echo count($students); 
                                                                ?> estudiantes
                                                            </small>
                                                        </p>
                                                        <div class="d-flex gap-1">
                                                            <a href="grades.php?course=<?php echo $courseItem['curso_grado_id']; ?>" 
                                                               class="btn btn-outline-primary btn-sm">
                                                                <i class="fas fa-star"></i> Calificar
                                                            </a>
                                                            <a href="attendance.php?course=<?php echo $courseItem['curso_grado_id']; ?>" 
                                                               class="btn btn-outline-success btn-sm">
                                                                <i class="fas fa-calendar-check"></i> Asistencia
                                                            </a>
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
                    
                    <!-- Acciones Rápidas -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-bolt me-2"></i>Acciones Rápidas</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="attendance.php" class="btn btn-primary">
                                        <i class="fas fa-calendar-check me-2"></i>
                                        Registrar Asistencia
                                    </a>
                                    <a href="grades.php" class="btn btn-success">
                                        <i class="fas fa-star me-2"></i>
                                        Calificar Estudiantes
                                    </a>
                                    <a href="tasks.php" class="btn btn-warning">
                                        <i class="fas fa-tasks me-2"></i>
                                        Gestionar Tareas
                                    </a>
                                    <a href="materials.php" class="btn btn-info">
                                        <i class="fas fa-folder me-2"></i>
                                        Subir Materiales
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Recordatorios -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-bell me-2"></i>Recordatorios</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Importante:</strong> Recuerda registrar la asistencia diariamente.
                                </div>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Pendiente:</strong> Revisar tareas entregadas.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>