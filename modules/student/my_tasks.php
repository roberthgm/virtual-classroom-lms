<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');

$pageTitle = 'Mis Tareas - Estudiante';
$db = DatabaseConnection::getInstance();

// Obtener información del estudiante
$sql = "SELECT e.seccion_id FROM estudiantes e WHERE e.estudiante_id = ?";
$estudianteInfo = $db->query($sql, [$_SESSION['user_id']])->fetch();

if (!$estudianteInfo) {
    die("Error: No se pudo obtener información del estudiante");
}

// Obtener tareas disponibles para el estudiante
$sql = "SELECT t.*, c.nombre as curso_nombre, g.nombre as grado_nombre, s.nombre as seccion_nombre,
        et.entrega_id, et.fecha_entrega as fecha_mi_entrega, et.calificacion, et.estado as estado_entrega,
        CASE 
            WHEN t.fecha_entrega < NOW() THEN 'VENCIDA'
            WHEN et.entrega_id IS NOT NULL THEN 'ENTREGADA'
            ELSE 'PENDIENTE'
        END as estado_tarea
        FROM tareas t
        JOIN cursosgrados cg ON t.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN grados g ON cg.grado_id = g.grado_id
        JOIN asignaciondocente ad ON cg.curso_grado_id = ad.curso_grado_id
        JOIN secciones s ON ad.seccion_id = s.seccion_id
        LEFT JOIN entregastareas et ON t.tarea_id = et.tarea_id AND et.estudiante_id = ?
        WHERE ad.seccion_id = ? AND t.estado = 1
        ORDER BY t.fecha_entrega DESC";

$tareas = $db->query($sql, [$_SESSION['user_id'], $estudianteInfo['seccion_id']])->fetchAll();

// Contar estadísticas
$stats = [
    'total' => count($tareas),
    'pendientes' => 0,
    'entregadas' => 0,
    'vencidas' => 0,
    'calificadas' => 0
];

foreach ($tareas as $tarea) {
    switch ($tarea['estado_tarea']) {
        case 'PENDIENTE':
            $stats['pendientes']++;
            break;
        case 'ENTREGADA':
            $stats['entregadas']++;
            if ($tarea['calificacion']) {
                $stats['calificadas']++;
            }
            break;
        case 'VENCIDA':
            $stats['vencidas']++;
            break;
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
                        <i class="fas fa-clipboard-list me-2"></i>
                        Mis Tareas
                    </h2>
                    <div class="text-muted">
                        <small>Total: <?php echo $stats['total']; ?> tareas</small>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-center bg-warning text-white">
                            <div class="card-body">
                                <h3><?php echo $stats['pendientes']; ?></h3>
                                <p class="mb-0">Pendientes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-info text-white">
                            <div class="card-body">
                                <h3><?php echo $stats['entregadas']; ?></h3>
                                <p class="mb-0">Entregadas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-danger text-white">
                            <div class="card-body">
                                <h3><?php echo $stats['vencidas']; ?></h3>
                                <p class="mb-0">Vencidas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-success text-white">
                            <div class="card-body">
                                <h3><?php echo $stats['calificadas']; ?></h3>
                                <p class="mb-0">Calificadas</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="btn-group" role="group" id="filtros">
                            <input type="radio" class="btn-check" name="filtro" id="todas" value="todas" checked>
                            <label class="btn btn-outline-primary" for="todas">Todas</label>

                            <input type="radio" class="btn-check" name="filtro" id="pendientes" value="PENDIENTE">
                            <label class="btn btn-outline-warning" for="pendientes">Pendientes</label>

                            <input type="radio" class="btn-check" name="filtro" id="entregadas" value="ENTREGADA">
                            <label class="btn btn-outline-info" for="entregadas">Entregadas</label>

                            <input type="radio" class="btn-check" name="filtro" id="vencidas" value="VENCIDA">
                            <label class="btn btn-outline-danger" for="vencidas">Vencidas</label>
                        </div>
                    </div>
                </div>

                <!-- Lista de tareas -->
                <div class="row" id="tareas-container">
                    <?php if (empty($tareas)): ?>
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <h4>No tienes tareas asignadas</h4>
                                <p class="text-muted">Las tareas aparecerán aquí cuando tus docentes las asignen</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($tareas as $tarea): ?>
                            <div class="col-md-6 mb-4 tarea-item" data-estado="<?php echo $tarea['estado_tarea']; ?>">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><?php echo htmlspecialchars($tarea['titulo']); ?></h6>
                                        <?php
                                        $badgeClass = match($tarea['estado_tarea']) {
                                            'PENDIENTE' => 'bg-warning',
                                            'ENTREGADA' => 'bg-info',
                                            'VENCIDA' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php echo $tarea['estado_tarea']; ?>
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-book me-1"></i>
                                            <?php echo $tarea['curso_nombre'] . ' - ' . $tarea['grado_nombre']; ?>
                                        </p>
                                        
                                        <p class="card-text">
                                            <?php echo nl2br(htmlspecialchars(substr($tarea['descripcion'], 0, 150))); ?>
                                            <?php if (strlen($tarea['descripcion']) > 150) echo '...'; ?>
                                        </p>
                                        
                                        <hr>
                                        
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <small class="text-muted d-block">Entrega hasta:</small>
                                                <small class="<?php echo ($tarea['estado_tarea'] == 'VENCIDA') ? 'text-danger' : 'text-success'; ?>">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_entrega'])); ?>
                                                </small>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">Puntaje:</small>
                                                <small class="text-primary">
                                                    <i class="fas fa-star me-1"></i>
                                                    <?php echo $tarea['puntaje_maximo']; ?> puntos
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <?php if ($tarea['entrega_id']): ?>
                                            <hr>
                                            <div class="text-center">
                                                <small class="text-muted d-block">Mi entrega:</small>
                                                <small class="text-info">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_mi_entrega'])); ?>
                                                </small>
                                                <?php if ($tarea['calificacion']): ?>
                                                    <br>
                                                    <small class="text-success">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        Calificación: <?php echo $tarea['calificacion']; ?> puntos
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-footer">
                                        <?php if ($tarea['estado_tarea'] == 'PENDIENTE'): ?>
                                            <a href="submit_task.php?tarea_id=<?php echo $tarea['tarea_id']; ?>" 
                                               class="btn btn-primary btn-sm w-100">
                                                <i class="fas fa-upload me-2"></i>Entregar Tarea
                                            </a>
                                        <?php elseif ($tarea['estado_tarea'] == 'ENTREGADA'): ?>
                                            <div class="btn-group w-100">
                                                <a href="view_task.php?tarea_id=<?php echo $tarea['tarea_id']; ?>" 
                                                   class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye me-2"></i>Ver Detalles
                                                </a>
                                                <a href="submit_task.php?tarea_id=<?php echo $tarea['tarea_id']; ?>" 
                                                   class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit me-2"></i>Actualizar
                                                </a>
                                            </div>
                                        <?php else: // VENCIDA ?>
                                            <button class="btn btn-secondary btn-sm w-100" disabled>
                                                <i class="fas fa-clock me-2"></i>Vencida
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Filtrar tareas
document.addEventListener('DOMContentLoaded', function() {
    const filtros = document.querySelectorAll('input[name="filtro"]');
    const tareasItems = document.querySelectorAll('.tarea-item');
    
    filtros.forEach(function(filtro) {
        filtro.addEventListener('change', function() {
            const valorFiltro = this.value;
            
            tareasItems.forEach(function(item) {
                if (valorFiltro === 'todas' || item.dataset.estado === valorFiltro) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeIn 0.3s';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});

// Animación CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);
</script>

<?php include '../../includes/footer.php'; ?>