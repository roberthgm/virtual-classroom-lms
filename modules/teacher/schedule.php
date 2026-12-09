<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('DOCENTE');
$pageTitle = 'Mi Horario - Docente';

// Obtener horario del docente
try {
    $database = new Database();
    $db = $database->connect();
    
    $horarios_query = "SELECT h.*, c.nombre as curso_nombre, g.nombre as grado_nombre, s.nombre as seccion_nombre, a.nombre as aula_nombre
                      FROM horarios h
                      JOIN cursosgrados cg ON h.curso_grado_id = cg.curso_grado_id
                      JOIN cursos c ON cg.curso_id = c.curso_id
                      JOIN grados g ON cg.grado_id = g.grado_id
                      JOIN secciones s ON h.seccion_id = s.seccion_id
                      LEFT JOIN aulas a ON h.aula_id = a.aula_id
                      WHERE h.docente_id = ? AND h.estado = 1
                      ORDER BY CASE h.dia_semana
                          WHEN 'LUNES' THEN 1
                          WHEN 'MARTES' THEN 2
                          WHEN 'MIERCOLES' THEN 3
                          WHEN 'JUEVES' THEN 4
                          WHEN 'VIERNES' THEN 5
                          ELSE 6
                      END, h.hora_inicio";
    $horarios_stmt = $db->prepare($horarios_query);
    $horarios_stmt->bindParam(1, $_SESSION['user_id']);
    $horarios_stmt->execute();
    $horarios = $horarios_stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $horarios = [];
    $error = "Error al cargar el horario: " . $e->getMessage();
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
                        <i class="fas fa-calendar-week me-2"></i>
                        Mi Horario de Clases
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($horarios)): ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-calendar-week fa-4x text-muted mb-4"></i>
                            <h5 class="text-muted">No tienes horarios asignados</h5>
                            <p class="text-muted">Contacta con el administrador para que configure tu horario de clases.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar me-2"></i>
                                Horario Semanal - Año Escolar <?php echo date('Y'); ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Día</th>
                                            <th>Horario</th>
                                            <th>Curso</th>
                                            <th>Grado - Sección</th>
                                            <th>Aula</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($horarios as $horario): ?>
                                            <tr>
                                                <td>
                                                    <strong class="text-primary">
                                                        <i class="fas fa-calendar-day me-1"></i>
                                                        <?php echo ucfirst(strtolower($horario['dia_semana'])); ?>
                                                    </strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        <?php echo substr($horario['hora_inicio'], 0, 5) . ' - ' . substr($horario['hora_fin'], 0, 5); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <i class="fas fa-book me-1 text-success"></i>
                                                    <?php echo htmlspecialchars($horario['curso_nombre']); ?>
                                                </td>
                                                <td>
                                                    <i class="fas fa-users me-1 text-warning"></i>
                                                    <?php echo htmlspecialchars($horario['grado_nombre']) . ' - ' . htmlspecialchars($horario['seccion_nombre']); ?>
                                                </td>
                                                <td>
                                                    <i class="fas fa-door-open me-1 text-secondary"></i>
                                                    <?php echo $horario['aula_nombre'] ? htmlspecialchars($horario['aula_nombre']) : 'No asignada'; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card border-primary">
                                        <div class="card-body">
                                            <h6 class="card-title text-primary">
                                                <i class="fas fa-info-circle me-2"></i>
                                                Resumen de horarios
                                            </h6>
                                            <ul class="list-unstyled mb-0">
                                                <li><i class="fas fa-clock me-2 text-success"></i>Total de clases: <strong><?php echo count($horarios); ?></strong></li>
                                                <li><i class="fas fa-calendar-week me-2 text-info"></i>Días con clases: 
                                                    <strong>
                                                        <?php 
                                                        $dias_unicos = array_unique(array_column($horarios, 'dia_semana'));
                                                        echo count($dias_unicos); 
                                                        ?>
                                                    </strong>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>