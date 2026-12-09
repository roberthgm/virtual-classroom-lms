<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

// Verificar sesión y rol de administrador
checkUserRole('ADMINISTRADOR');

$database = new Database();
$db = $database->connect();

// Procesar acciones de reportes
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_status':
                try {
                    $sql = "UPDATE reportes SET estado = ?, respuesta_admin = ?, fecha_respuesta = NOW() WHERE reporte_id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([
                        $_POST['nuevo_estado'],
                        $_POST['respuesta'],
                        $_POST['reporte_id']
                    ]);
                    
                    $message = "Reporte actualizado exitosamente";
                    $messageType = "success";
                } catch (Exception $e) {
                    $message = "Error al actualizar el reporte: " . $e->getMessage();
                    $messageType = "error";
                }
                break;
        }
    }
}

// Obtener filtros
$filtro_estado = $_GET['estado'] ?? '';
$filtro_tipo = $_GET['tipo'] ?? '';
$filtro_fecha = $_GET['fecha'] ?? '';

// Construir consulta con filtros
$where_conditions = [];
$params = [];

if (!empty($filtro_estado)) {
    $where_conditions[] = "r.estado = ?";
    $params[] = $filtro_estado;
}

if (!empty($filtro_tipo)) {
    $where_conditions[] = "r.tipo_reporte = ?";
    $params[] = $filtro_tipo;
}

if (!empty($filtro_fecha)) {
    $where_conditions[] = "DATE(r.fecha_creacion) = ?";
    $params[] = $filtro_fecha;
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Obtener reportes con información del estudiante
$sql = "SELECT r.*, 
               u.nombres, u.apellidos, u.dni,
               s.nombre as seccion_nombre,
               g.nombre as grado_nombre
        FROM reportes r
        INNER JOIN estudiantes e ON r.estudiante_id = e.estudiante_id
        INNER JOIN usuarios u ON e.estudiante_id = u.usuario_id
        LEFT JOIN secciones s ON e.seccion_id = s.seccion_id
        LEFT JOIN grados g ON s.grado_id = g.grado_id
        $where_clause
        ORDER BY r.fecha_creacion DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$reportes = $stmt->fetchAll();

// Obtener estadísticas
$sql_stats = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN estado = 'PENDIENTE' THEN 1 ELSE 0 END) as pendientes,
                SUM(CASE WHEN estado = 'EN_PROCESO' THEN 1 ELSE 0 END) as en_proceso,
                SUM(CASE WHEN estado = 'RESUELTO' THEN 1 ELSE 0 END) as resueltos,
                SUM(CASE WHEN estado = 'CERRADO' THEN 1 ELSE 0 END) as cerrados
              FROM reportes";
$stmt_stats = $db->prepare($sql_stats);
$stmt_stats->execute();
$stats = $stmt_stats->fetch();

// Si es una petición AJAX para obtener datos de un reporte
if (isset($_GET['get_reporte'])) {
    $sql = "SELECT r.*, u.nombres, u.apellidos 
            FROM reportes r
            INNER JOIN estudiantes e ON r.estudiante_id = e.estudiante_id
            INNER JOIN usuarios u ON e.estudiante_id = u.usuario_id
            WHERE r.reporte_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_GET['get_reporte']]);
    $reporte = $stmt->fetch();
    header('Content-Type: application/json');
    echo json_encode($reporte);
    exit;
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
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="fas fa-flag me-2"></i>Gestión de Reportes</h1>
                </div>

                <?php if (isset($message)): ?>
                    <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-center bg-info text-white">
                            <div class="card-body">
                                <i class="fas fa-list fa-2x mb-2"></i>
                                <h4><?php echo $stats['total']; ?></h4>
                                <p>Total Reportes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-warning text-white">
                            <div class="card-body">
                                <i class="fas fa-clock fa-2x mb-2"></i>
                                <h4><?php echo $stats['pendientes']; ?></h4>
                                <p>Pendientes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-primary text-white">
                            <div class="card-body">
                                <i class="fas fa-cogs fa-2x mb-2"></i>
                                <h4><?php echo $stats['en_proceso']; ?></h4>
                                <p>En Proceso</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-success text-white">
                            <div class="card-body">
                                <i class="fas fa-check fa-2x mb-2"></i>
                                <h4><?php echo $stats['resueltos']; ?></h4>
                                <p>Resueltos</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Filtros</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label for="estado" class="form-label">Estado</label>
                                <select name="estado" id="estado" class="form-select">
                                    <option value="">Todos los estados</option>
                                    <option value="PENDIENTE" <?php echo $filtro_estado === 'PENDIENTE' ? 'selected' : ''; ?>>Pendiente</option>
                                    <option value="EN_PROCESO" <?php echo $filtro_estado === 'EN_PROCESO' ? 'selected' : ''; ?>>En Proceso</option>
                                    <option value="RESUELTO" <?php echo $filtro_estado === 'RESUELTO' ? 'selected' : ''; ?>>Resuelto</option>
                                    <option value="CERRADO" <?php echo $filtro_estado === 'CERRADO' ? 'selected' : ''; ?>>Cerrado</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="tipo" class="form-label">Tipo</label>
                                <select name="tipo" id="tipo" class="form-select">
                                    <option value="">Todos los tipos</option>
                                    <option value="QUEJA" <?php echo $filtro_tipo === 'QUEJA' ? 'selected' : ''; ?>>Queja</option>
                                    <option value="SUGERENCIA" <?php echo $filtro_tipo === 'SUGERENCIA' ? 'selected' : ''; ?>>Sugerencia</option>
                                    <option value="PROBLEMA_TECNICO" <?php echo $filtro_tipo === 'PROBLEMA_TECNICO' ? 'selected' : ''; ?>>Problema Técnico</option>
                                    <option value="INFRAESTRUCTURA" <?php echo $filtro_tipo === 'INFRAESTRUCTURA' ? 'selected' : ''; ?>>Infraestructura</option>
                                    <option value="PERSONAL" <?php echo $filtro_tipo === 'PERSONAL' ? 'selected' : ''; ?>>Personal</option>
                                    <option value="OTROS" <?php echo $filtro_tipo === 'OTROS' ? 'selected' : ''; ?>>Otros</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="date" name="fecha" id="fecha" class="form-control" value="<?php echo $filtro_fecha; ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-1"></i>Filtrar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Lista de reportes -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Lista de Reportes</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Estudiante</th>
                                        <th>Tipo</th>
                                        <th>Asunto</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportes as $reporte): ?>
                                    <tr>
                                        <td><?php echo $reporte['reporte_id']; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($reporte['nombres'] . ' ' . $reporte['apellidos']); ?></strong><br>
                                            <small class="text-muted">
                                                <?php echo $reporte['grado_nombre'] ?? 'Sin grado'; ?> - <?php echo $reporte['seccion_nombre'] ?? 'Sin sección'; ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo ucfirst(str_replace('_', ' ', $reporte['tipo_reporte'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($reporte['asunto']); ?></td>
                                        <td>
                                            <?php
                                            $badge_class = match($reporte['estado']) {
                                                'PENDIENTE' => 'bg-warning',
                                                'EN_PROCESO' => 'bg-primary',
                                                'RESUELTO' => 'bg-success',
                                                'CERRADO' => 'bg-secondary',
                                                default => 'bg-secondary'
                                            };
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $reporte['estado'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($reporte['fecha_creacion'])); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary view-btn" 
                                                    data-id="<?php echo $reporte['reporte_id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-success respond-btn" 
                                                    data-id="<?php echo $reporte['reporte_id']; ?>">
                                                <i class="fas fa-reply"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal para ver reporte -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle del Reporte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="reporteDetails">
                    <!-- Se llenará dinámicamente -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para responder reporte -->
    <div class="modal fade" id="responseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Responder Reporte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="reporte_id" id="responseReporteId">
                        
                        <div class="mb-3">
                            <label for="nuevo_estado" class="form-label">Nuevo Estado *</label>
                            <select class="form-select" name="nuevo_estado" id="nuevo_estado" required>
                                <option value="EN_PROCESO">En Proceso</option>
                                <option value="RESUELTO">Resuelto</option>
                                <option value="CERRADO">Cerrado</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="respuesta" class="form-label">Respuesta del Administrador *</label>
                            <textarea class="form-control" name="respuesta" id="respuesta" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Enviar Respuesta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para ver detalles del reporte
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const reporteId = this.dataset.id;
                
                fetch(`?get_reporte=${reporteId}`)
                    .then(response => response.json())
                    .then(data => {
                        const estadoBadge = {
                            'PENDIENTE': 'bg-warning',
                            'EN_PROCESO': 'bg-primary', 
                            'RESUELTO': 'bg-success',
                            'CERRADO': 'bg-secondary'
                        };
                        
                        document.getElementById('reporteDetails').innerHTML = `
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Información del Estudiante</h6>
                                    <p><strong>Nombre:</strong> ${data.nombres} ${data.apellidos}</p>
                                    <p><strong>Tipo:</strong> <span class="badge bg-info">${data.tipo_reporte.replace('_', ' ')}</span></p>
                                    <p><strong>Estado:</strong> <span class="badge ${estadoBadge[data.estado]}">${data.estado.replace('_', ' ')}</span></p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Fechas</h6>
                                    <p><strong>Creado:</strong> ${new Date(data.fecha_creacion).toLocaleString()}</p>
                                    ${data.fecha_respuesta ? `<p><strong>Respondido:</strong> ${new Date(data.fecha_respuesta).toLocaleString()}</p>` : ''}
                                </div>
                            </div>
                            <hr>
                            <h6>Asunto</h6>
                            <p>${data.asunto}</p>
                            <h6>Descripción</h6>
                            <p>${data.descripcion}</p>
                            ${data.respuesta_admin ? `
                                <hr>
                                <h6>Respuesta del Administrador</h6>
                                <p>${data.respuesta_admin}</p>
                            ` : ''}
                        `;
                        
                        new bootstrap.Modal(document.getElementById('viewModal')).show();
                    });
            });
        });

        // Función para responder reporte
        document.querySelectorAll('.respond-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const reporteId = this.dataset.id;
                document.getElementById('responseReporteId').value = reporteId;
                new bootstrap.Modal(document.getElementById('responseModal')).show();
            });
        });
    </script>
</body>
</html>