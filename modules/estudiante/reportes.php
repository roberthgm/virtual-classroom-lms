<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

// Verificar sesión y rol de estudiante
checkUserRole('ESTUDIANTE');

$database = new Database();
$db = $database->connect();

// Obtener información del estudiante
$sql = "SELECT e.estudiante_id FROM estudiantes e WHERE e.estudiante_id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$estudiante = $stmt->fetch();

if (!$estudiante) {
    die("Error: Estudiante no encontrado");
}

// Procesar formulario de nuevo reporte
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create') {
    try {
        $sql = "INSERT INTO reportes (estudiante_id, tipo_reporte, asunto, descripcion, estado, fecha_creacion) 
                VALUES (?, ?, ?, ?, 'PENDIENTE', NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $estudiante['estudiante_id'],
            $_POST['tipo_reporte'],
            $_POST['asunto'],
            $_POST['descripcion']
        ]);
        
        $message = "Reporte enviado exitosamente. El administrador lo revisará pronto.";
        $messageType = "success";
    } catch (Exception $e) {
        $message = "Error al enviar el reporte: " . $e->getMessage();
        $messageType = "error";
    }
}

// Obtener reportes del estudiante
$sql = "SELECT * FROM reportes WHERE estudiante_id = ? ORDER BY fecha_creacion DESC";
$stmt = $db->prepare($sql);
$stmt->execute([$estudiante['estudiante_id']]);
$mis_reportes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Reportes - Aula Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../../includes/student_header.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../../includes/student_sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><i class="fas fa-flag me-2"></i>Mis Reportes y Quejas</h1>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#reporteModal">
                        <i class="fas fa-plus me-1"></i>Nuevo Reporte
                    </button>
                </div>

                <?php if (isset($message)): ?>
                    <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Información sobre reportes -->
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>¿Necesitas reportar algo?</strong> Utiliza este espacio para enviar quejas, sugerencias o reportar problemas. 
                    El administrador revisará tu reporte y te dará una respuesta.
                </div>

                <!-- Lista de mis reportes -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Mis Reportes</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($mis_reportes)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No tienes reportes</h5>
                                <p class="text-muted">Cuando envíes un reporte, aparecerá aquí.</p>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#reporteModal">
                                    <i class="fas fa-plus me-1"></i>Crear mi primer reporte
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Asunto</th>
                                            <th>Estado</th>
                                            <th>Fecha</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($mis_reportes as $reporte): ?>
                                        <tr>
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
                                                <button class="btn btn-sm btn-outline-primary view-reporte-btn" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#viewReporteModal"
                                                        data-id="<?php echo $reporte['reporte_id']; ?>"
                                                        data-tipo="<?php echo $reporte['tipo_reporte']; ?>"
                                                        data-asunto="<?php echo htmlspecialchars($reporte['asunto']); ?>"
                                                        data-descripcion="<?php echo htmlspecialchars($reporte['descripcion']); ?>"
                                                        data-estado="<?php echo $reporte['estado']; ?>"
                                                        data-fecha="<?php echo $reporte['fecha_creacion']; ?>"
                                                        data-respuesta="<?php echo htmlspecialchars($reporte['respuesta_admin'] ?? ''); ?>"
                                                        data-fecha-respuesta="<?php echo $reporte['fecha_respuesta'] ?? ''; ?>">
                                                    <i class="fas fa-eye"></i> Ver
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
            </main>
        </div>
    </div>

    <!-- Modal para crear nuevo reporte -->
    <div class="modal fade" id="reporteModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo Reporte o Queja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">
                        
                        <div class="mb-3">
                            <label for="tipo_reporte" class="form-label">Tipo de Reporte *</label>
                            <select class="form-select" name="tipo_reporte" id="tipo_reporte" required>
                                <option value="">Seleccionar tipo</option>
                                <option value="QUEJA">Queja</option>
                                <option value="SUGERENCIA">Sugerencia</option>
                                <option value="PROBLEMA_TECNICO">Problema Técnico</option>
                                <option value="INFRAESTRUCTURA">Problema de Infraestructura</option>
                                <option value="PERSONAL">Problema con Personal</option>
                                <option value="OTROS">Otros</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="asunto" class="form-label">Asunto *</label>
                            <input type="text" class="form-control" name="asunto" id="asunto" required 
                                   placeholder="Título breve del reporte">
                        </div>
                        
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción Detallada *</label>
                            <textarea class="form-control" name="descripcion" id="descripcion" rows="5" required
                                      placeholder="Describe detalladamente tu reporte o queja..."></textarea>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Importante:</strong> Por favor sé respetuoso y específico en tu reporte. 
                            Esto ayudará al administrador a entender mejor tu situación y dar una respuesta adecuada.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane me-1"></i>Enviar Reporte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para ver detalles del reporte -->
    <div class="modal fade" id="viewReporteModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles del Reporte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Información del Reporte</h6>
                            <p><strong>Tipo:</strong> <span id="view-tipo" class="badge bg-info"></span></p>
                            <p><strong>Estado:</strong> <span id="view-estado" class="badge"></span></p>
                            <p><strong>Fecha de Envío:</strong> <span id="view-fecha"></span></p>
                            <span id="view-fecha-respuesta-container" style="display: none;">
                                <p><strong>Fecha de Respuesta:</strong> <span id="view-fecha-respuesta"></span></p>
                            </span>
                        </div>
                    </div>
                    <hr>
                    <h6>Asunto</h6>
                    <p id="view-asunto"></p>
                    <h6>Descripción</h6>
                    <p id="view-descripcion"></p>
                    <div id="respuesta-container" style="display: none;">
                        <hr>
                        <h6>Respuesta del Administrador</h6>
                        <div class="alert alert-success">
                            <p id="view-respuesta"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para ver detalles del reporte
        document.querySelectorAll('.view-reporte-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const tipo = this.dataset.tipo;
                const asunto = this.dataset.asunto;
                const descripcion = this.dataset.descripcion;
                const estado = this.dataset.estado;
                const fecha = this.dataset.fecha;
                const respuesta = this.dataset.respuesta;
                const fechaRespuesta = this.dataset.fechaRespuesta;
                
                // Llenar los datos
                document.getElementById('view-tipo').textContent = tipo.replace('_', ' ');
                document.getElementById('view-asunto').textContent = asunto;
                document.getElementById('view-descripcion').textContent = descripcion;
                document.getElementById('view-fecha').textContent = new Date(fecha).toLocaleString();
                
                // Estado con color
                const estadoElement = document.getElementById('view-estado');
                estadoElement.textContent = estado.replace('_', ' ');
                estadoElement.className = 'badge ' + {
                    'PENDIENTE': 'bg-warning',
                    'EN_PROCESO': 'bg-primary',
                    'RESUELTO': 'bg-success',
                    'CERRADO': 'bg-secondary'
                }[estado];
                
                // Mostrar respuesta si existe
                if (respuesta && respuesta.trim() !== '') {
                    document.getElementById('view-respuesta').textContent = respuesta;
                    document.getElementById('view-fecha-respuesta').textContent = new Date(fechaRespuesta).toLocaleString();
                    document.getElementById('respuesta-container').style.display = 'block';
                    document.getElementById('view-fecha-respuesta-container').style.display = 'block';
                } else {
                    document.getElementById('respuesta-container').style.display = 'none';
                    document.getElementById('view-fecha-respuesta-container').style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>