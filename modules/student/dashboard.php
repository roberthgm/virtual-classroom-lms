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

checkUserRole('ESTUDIANTE');

$pageTitle = 'Dashboard Estudiante - Aula Virtual';

// Obtener datos del estudiante
$user = new User();
$course = new Course();
$grade = new Grade();
$attendance = new Attendance();

$userInfo = $user->getUserById($_SESSION['user_id']);
$myCourses = $course->getCoursesByStudent($_SESSION['user_id']);
$myGrades = $grade->getGradesByStudent($_SESSION['user_id']);
$attendanceStats = $attendance->getAttendanceStats($_SESSION['user_id']);

// Estadísticas rápidas
$totalCourses = count($myCourses);
$averageGrades = $grade->getAverageGrades($_SESSION['user_id']);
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
                        <i class="fas fa-user-graduate me-2"></i>
                        Panel de Estudiante
                    </h2>
                    <div class="text-end">
                        <small class="text-muted">Bienvenido, <?php echo $userInfo['nombres']; ?></small><br>
                        <small class="text-muted"><?php echo date('d/m/Y'); ?></small>
                    </div>
                </div>
                
                <!-- Tarjetas de estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $totalCourses; ?></div>
                            <div class="stats-label">Cursos</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo count($myGrades); ?></div>
                            <div class="stats-label">Calificaciones</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $attendanceStats['asistencias'] ?? 0; ?></div>
                            <div class="stats-label">Asistencias</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $attendanceStats['faltas'] ?? 0; ?></div>
                            <div class="stats-label">Faltas</div>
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
                                                            <small class="text-muted">
                                                                <i class="fas fa-clock me-1"></i>
                                                                <?php echo $courseItem['horas_semanales']; ?> horas semanales
                                                            </small>
                                                        </p>
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <a href="materials.php?course=<?php echo $courseItem['curso_grado_id']; ?>" 
                                                               class="btn btn-outline-primary">
                                                                <i class="fas fa-folder"></i> Materiales
                                                            </a>
                                                            <a href="tasks.php?course=<?php echo $courseItem['curso_grado_id']; ?>" 
                                                               class="btn btn-outline-success">
                                                                <i class="fas fa-tasks"></i> Tareas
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
                    
                    <!-- Promedios y Acciones -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-chart-line me-2"></i>Mis Promedios</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($averageGrades)): ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-chart-line fa-2x mb-3"></i>
                                        <p>No hay calificaciones registradas</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($averageGrades as $avg): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold"><?php echo htmlspecialchars($avg['curso']); ?></span>
                                            <span class="badge bg-primary"><?php echo number_format($avg['promedio'], 1); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Acciones Rápidas -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-bolt me-2"></i>Acciones Rápidas</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="grades.php" class="btn btn-primary">
                                        <i class="fas fa-star me-2"></i>
                                        Ver Mis Notas
                                    </a>
                                    <a href="tasks.php" class="btn btn-success">
                                        <i class="fas fa-tasks me-2"></i>
                                        Mis Tareas
                                    </a>
                                    <a href="materials.php" class="btn btn-info">
                                        <i class="fas fa-folder me-2"></i>
                                        Materiales de Estudio
                                    </a>
                                    <a href="schedule.php" class="btn btn-warning">
                                        <i class="fas fa-calendar me-2"></i>
                                        Mi Horario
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
                                    <strong>Importante:</strong> Revisa tus tareas pendientes.
                                </div>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>Bien:</strong> Mantén tu asistencia al día.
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