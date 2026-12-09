<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');

$tarea_id = $_GET['tarea_id'] ?? 0;
if (!$tarea_id) {
    header('Location: my_tasks.php');
    exit;
}

$pageTitle = 'Detalles de Tarea - Estudiante';
$db = DatabaseConnection::getInstance();

// Obtener información del estudiante
$sql = "SELECT e.seccion_id FROM estudiantes e WHERE e.estudiante_id = ?";
$estudianteInfo = $db->query($sql, [$_SESSION['user_id']])->fetch();

// Obtener información de la tarea
$sql = "SELECT t.*, c.nombre as curso_nombre, g.nombre as grado_nombre, s.nombre as seccion_nombre
        FROM tareas t
        JOIN cursosgrados cg ON t.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
        JOIN secciones s ON ad.seccion_id = s.seccion_id
        WHERE t.tarea_id = ? AND ad.seccion_id = ? AND t.estado = 1";

$tarea = $db->query($sql, [$tarea_id, $estudianteInfo['seccion_id']])->fetch();

if (!$tarea) {
    die("Error: Tarea no encontrada o no disponible para usted");
}

// Obtener mi entrega
$sql = "SELECT * FROM entregastareas WHERE tarea_id = ? AND estudiante_id = ?";
$mi_entrega = $db->query($sql, [$tarea_id, $_SESSION['user_id']])->fetch();

// Obtener preguntas y mis respuestas
$preguntas_respuestas = [];
if ($mi_entrega) {
    $sql = "SELECT pt.*, rte.respuesta, rte.puntos_obtenidos, rte.es_correcta
            FROM preguntas_tarea pt
            LEFT JOIN respuestas_tarea_estudiante rte ON pt.pregunta_id = rte.pregunta_id AND rte.entrega_id = ?
            WHERE pt.tarea_id = ?
            ORDER BY pt.orden";
    $preguntas_respuestas = $db->query($sql, [$mi_entrega['entrega_id'], $tarea_id])->fetchAll();
}

// Obtener archivos que subí
$mis_archivos = [];
if ($mi_entrega) {
    $sql = "SELECT * FROM archivos_entrega_estudiante WHERE entrega_id = ? ORDER BY fecha_subida";
    $mis_archivos = $db->query($sql, [$mi_entrega['entrega_id']])->fetchAll();
}

// Obtener archivos de apoyo del docente
$sql = "SELECT * FROM archivos_tarea WHERE tarea_id = ? ORDER BY fecha_subida";
$archivos_apoyo = $db->query($sql, [$tarea_id])->fetchAll();

$fechaVencida = strtotime($tarea['fecha_entrega']) < time();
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
                        <i class="fas fa-eye me-2"></i>
                        Detalles de Tarea
                    </h2>
                    <div class="btn-group">
                        <a href="my_tasks.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Mis Tareas
                        </a>
                        <?php if ($mi_entrega && !$fechaVencida): ?>
                            <a href="submit_task.php?tarea_id=<?php echo $tarea_id; ?>" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Actualizar Entrega
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Información de la tarea -->
                <div class="card mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5><i class="fas fa-info-circle me-2"></i>Información General</h5>
                            <?php
                            $estado = $fechaVencida ? 'VENCIDA' : ($mi_entrega ? 'ENTREGADA' : 'PENDIENTE');
                            $badgeClass = match($estado) {
                                'PENDIENTE' => 'bg-warning',
                                'ENTREGADA' => 'bg-info',
                                'VENCIDA' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?php echo $badgeClass; ?> fs-6"><?php echo $estado; ?></span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h4><?php echo htmlspecialchars($tarea['titulo']); ?></h4>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-book me-1"></i>
                                    <?php echo $tarea['curso_nombre'] . ' - ' . $tarea['grado_nombre'] . ' - ' . $tarea['seccion_nombre']; ?>
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-tag me-1"></i>
                                    <strong>Tipo:</strong> <?php echo $tarea['tipo_evaluacion']; ?>
                                </p>
                                
                                <div class="mb-3">
                                    <h6>Descripción:</h6>
                                    <p><?php echo nl2br(htmlspecialchars($tarea['descripcion'])); ?></p>
                                </div>
                                
                                <?php if ($tarea['instrucciones_especiales']): ?>
                                    <div class="alert alert-info">
                                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Instrucciones Especiales:</h6>
                                        <?php echo nl2br(htmlspecialchars($tarea['instrucciones_especiales'])); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6>Fecha de Entrega</h6>
                                        <p class="<?php echo $fechaVencida ? 'text-danger' : 'text-success'; ?>">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_entrega'])); ?>
                                        </p>
                                        
                                        <hr>
                                        
                                        <h6>Puntaje Máximo</h6>
                                        <p class="text-primary">
                                            <i class="fas fa-star me-1"></i>
                                            <?php echo $tarea['puntaje_maximo']; ?> puntos
                                        </p>
                                        
                                        <?php if ($mi_entrega && $mi_entrega['calificacion']): ?>
                                            <hr>
                                            <h6>Mi Calificación</h6>
                                            <p class="text-success fs-4">
                                                <i class="fas fa-check-circle me-1"></i>
                                                <?php echo $mi_entrega['calificacion']; ?> puntos
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Archivos de apoyo -->
                <?php if (!empty($archivos_apoyo)): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-download me-2"></i>Archivos de Apoyo del Docente</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($archivos_apoyo as $archivo): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card border-info">
                                        <div class="card-body">
                                            <h6><i class="fas fa-file me-2"></i><?php echo htmlspecialchars($archivo['nombre_original']); ?></h6>
                                            <?php if ($archivo['descripcion']): ?>
                                                <p class="text-muted small"><?php echo htmlspecialchars($archivo['descripcion']); ?></p>
                                            <?php endif; ?>
                                            <a href="../../<?php echo $archivo['ruta_archivo']; ?>" target="_blank" 
                                               class="btn btn-outline-info btn-sm">
                                                <i class="fas fa-download me-1"></i>Descargar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Mi entrega -->
                <?php if ($mi_entrega): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-upload me-2"></i>Mi Entrega</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Fecha de entrega:</strong> 
                                   <?php echo date('d/m/Y H:i:s', strtotime($mi_entrega['fecha_entrega'])); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Estado:</strong> 
                                   <span class="badge bg-info"><?php echo $mi_entrega['estado']; ?></span></p>
                            </div>
                        </div>
                        
                        <?php if ($mi_entrega['comentario']): ?>
                            <div class="mb-3">
                                <h6>Mi Comentario:</h6>
                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($mi_entrega['comentario'])); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($mi_entrega['observaciones']): ?>
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-comment me-2"></i>Observaciones del Docente:</h6>
                                <?php echo nl2br(htmlspecialchars($mi_entrega['observaciones'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Mis archivos -->
                <?php if (!empty($mis_archivos)): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-paperclip me-2"></i>Mis Archivos Entregados</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($mis_archivos as $archivo): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card border-success">
                                        <div class="card-body">
                                            <h6>
                                                <?php if ($archivo['es_imagen']): ?>
                                                    <i class="fas fa-image me-2"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-file me-2"></i>
                                                <?php endif; ?>
                                                <?php echo htmlspecialchars($archivo['nombre_original']); ?>
                                            </h6>
                                            <?php if ($archivo['descripcion']): ?>
                                                <p class="text-muted small"><?php echo htmlspecialchars($archivo['descripcion']); ?></p>
                                            <?php endif; ?>
                                            <p class="text-muted small">
                                                Tamaño: <?php echo number_format($archivo['tamano_archivo'] / 1024, 2); ?> KB
                                            </p>
                                            <a href="../../<?php echo $archivo['ruta_archivo']; ?>" target="_blank" 
                                               class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-eye me-1"></i>Ver Archivo
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Mis respuestas -->
                <?php if (!empty($preguntas_respuestas)): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-question-circle me-2"></i>Mis Respuestas</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($preguntas_respuestas as $index => $pr): ?>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6>Pregunta <?php echo $index + 1; ?> (<?php echo $pr['puntos']; ?> puntos)</h6>
                                    <?php if ($pr['respuesta']): ?>
                                        <span class="badge <?php echo $pr['es_correcta'] ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo $pr['puntos_obtenidos']; ?>/<?php echo $pr['puntos']; ?> puntos
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <p class="border-start border-primary ps-3">
                                    <?php echo nl2br(htmlspecialchars($pr['pregunta'])); ?>
                                </p>
                                
                                <?php if ($pr['tipo_pregunta'] == 'opcion_multiple' && $pr['opciones']): ?>
                                    <?php $opciones = json_decode($pr['opciones'], true); ?>
                                    <div class="ms-3 mb-2">
                                        <small class="text-muted">Opciones:</small>
                                        <?php foreach ($opciones as $key => $opcion): ?>
                                            <p class="mb-1">
                                                <?php echo chr(65 + $key) . ') ' . htmlspecialchars($opcion); ?>
                                            </p>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($pr['respuesta']): ?>
                                    <div class="alert alert-light">
                                        <strong>Mi respuesta:</strong> <?php echo htmlspecialchars($pr['respuesta']); ?>
                                        <?php if ($pr['respuesta_correcta'] && $pr['tipo_pregunta'] !== 'respuesta_libre'): ?>
                                            <br><small class="text-muted">
                                                <strong>Respuesta correcta:</strong> <?php echo htmlspecialchars($pr['respuesta_correcta']); ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <small>No respondida</small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php else: ?>
                <!-- No hay entrega -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h5>No has entregado esta tarea</h5>
                        <?php if (!$fechaVencida): ?>
                            <p class="text-muted">Puedes entregar tu tarea hasta el <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_entrega'])); ?></p>
                            <a href="submit_task.php?tarea_id=<?php echo $tarea_id; ?>" class="btn btn-primary">
                                <i class="fas fa-upload me-2"></i>Entregar Tarea
                            </a>
                        <?php else: ?>
                            <p class="text-danger">La fecha límite para entregar esta tarea ha pasado</p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>