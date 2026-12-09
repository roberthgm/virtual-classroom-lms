<?php
require_once '../../config/config.php';
require_once '../../classes/User.php';
require_once '../../classes/Course.php';
require_once '../../classes/Database.php';

// Verificar autenticación y rol
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ADMINISTRADOR');

$pageTitle = 'Dashboard Administrador - Aula Virtual';

// Obtener estadísticas generales
$db = DatabaseConnection::getInstance();

// Contar usuarios por rol
$rolesStats = $db->query("SELECT r.nombre, COUNT(u.usuario_id) as total 
                          FROM roles r 
                          LEFT JOIN usuarios u ON r.rol_id = u.rol_id AND u.estado = 1 
                          GROUP BY r.rol_id, r.nombre")->fetchAll();

// Contar cursos activos
$coursesCount = $db->query("SELECT COUNT(*) as total FROM cursos WHERE estado = 1")->fetch();

// Contar estudiantes activos
$studentsCount = $db->query("SELECT COUNT(*) as total FROM estudiantes WHERE estado = 1")->fetch();

// Contar docentes activos
$teachersCount = $db->query("SELECT COUNT(*) as total FROM docentes WHERE estado = 1")->fetch();

// Actividad reciente
$recenLogs = $db->query("SELECT l.*, u.nombres, u.apellidos 
                         FROM logs l 
                         LEFT JOIN usuarios u ON l.usuario_id = u.usuario_id 
                         ORDER BY l.fecha_registro DESC 
                         LIMIT 5")->fetchAll();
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
                        <i class="fas fa-cog me-2"></i>
                        Panel de Administración
                    </h2>
                    <div class="text-end">
                        <small class="text-muted">Bienvenido, <?php echo $_SESSION['user_name']; ?></small><br>
                        <small class="text-muted"><?php echo date('d/m/Y'); ?></small>
                    </div>
                </div>
                
                <!-- Tarjetas de estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $studentsCount['total']; ?></div>
                            <div class="stats-label">Estudiantes</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $teachersCount['total']; ?></div>
                            <div class="stats-label">Docentes</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number"><?php echo $coursesCount['total']; ?></div>
                            <div class="stats-label">Cursos</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="stats-number">
                                <?php 
                                $totalUsers = 0;
                                foreach ($rolesStats as $role) {
                                    $totalUsers += $role['total'];
                                }
                                echo $totalUsers;
                                ?>
                            </div>
                            <div class="stats-label">Usuarios Total</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Estadísticas por Rol -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-users me-2"></i>Usuarios por Rol</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($rolesStats)): ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <p>No hay estadísticas disponibles</p>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Rol</th>
                                                    <th class="text-center">Cantidad</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($rolesStats as $role): ?>
                                                    <tr>
                                                        <td>
                                                            <i class="fas fa-user-tag me-2"></i>
                                                            <?php echo htmlspecialchars($role['nombre']); ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-primary"><?php echo $role['total']; ?></span>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Acciones Rápidas -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-bolt me-2"></i>Acciones Rápidas</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="users.php" class="btn btn-primary">
                                        <i class="fas fa-users me-2"></i>
                                        Gestionar Usuarios
                                    </a>
                                    <a href="courses.php" class="btn btn-success">
                                        <i class="fas fa-book me-2"></i>
                                        Gestionar Cursos
                                    </a>
                                    <a href="grades.php" class="btn btn-info">
                                        <i class="fas fa-graduation-cap me-2"></i>
                                        Gestionar Grados
                                    </a>
                                    <a href="reports.php" class="btn btn-warning">
                                        <i class="fas fa-chart-bar me-2"></i>
                                        Ver Reportes
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Información del Sistema -->
                        
                    </div>
                </div>
                
                <!-- Actividad Reciente -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-history me-2"></i>Actividad Reciente</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recentLogs)): ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-history fa-3x mb-3"></i>
                                        <p>No hay actividad reciente</p>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Usuario</th>
                                                    <th>Acción</th>
                                                    <th>Tabla</th>
                                                    <th>Fecha</th>
                                                    <th>IP</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentLogs as $log): ?>
                                                    <tr>
                                                        <td>
                                                            <i class="fas fa-user me-2"></i>
                                                            <?php echo $log['nombres'] ? htmlspecialchars($log['nombres'] . ' ' . $log['apellidos']) : 'Sistema'; ?>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-success"><?php echo htmlspecialchars($log['accion']); ?></span>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($log['tabla_afectada']); ?></td>
                                                        <td>
                                                            <small class="text-muted">
                                                                <?php echo date('d/m/Y H:i', strtotime($log['fecha_registro'])); ?>
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <small class="text-muted"><?php echo htmlspecialchars($log['ip_origen']); ?></small>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>