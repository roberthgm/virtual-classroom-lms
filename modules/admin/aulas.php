<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

// Verificar sesión y rol de administrador
checkUserRole('ADMINISTRADOR');

$database = new Database();
$db = $database->connect();

// Procesar formulario de creación/edición
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                try {
                    $sql = "INSERT INTO aulas (nombre, tipo, capacidad, descripcion, estado) VALUES (?, ?, ?, ?, 1)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([
                        $_POST['nombre'],
                        $_POST['tipo'],
                        $_POST['capacidad'],
                        $_POST['descripcion']
                    ]);
                    
                    $message = "Aula creada exitosamente";
                    $messageType = "success";
                } catch (Exception $e) {
                    $message = "Error al crear el aula: " . $e->getMessage();
                    $messageType = "error";
                }
                break;
                
            case 'edit':
                try {
                    $sql = "UPDATE aulas SET nombre = ?, tipo = ?, capacidad = ?, descripcion = ? WHERE aula_id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([
                        $_POST['nombre'],
                        $_POST['tipo'],
                        $_POST['capacidad'],
                        $_POST['descripcion'],
                        $_POST['aula_id']
                    ]);
                    
                    $message = "Aula actualizada exitosamente";
                    $messageType = "success";
                } catch (Exception $e) {
                    $message = "Error al actualizar el aula: " . $e->getMessage();
                    $messageType = "error";
                }
                break;
                
            case 'delete':
                try {
                    $sql = "UPDATE aulas SET estado = 0 WHERE aula_id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$_POST['aula_id']]);
                    
                    $message = "Aula eliminada exitosamente";
                    $messageType = "success";
                } catch (Exception $e) {
                    $message = "Error al eliminar el aula: " . $e->getMessage();
                    $messageType = "error";
                }
                break;
        }
    }
}

// Obtener lista de aulas
$sql = "SELECT * FROM aulas WHERE estado = 1 ORDER BY nombre";
$stmt = $db->prepare($sql);
$stmt->execute();
$aulas = $stmt->fetchAll();

// Si es una petición AJAX para obtener datos de un aula
if (isset($_GET['get_aula'])) {
    $sql = "SELECT * FROM aulas WHERE aula_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_GET['get_aula']]);
    $aula = $stmt->fetch();
    header('Content-Type: application/json');
    echo json_encode($aula);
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-primary">
                        <i class="fas fa-door-open me-2"></i>
                        Gestión de Aulas
                    </h2>
                    <div>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#aulaModal">
                            <i class="fas fa-plus me-1"></i>Nueva Aula
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                        </a>
                    </div>
                </div>

                <?php if (isset($message)): ?>
                    <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                        <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>Lista de Aulas
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Tipo</th>
                                        <th>Capacidad</th>
                                        <th>Descripción</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($aulas as $aula): ?>
                                    <tr>
                                        <td><?php echo $aula['aula_id']; ?></td>
                                        <td><?php echo htmlspecialchars($aula['nombre']); ?></td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?php echo ucfirst(str_replace('_', ' ', $aula['tipo'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $aula['capacidad'] ?: 'N/A'; ?></td>
                                        <td><?php echo htmlspecialchars($aula['descripcion']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-btn" 
                                                    data-id="<?php echo $aula['aula_id']; ?>"
                                                    title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger delete-btn ms-1" 
                                                    data-id="<?php echo $aula['aula_id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($aula['nombre']); ?>"
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Modal para crear/editar aula -->
    <div class="modal fade" id="aulaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="aulaModalTitle">Nueva Aula</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="aulaForm" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" id="formAction" value="create">
                        <input type="hidden" name="aula_id" id="aulaId">
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del Aula *</label>
                            <input type="text" class="form-control" name="nombre" id="nombre" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de Aula *</label>
                            <select class="form-select" name="tipo" id="tipo" required>
                                <option value="">Seleccionar tipo</option>
                                <option value="REGULAR">Regular</option>
                                <option value="CONSULTA_PSICOLOGICA">Consulta Psicológica</option>
                                <option value="LABORATORIO">Laboratorio</option>
                                <option value="AUDITORIO">Auditorio</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="capacidad" class="form-label">Capacidad</label>
                            <input type="number" class="form-control" name="capacidad" id="capacidad" min="1" max="200">
                        </div>
                        
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" name="descripcion" id="descripcion" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de confirmación para eliminar -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Está seguro de que desea eliminar el aula <strong id="deleteAulaName"></strong>?</p>
                    <p class="text-muted">Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="aula_id" id="deleteAulaId">
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Función para editar aula
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const aulaId = this.dataset.id;
                
                fetch(`?get_aula=${aulaId}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('aulaModalTitle').textContent = 'Editar Aula';
                        document.getElementById('formAction').value = 'edit';
                        document.getElementById('aulaId').value = data.aula_id;
                        document.getElementById('nombre').value = data.nombre;
                        document.getElementById('tipo').value = data.tipo;
                        document.getElementById('capacidad').value = data.capacidad;
                        document.getElementById('descripcion').value = data.descripcion;
                        
                        new bootstrap.Modal(document.getElementById('aulaModal')).show();
                    });
            });
        });

        // Función para eliminar aula
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const aulaId = this.dataset.id;
                const aulaName = this.dataset.name;
                
                document.getElementById('deleteAulaId').value = aulaId;
                document.getElementById('deleteAulaName').textContent = aulaName;
                
                new bootstrap.Modal(document.getElementById('deleteModal')).show();
            });
        });

        // Limpiar formulario al cerrar modal
        document.getElementById('aulaModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('aulaModalTitle').textContent = 'Nueva Aula';
            document.getElementById('formAction').value = 'create';
            document.getElementById('aulaForm').reset();
            document.getElementById('aulaId').value = '';
        });
    </script>

    <?php include '../../includes/footer.php'; ?>