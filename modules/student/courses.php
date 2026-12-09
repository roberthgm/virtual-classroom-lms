<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');

$pageTitle = 'Mis Cursos - Estudiante';
$db = DatabaseConnection::getInstance();

// Obtener información del estudiante
$student_info = $db->query("SELECT e.*, s.nombre as seccion_nombre, g.nombre as grado_nombre 
                           FROM estudiantes e 
                           JOIN secciones s ON e.seccion_id = s.seccion_id 
                           JOIN grados g ON s.grado_id = g.grado_id 
                           WHERE e.estudiante_id = ?", [$_SESSION['user_id']])->fetch();

if (!$student_info) {
    header('Location: dashboard.php');
    exit;
}

// Obtener cursos del estudiante con docentes asignados
$courses = $db->query("SELECT c.nombre as curso_nombre, c.descripcion, c.horas_semanales,
                      g.nombre as grado_nombre, s.nombre as seccion_nombre,
                      u.nombres as docente_nombres, u.apellidos as docente_apellidos,
                      u.correo as docente_correo,
                      ad.anio_escolar,
                      cg.curso_grado_id
                      FROM cursosgrados cg
                      JOIN cursos c ON cg.curso_id = c.curso_id
                      JOIN grados g ON cg.grado_id = g.grado_id
                      JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
                      JOIN usuarios u ON ad.docente_id = u.usuario_id
                      JOIN secciones s ON ad.seccion_id = s.seccion_id
                      WHERE g.grado_id = (SELECT grado_id FROM secciones WHERE seccion_id = ?)
                      AND s.seccion_id = ?
                      AND cg.estado = 1 AND ad.estado = 1
                      ORDER BY c.nombre", [$student_info['seccion_id'], $student_info['seccion_id']])->fetchAll();

// Obtener calificaciones del estudiante
$grades = $db->query("SELECT c.nombre as curso_nombre, cal.nota, cal.tipo_evaluacion, cal.fecha_evaluacion
                     FROM calificaciones cal
                     JOIN cursosgrados cg ON cal.curso_grado_id = cg.curso_grado_id
                     JOIN cursos c ON cg.curso_id = c.curso_id
                     WHERE cal.estudiante_id = ?
                     ORDER BY cal.fecha_evaluacion DESC", [$_SESSION['user_id']])->fetchAll();

// Obtener tareas pendientes
$tasks = $db->query("SELECT t.titulo, t.descripcion, t.fecha_entrega, c.nombre as curso_nombre,
                    et.estado as entrega_estado
                    FROM tareas t
                    JOIN cursosgrados cg ON t.curso_grado_id = cg.curso_grado_id
                    JOIN cursos c ON cg.curso_id = c.curso_id
                    JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
                    JOIN secciones s ON ad.seccion_id = s.seccion_id
                    LEFT JOIN entregastareas et ON t.tarea_id = et.tarea_id AND et.estudiante_id = ?
                    WHERE s.seccion_id = ? AND t.estado = 1
                    ORDER BY t.fecha_entrega ASC", [$_SESSION['user_id'], $student_info['seccion_id']])->fetchAll();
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

                <!-- Información del Estudiante -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h5 class="text-primary">Información Académica</h5>
                                <p><strong>Grado:</strong> <?php echo $student_info['grado_nombre']; ?></p>
                                <p><strong>Sección:</strong> <?php echo $student_info['seccion_nombre']; ?></p>
                            </div>
                            <div class="col-md-4">
                                <h5 class="text-primary">Estadísticas</h5>
                                <p><strong>Total Cursos:</strong> <?php echo count($courses); ?></p>
                                <p><strong>Calificaciones:</strong> <?php echo count($grades); ?></p>
                            </div>
                            <div class="col-md-4">
                                <h5 class="text-primary">Tareas</h5>
                                <p><strong>Tareas Asignadas:</strong> <?php echo count($tasks); ?></p>
                                <p><strong>Pendientes:</strong> <?php echo count(array_filter($tasks, function($t) { return empty($t['entrega_estado']); })); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pestañas -->
                <ul class="nav nav-tabs" id="courseTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses" type="button" role="tab">
                            <i class="fas fa-book me-2"></i>Mis Cursos
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="grades-tab" data-bs-toggle="tab" data-bs-target="#grades" type="button" role="tab">
                            <i class="fas fa-star me-2"></i>Calificaciones
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tasks-tab" data-bs-toggle="tab" data-bs-target="#tasks" type="button" role="tab">
                            <i class="fas fa-tasks me-2"></i>Tareas
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="courseTabsContent">
                    <!-- Mis Cursos -->
                    <div class="tab-pane fade show active" id="courses" role="tabpanel">
                        <div class="row mt-3">
                            <?php foreach ($courses as $course): ?>
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="fas fa-book me-2"></i><?php echo $course['curso_nombre']; ?></h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted"><?php echo $course['descripcion']; ?></p>
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted">Horas Semanales:</small>
                                                <br><strong><?php echo $course['horas_semanales']; ?> horas</strong>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Año Escolar:</small>
                                                <br><strong><?php echo $course['anio_escolar']; ?></strong>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-tie me-2 text-primary"></i>
                                            <div>
                                                <strong>Docente:</strong><br>
                                                <small><?php echo $course['docente_nombres'] . ' ' . $course['docente_apellidos']; ?></small><br>
                                                <small class="text-muted"><?php echo $course['docente_correo']; ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="grades.php?course=<?php echo $course['curso_grado_id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-star me-1"></i>Ver Calificaciones
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Calificaciones -->
                    <div class="tab-pane fade" id="grades" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-star me-2"></i>Mis Calificaciones</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Curso</th>
                                                <th>Tipo de Evaluación</th>
                                                <th>Nota</th>
                                                <th>Fecha</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($grades as $grade): ?>
                                            <tr>
                                                <td><?php echo $grade['curso_nombre']; ?></td>
                                                <td><?php echo $grade['tipo_evaluacion']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $grade['nota'] >= 14 ? 'success' : ($grade['nota'] >= 11 ? 'warning' : 'danger'); ?>">
                                                        <?php echo $grade['nota']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('d/m/Y', strtotime($grade['fecha_evaluacion'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tareas -->
                    <div class="tab-pane fade" id="tasks" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-tasks me-2"></i>Mis Tareas</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <?php foreach ($tasks as $task): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="card-title"><?php echo $task['titulo']; ?></h6>
                                                <p class="card-text"><?php echo $task['descripcion']; ?></p>
                                                <p class="text-muted">
                                                    <i class="fas fa-book me-1"></i><?php echo $task['curso_nombre']; ?>
                                                </p>
                                                <p class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    Entrega: <?php echo date('d/m/Y H:i', strtotime($task['fecha_entrega'])); ?>
                                                </p>
                                                <div class="d-flex justify-content-between">
                                                    <span class="badge bg-<?php echo empty($task['entrega_estado']) ? 'warning' : 'success'; ?>">
                                                        <?php echo empty($task['entrega_estado']) ? 'Pendiente' : $task['entrega_estado']; ?>
                                                    </span>
                                                    <?php if (empty($task['entrega_estado'])): ?>
                                                    <button class="btn btn-sm btn-primary">
                                                        <i class="fas fa-upload me-1"></i>Entregar
                                                    </button>
                                                    <?php endif; ?>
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
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>