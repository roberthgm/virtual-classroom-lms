<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ADMINISTRADOR');

$pageTitle = 'Secciones y Grados - Administrador';
$db = DatabaseConnection::getInstance();

$success = '';
$error = '';

// Procesar formularios
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_grade':
                $nombre = trim($_POST['nombre']);
                $nivel_educativo = trim($_POST['nivel_educativo']);
                
                try {
                    $sql = "INSERT INTO grados (nombre, nivel_educativo, estado) VALUES (?, ?, 1)";
                    $db->query($sql, [$nombre, $nivel_educativo]);
                    $success = "Grado agregado exitosamente";
                } catch (Exception $e) {
                    $error = "Error al agregar grado: " . $e->getMessage();
                }
                break;
                
            case 'add_section':
                $grado_id = $_POST['grado_id'];
                $nombre = trim($_POST['nombre']);
                $capacidad = $_POST['capacidad'];
                
                try {
                    $sql = "INSERT INTO secciones (grado_id, nombre, capacidad, estado) VALUES (?, ?, ?, 1)";
                    $db->query($sql, [$grado_id, $nombre, $capacidad]);
                    $success = "Sección agregada exitosamente";
                } catch (Exception $e) {
                    $error = "Error al agregar sección: " . $e->getMessage();
                }
                break;
                
            case 'update_section':
                $seccion_id = $_POST['seccion_id'];
                $capacidad = $_POST['capacidad'];
                
                try {
                    $sql = "UPDATE secciones SET capacidad = ? WHERE seccion_id = ?";
                    $db->query($sql, [$capacidad, $seccion_id]);
                    $success = "Sección actualizada exitosamente";
                } catch (Exception $e) {
                    $error = "Error al actualizar sección: " . $e->getMessage();
                }
                break;
        }
    }
}

// Obtener datos
$grados = $db->query("SELECT * FROM grados WHERE estado = 1 ORDER BY grado_id")->fetchAll();
$secciones = $db->query("SELECT s.*, g.nombre as grado_nombre, 
                        COUNT(e.estudiante_id) as estudiantes_count
                        FROM secciones s 
                        JOIN grados g ON s.grado_id = g.grado_id 
                        LEFT JOIN estudiantes e ON s.seccion_id = e.seccion_id
                        WHERE s.estado = 1 
                        GROUP BY s.seccion_id
                        ORDER BY g.grado_id, s.nombre")->fetchAll();

// Estadísticas
$total_grados = count($grados);
$total_secciones = count($secciones);
$total_estudiantes = $db->query("SELECT COUNT(*) as total FROM estudiantes WHERE estado = 1")->fetch()['total'];
$capacidad_total = $db->query("SELECT SUM(capacidad) as total FROM secciones WHERE estado = 1")->fetch()['total'];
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
                        <i class="fas fa-layer-group me-2"></i>
                        Secciones y Grados
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-primary"><?php echo $total_grados; ?></h3>
                                <p class="text-muted">Grados</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-success"><?php echo $total_secciones; ?></h3>
                                <p class="text-muted">Secciones</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-info"><?php echo $total_estudiantes; ?></h3>
                                <p class="text-muted">Estudiantes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 class="text-warning"><?php echo $capacidad_total; ?></h3>
                                <p class="text-muted">Capacidad Total</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pestañas -->
                <ul class="nav nav-tabs" id="sectionTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="sections-tab" data-bs-toggle="tab" data-bs-target="#sections" type="button" role="tab">
                            <i class="fas fa-layer-group me-2"></i>Secciones
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="grades-tab" data-bs-toggle="tab" data-bs-target="#grades" type="button" role="tab">
                            <i class="fas fa-graduation-cap me-2"></i>Grados
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="add-section-tab" data-bs-toggle="tab" data-bs-target="#add-section" type="button" role="tab">
                            <i class="fas fa-plus me-2"></i>Agregar Sección
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="add-grade-tab" data-bs-toggle="tab" data-bs-target="#add-grade" type="button" role="tab">
                            <i class="fas fa-plus me-2"></i>Agregar Grado
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="sectionTabsContent">
                    <!-- Lista de Secciones -->
                    <div class="tab-pane fade show active" id="sections" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-layer-group me-2"></i>Lista de Secciones</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Grado</th>
                                                <th>Sección</th>
                                                <th>Capacidad</th>
                                                <th>Estudiantes</th>
                                                <th>Disponible</th>
                                                <th>Porcentaje</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($secciones as $seccion): 
                                                $porcentaje = ($seccion['estudiantes_count'] / $seccion['capacidad']) * 100;
                                                $disponible = $seccion['capacidad'] - $seccion['estudiantes_count'];
                                            ?>
                                            <tr>
                                                <td><?php echo $seccion['grado_nombre']; ?></td>
                                                <td><span class="badge bg-primary"><?php echo $seccion['nombre']; ?></span></td>
                                                <td><?php echo $seccion['capacidad']; ?></td>
                                                <td><?php echo $seccion['estudiantes_count']; ?></td>
                                                <td><?php echo $disponible; ?></td>
                                                <td>
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar bg-<?php echo $porcentaje >= 90 ? 'danger' : ($porcentaje >= 75 ? 'warning' : 'success'); ?>" 
                                                             role="progressbar" style="width: <?php echo $porcentaje; ?>%;">
                                                            <?php echo round($porcentaje, 1); ?>%
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" 
                                                            onclick="editSection(<?php echo $seccion['seccion_id']; ?>, '<?php echo $seccion['nombre']; ?>', <?php echo $seccion['capacidad']; ?>)">
                                                        <i class="fas fa-edit"></i>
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

                    <!-- Lista de Grados -->
                    <div class="tab-pane fade" id="grades" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-graduation-cap me-2"></i>Lista de Grados</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Nivel Educativo</th>
                                                <th>Secciones</th>
                                                <th>Estudiantes</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($grados as $grado): 
                                                $secciones_count = 0;
                                                $estudiantes_count = 0;
                                                foreach ($secciones as $seccion) {
                                                    if ($seccion['grado_id'] == $grado['grado_id']) {
                                                        $secciones_count++;
                                                        $estudiantes_count += $seccion['estudiantes_count'];
                                                    }
                                                }
                                            ?>
                                            <tr>
                                                <td><strong><?php echo $grado['nombre']; ?></strong></td>
                                                <td><?php echo $grado['nivel_educativo']; ?></td>
                                                <td><?php echo $secciones_count; ?></td>
                                                <td><?php echo $estudiantes_count; ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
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

                    <!-- Agregar Sección -->
                    <div class="tab-pane fade" id="add-section" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-plus me-2"></i>Agregar Nueva Sección</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="add_section">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Grado</label>
                                                <select class="form-control" name="grado_id" required>
                                                    <option value="">Seleccionar grado</option>
                                                    <?php foreach ($grados as $grado): ?>
                                                    <option value="<?php echo $grado['grado_id']; ?>">
                                                        <?php echo $grado['nombre'] . ' - ' . $grado['nivel_educativo']; ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nombre de la Sección</label>
                                                <input type="text" class="form-control" name="nombre" required maxlength="10" placeholder="Ej: A, B, C">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Capacidad</label>
                                                <input type="number" class="form-control" name="capacidad" required min="1" max="50" value="30">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Agregar Sección
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Agregar Grado -->
                    <div class="tab-pane fade" id="add-grade" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-plus me-2"></i>Agregar Nuevo Grado</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="add_grade">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nombre del Grado</label>
                                                <input type="text" class="form-control" name="nombre" required placeholder="Ej: Sexto">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nivel Educativo</label>
                                                <select class="form-control" name="nivel_educativo" required>
                                                    <option value="">Seleccionar nivel</option>
                                                    <option value="Primaria">Primaria</option>
                                                    <option value="Secundaria">Secundaria</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Agregar Grado
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para editar sección -->
<div class="modal fade" id="editSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Sección</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_section">
                    <input type="hidden" name="seccion_id" id="edit_seccion_id">
                    <div class="mb-3">
                        <label class="form-label">Nombre de la Sección</label>
                        <input type="text" class="form-control" id="edit_nombre" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacidad</label>
                        <input type="number" class="form-control" name="capacidad" id="edit_capacidad" required min="1" max="50">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editSection(id, nombre, capacidad) {
    document.getElementById('edit_seccion_id').value = id;
    document.getElementById('edit_nombre').value = nombre;
    document.getElementById('edit_capacidad').value = capacidad;
    
    var modal = new bootstrap.Modal(document.getElementById('editSectionModal'));
    modal.show();
}
</script>

<?php include '../../includes/footer.php'; ?>