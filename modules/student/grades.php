<?php
require_once '../../config/config.php';
require_once '../../classes/User.php';
require_once '../../classes/Course.php';
require_once '../../classes/Grade.php';

// Verificar autenticación y rol
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');

$pageTitle = 'Mis Calificaciones - Estudiante';

$course = new Course();
$grade = new Grade();

$myGrades = $grade->getGradesByStudent($_SESSION['user_id']);
// $averageGrades = $grade->getAverageGrades($_SESSION['user_id']); // Removido según solicitud del usuario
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
                        <i class="fas fa-star me-2"></i>
                        Mis Calificaciones
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>
                

                
                <!-- Mis Calificaciones -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-list me-2"></i>Mis Calificaciones</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($myGrades)): ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-star fa-3x mb-3"></i>
                                <p>No hay calificaciones registradas</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover" id="gradesTable">
                                    <thead>
                                        <tr>
                                            <th>Curso</th>
                                            <th>Evaluación</th>
                                            <th>Tipo</th>
                                            <th>Calificación</th>
                                            <th>Fecha</th>
                                            <th>Observaciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($myGrades as $gradeItem): ?>
                                            <tr>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        <?php echo htmlspecialchars($gradeItem['curso']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($gradeItem['evaluacion'] ?? $gradeItem['tipo_evaluacion']); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $gradeItem['tipo_evaluacion'] == 'TAREA' ? 'info' : 'warning'; ?>">
                                                        <?php echo ucfirst(strtolower($gradeItem['tipo_evaluacion'])); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $nota = $gradeItem['nota'];
                                                    $color_class = '';
                                                    
                                                    if ($nota >= 16) {
                                                        $color_class = 'text-success';
                                                    } elseif ($nota >= 14) {
                                                        $color_class = 'text-primary';
                                                    } elseif ($nota >= 11) {
                                                        $color_class = 'text-warning';
                                                    } else {
                                                        $color_class = 'text-danger';
                                                    }
                                                    ?>
                                                    <span class="fw-bold <?php echo $color_class; ?>">
                                                        <?php echo isset($gradeItem['nota_display']) ? $gradeItem['nota_display'] : number_format($nota, 1); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo date('d/m/Y H:i', strtotime($gradeItem['fecha_evaluacion'])); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <?php if (!empty($gradeItem['observaciones'])): ?>
                                                        <button class="btn btn-sm btn-outline-info" type="button" data-bs-toggle="collapse" data-bs-target="#obs-<?php echo md5($gradeItem['fecha_evaluacion']); ?>">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <div class="collapse mt-2" id="obs-<?php echo md5($gradeItem['fecha_evaluacion']); ?>">
                                                            <div class="card card-body">
                                                                <small><?php echo htmlspecialchars($gradeItem['observaciones']); ?></small>
                                                            </div>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Filtros -->
                            <div class="mt-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" id="searchInput" class="form-control" placeholder="Buscar por curso o tipo de evaluación...">
                                    </div>
                                    <div class="col-md-4">
                                        <select id="courseFilter" class="form-control">
                                            <option value="">Todos los cursos</option>
                                            <?php 
                                            $courses = array_unique(array_column($myGrades, 'curso'));
                                            foreach ($courses as $course): ?>
                                                <option value="<?php echo htmlspecialchars($course); ?>">
                                                    <?php echo htmlspecialchars($course); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-outline-primary w-100" onclick="exportGrades()">
                                            <i class="fas fa-download me-2"></i>Exportar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script>
// Función de búsqueda
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const table = document.getElementById('gradesTable');
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Filtro por curso
document.getElementById('courseFilter').addEventListener('change', function() {
    const filter = this.value;
    const table = document.getElementById('gradesTable');
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const course = row.cells[0].textContent.trim();
        row.style.display = (filter === '' || course === filter) ? '' : 'none';
    });
});

// Función para exportar calificaciones
function exportGrades() {
    exportTableToCSV('gradesTable', 'mis_calificaciones.csv');
}
</script>