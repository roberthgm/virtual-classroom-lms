<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$userRole = $_SESSION['user_role'];
?>

<div class="sidebar">
    <h6 class="sidebar-title">
        <i class="fas fa-bars me-2"></i>Menú Principal
    </h6>
    
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="<?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-home me-2"></i>Dashboard
            </a>
        </li>
        
        <?php if (strtoupper($userRole) == 'ADMINISTRADOR'): ?>
            <li>
                <a href="users.php" class="<?php echo ($currentPage == 'users.php') ? 'active' : ''; ?>">
                    <i class="fas fa-users me-2"></i>Gestión de Usuarios
                </a>
            </li>
            <li>
                <a href="courses.php" class="<?php echo ($currentPage == 'courses.php') ? 'active' : ''; ?>">
                    <i class="fas fa-book me-2"></i>Gestión de Cursos
                </a>
            </li>
            <li>
                <a href="schedules.php" class="<?php echo ($currentPage == 'schedules.php') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-alt me-2"></i>Gestión de Horarios
                </a>
            </li>
            <li>
                <a href="dynamic_schedules.php" class="<?php echo ($currentPage == 'dynamic_schedules.php') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-plus me-2"></i>Horarios Dinámicos
                </a>
            </li>
            <li>
                <a href="sections.php" class="<?php echo ($currentPage == 'sections.php') ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group me-2"></i>Secciones y Grados
                </a>
            </li>
            <li>
                <a href="aulas.php" class="<?php echo ($currentPage == 'aulas.php') ? 'active' : ''; ?>">
                    <i class="fas fa-door-open me-2"></i>Gestión de Aulas
                </a>
            </li>
            <li>
                <a href="reportes.php" class="<?php echo ($currentPage == 'reportes.php') ? 'active' : ''; ?>">
                    <i class="fas fa-flag me-2"></i>Reportes y Quejas
                </a>
            </li>
            <li>
                <a href="reports.php" class="<?php echo ($currentPage == 'reports.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar me-2"></i>Reportes Académicos
                </a>
            </li>
        <?php elseif (strtoupper($userRole) == 'DOCENTE'): ?>
            <li>
                <a href="my_courses.php" class="<?php echo ($currentPage == 'my_courses.php') ? 'active' : ''; ?>">
                    <i class="fas fa-book me-2"></i>Mis Cursos
                </a>
            </li>
            <li>
                <a href="my_courses.php" class="<?php echo ($currentPage == 'students.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user-graduate me-2"></i>Estudiantes
                </a>
            </li>
            <li>
                <a href="grades.php" class="<?php echo ($currentPage == 'grades.php') ? 'active' : ''; ?>">
                    <i class="fas fa-star me-2"></i>Calificaciones
                </a>
            </li>
            <li>
                <a href="attendance.php" class="<?php echo ($currentPage == 'attendance.php') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check me-2"></i>Control de Asistencia
                </a>
            </li>
            <li>
                <a href="attendance.php" class="<?php echo ($currentPage == 'attendance.php') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check me-2"></i>Asistencia
                </a>
            </li>
            <li>
                <a href="tasks.php" class="<?php echo ($currentPage == 'tasks.php' || $currentPage == 'task_submissions.php') ? 'active' : ''; ?>">
                    <i class="fas fa-tasks me-2"></i>Gestión de Tareas
                </a>
            </li>
            <li>
                <a href="materials.php" class="<?php echo ($currentPage == 'materials.php') ? 'active' : ''; ?>">
                    <i class="fas fa-folder me-2"></i>Materiales
                </a>
            </li>
            <li>
                <a href="schedule.php" class="<?php echo ($currentPage == 'schedule.php') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-week me-2"></i>Mi Horario
                </a>
            </li>
        <?php elseif (strtoupper($userRole) == 'ESTUDIANTE'): ?>
            <li>
                <a href="courses.php" class="<?php echo ($currentPage == 'courses.php') ? 'active' : ''; ?>">
                    <i class="fas fa-book me-2"></i>Mis Cursos
                </a>
            </li>
            <li>
                <a href="grades.php" class="<?php echo ($currentPage == 'grades.php') ? 'active' : ''; ?>">
                    <i class="fas fa-star me-2"></i>Mis Notas
                </a>
            </li>
            <li>
                <a href="tasks.php" class="<?php echo ($currentPage == 'tasks.php') ? 'active' : ''; ?>">
                    <i class="fas fa-tasks me-2"></i>Mis Tareas
                </a>
            </li>
            <li>
                <a href="materials.php" class="<?php echo ($currentPage == 'materials.php') ? 'active' : ''; ?>">
                    <i class="fas fa-folder me-2"></i>Materiales
                </a>
            </li>
            <li>
                <a href="schedule.php" class="<?php echo ($currentPage == 'schedule.php') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-week me-2"></i>Mi Horario
                </a>
            </li>
            <li>
                <a href="attendance.php" class="<?php echo ($currentPage == 'attendance.php') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check me-2"></i>Mi Asistencia
                </a>
            </li>
            <li>
                <a href="reportes.php" class="<?php echo ($currentPage == 'reportes.php') ? 'active' : ''; ?>">
                    <i class="fas fa-flag me-2"></i>Mis Reportes
                </a>
            </li>
        <?php elseif (strtoupper($userRole) == 'PSICÓLOGO'): ?>
            <li>
                <a href="sessions.php" class="<?php echo ($currentPage == 'sessions.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user-md me-2"></i>Sesiones
                </a>
            </li>
            <li>
                <a href="schedule.php" class="<?php echo ($currentPage == 'schedule.php') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar me-2"></i>Horarios
                </a>
            </li>
            <li>
                <a href="reports.php" class="<?php echo ($currentPage == 'reports.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar me-2"></i>Reportes
                </a>
            </li>
        <?php endif; ?>
    </ul>
</div>