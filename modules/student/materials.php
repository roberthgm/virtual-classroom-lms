<?php
require_once '../../config/config.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ESTUDIANTE');
$pageTitle = 'Materiales - Estudiante';

$db = new Database();
$pdo = $db->connect();

// Obtener información del estudiante y su sección
$sql = "SELECT e.*, s.nombre as seccion_nombre, g.nombre as grado_nombre, s.grado_id
        FROM estudiantes e
        JOIN secciones s ON e.seccion_id = s.seccion_id
        JOIN grados g ON s.grado_id = g.grado_id
        WHERE e.estudiante_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$estudiante_info = $stmt->fetch();

if (!$estudiante_info) {
    die("Error: No se pudo obtener información del estudiante");
}

// Obtener materiales disponibles para los cursos del estudiante
$sql = "SELECT DISTINCT m.material_id, m.titulo, m.descripcion, m.url_archivo, 
               m.tipo_archivo, m.tamano_archivo, m.fecha_subida,
               c.nombre as curso_nombre, 
               CONCAT(u.nombres, ' ', u.apellidos) as docente_nombre,
               DATE_FORMAT(m.fecha_subida, '%d/%m/%Y %H:%i') as fecha_formateada
        FROM materiales m
        JOIN cursosgrados cg ON m.curso_grado_id = cg.curso_grado_id
        JOIN cursos c ON cg.curso_id = c.curso_id
        JOIN usuarios u ON m.subido_por = u.usuario_id
        WHERE cg.grado_id = ? AND m.estado = 1
        ORDER BY m.fecha_subida DESC, c.nombre";
$stmt = $pdo->prepare($sql);
$stmt->execute([$estudiante_info['grado_id']]);
$materiales = $stmt->fetchAll();

// Agrupar materiales por curso
$materiales_por_curso = [];
foreach ($materiales as $material) {
    $curso_nombre = $material['curso_nombre'];
    if (!isset($materiales_por_curso[$curso_nombre])) {
        $materiales_por_curso[$curso_nombre] = [];
    }
    $materiales_por_curso[$curso_nombre][] = $material;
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
                        <i class="fas fa-folder me-2"></i>
                        Materiales de Apoyo
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>

                <!-- Información del Estudiante -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-graduation-cap me-2"></i>Grado y Sección</h6>
                                <p class="mb-0"><?php echo htmlspecialchars($estudiante_info['grado_nombre'] . ' - ' . $estudiante_info['seccion_nombre']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-file-alt me-2"></i>Total de Materiales</h6>
                                <p class="mb-0"><?php echo count($materiales); ?> materiales disponibles</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Materiales por Curso -->
                <?php if (empty($materiales_por_curso)): ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-folder-open fa-4x text-muted mb-4"></i>
                            <h5 class="text-muted">No hay materiales disponibles</h5>
                            <p class="text-muted">Los docentes aún no han subido materiales para tus cursos.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="accordion" id="materialesAccordion">
                        <?php foreach ($materiales_por_curso as $curso_nombre => $materiales_curso): ?>
                            <div class="accordion-item mb-3">
                                <h2 class="accordion-header" id="heading<?php echo md5($curso_nombre); ?>">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo md5($curso_nombre); ?>">
                                        <div class="d-flex justify-content-between align-items-center w-100">
                                            <div>
                                                <i class="fas fa-book me-3 text-primary"></i>
                                                <strong><?php echo htmlspecialchars($curso_nombre); ?></strong>
                                            </div>
                                            <span class="badge bg-primary"><?php echo count($materiales_curso); ?> materiales</span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse<?php echo md5($curso_nombre); ?>" class="accordion-collapse collapse show" data-bs-parent="#materialesAccordion">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <?php foreach ($materiales_curso as $material): ?>
                                                <div class="col-md-6 mb-4">
                                                    <div class="card h-100">
                                                        <div class="card-body">
                                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                                <h6 class="card-title"><?php echo htmlspecialchars($material['titulo']); ?></h6>
                                                                <?php
                                                                $badge_class = '';
                                                                $icon = '';
                                                                $tipo = $material['tipo_archivo'] ?? 'unknown';
                                                                switch(strtolower($tipo)) {
                                                                    case 'pdf': 
                                                                        $badge_class = 'bg-danger'; 
                                                                        $icon = 'fa-file-pdf';
                                                                        break;
                                                                    case 'doc':
                                                                    case 'docx': 
                                                                        $badge_class = 'bg-info'; 
                                                                        $icon = 'fa-file-word';
                                                                        break;
                                                                    case 'ppt':
                                                                    case 'pptx': 
                                                                        $badge_class = 'bg-warning'; 
                                                                        $icon = 'fa-file-powerpoint';
                                                                        break;
                                                                    case 'mp4': 
                                                                        $badge_class = 'bg-success'; 
                                                                        $icon = 'fa-file-video';
                                                                        break;
                                                                    case 'mp3': 
                                                                        $badge_class = 'bg-primary'; 
                                                                        $icon = 'fa-file-audio';
                                                                        break;
                                                                    default: 
                                                                        $badge_class = 'bg-dark';
                                                                        $icon = 'fa-file';
                                                                }
                                                                ?>
                                                                <span class="badge <?php echo $badge_class; ?>">
                                                                    <i class="fas <?php echo $icon; ?> me-1"></i>
                                                                    <?php echo strtoupper($tipo); ?>
                                                                </span>
                                                            </div>
                                                            
                                                            <?php if (!empty($material['descripcion'])): ?>
                                                                <p class="card-text text-muted small">
                                                                    <?php echo htmlspecialchars($material['descripcion']); ?>
                                                                </p>
                                                            <?php endif; ?>
                                                            
                                                            <div class="mb-3">
                                                                <small class="text-muted">
                                                                    <i class="fas fa-user me-1"></i>
                                                                    Prof. <?php echo htmlspecialchars($material['docente_nombre']); ?>
                                                                </small><br>
                                                                <small class="text-muted">
                                                                    <i class="fas fa-calendar me-1"></i>
                                                                    <?php echo $material['fecha_formateada']; ?>
                                                                </small>
                                                            </div>
                                                            
                                                            <div class="d-grid">
                                                                <?php if (!empty($material['url_archivo'])): ?>
                                                                    <a href="../../<?php echo $material['url_archivo']; ?>" target="_blank" class="btn btn-primary btn-sm">
                                                                        <i class="fas fa-download me-2"></i>Descargar Material
                                                                    </a>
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
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>