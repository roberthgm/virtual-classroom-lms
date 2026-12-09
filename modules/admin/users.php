<?php
require_once '../../config/config.php';
require_once '../../classes/User.php';
require_once '../../classes/Database.php';

if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

checkUserRole('ADMINISTRADOR');

$pageTitle = 'Gestión de Usuarios - Administrador';
$database = new Database();
$db = $database->connect();

$success = '';
$error = '';

// Procesar formularios
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_student':
                $dni = trim($_POST['dni']);
                $nombres = trim($_POST['nombres']);
                $apellidos = trim($_POST['apellidos']);
                $correo = !empty(trim($_POST['correo'])) ? trim($_POST['correo']) : null;
                $telefono = !empty(trim($_POST['telefono'])) ? trim($_POST['telefono']) : null;
                $direccion = trim($_POST['direccion']);
                $fecha_nacimiento = $_POST['fecha_nacimiento'];
                $genero = $_POST['genero'];
                $seccion_id = $_POST['seccion_id'];
                $salt = bin2hex(random_bytes(16)); // Generar salt aleatorio
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                
                // Datos del padre
                $padre_nombres = !empty(trim($_POST['padre_nombres'])) ? trim($_POST['padre_nombres']) : null;
                $padre_apellidos = !empty(trim($_POST['padre_apellidos'])) ? trim($_POST['padre_apellidos']) : null;
                $padre_dni = !empty(trim($_POST['padre_dni'])) ? trim($_POST['padre_dni']) : null;
                $padre_telefono = !empty(trim($_POST['padre_telefono'])) ? trim($_POST['padre_telefono']) : null;
                $padre_correo = !empty(trim($_POST['padre_correo'])) ? trim($_POST['padre_correo']) : null;
                
                // Datos de la madre
                $madre_nombres = !empty(trim($_POST['madre_nombres'])) ? trim($_POST['madre_nombres']) : null;
                $madre_apellidos = !empty(trim($_POST['madre_apellidos'])) ? trim($_POST['madre_apellidos']) : null;
                $madre_dni = !empty(trim($_POST['madre_dni'])) ? trim($_POST['madre_dni']) : null;
                $madre_telefono = !empty(trim($_POST['madre_telefono'])) ? trim($_POST['madre_telefono']) : null;
                $madre_correo = !empty(trim($_POST['madre_correo'])) ? trim($_POST['madre_correo']) : null;
                
                // Datos del apoderado
                $apoderado_nombres = !empty(trim($_POST['apoderado_nombres'])) ? trim($_POST['apoderado_nombres']) : null;
                $apoderado_apellidos = !empty(trim($_POST['apoderado_apellidos'])) ? trim($_POST['apoderado_apellidos']) : null;
                $apoderado_dni = !empty(trim($_POST['apoderado_dni'])) ? trim($_POST['apoderado_dni']) : null;
                $apoderado_telefono = !empty(trim($_POST['apoderado_telefono'])) ? trim($_POST['apoderado_telefono']) : null;
                $apoderado_correo = !empty(trim($_POST['apoderado_correo'])) ? trim($_POST['apoderado_correo']) : null;
                $apoderado_parentesco = !empty($_POST['apoderado_parentesco']) ? $_POST['apoderado_parentesco'] : null;
                
                try {
                    $db->beginTransaction();
                    
                    // Insertar usuario
                    $sql = "INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 4, 1)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$dni, $nombres, $apellidos, $correo, $telefono, $direccion, $password, $salt]);
                    $usuario_id = $db->lastInsertId();
                    
                    // Insertar estudiante
                    $sql = "INSERT INTO estudiantes (estudiante_id, fecha_nacimiento, genero, seccion_id, estado) 
                            VALUES (?, ?, ?, ?, 1)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$usuario_id, $fecha_nacimiento, $genero, $seccion_id]);
                    
                    // Insertar información de padre, madre y apoderado
                    $sql = "INSERT INTO apoderados (estudiante_id, padre_nombres, padre_apellidos, padre_dni, padre_telefono, padre_correo,
                                                   madre_nombres, madre_apellidos, madre_dni, madre_telefono, madre_correo,
                                                   apoderado_nombres, apoderado_apellidos, apoderado_dni, apoderado_telefono, apoderado_correo, apoderado_parentesco, estado) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$usuario_id, $padre_nombres, $padre_apellidos, $padre_dni, $padre_telefono, $padre_correo,
                                   $madre_nombres, $madre_apellidos, $madre_dni, $madre_telefono, $madre_correo,
                                   $apoderado_nombres, $apoderado_apellidos, $apoderado_dni, $apoderado_telefono, $apoderado_correo, $apoderado_parentesco]);
                    
                    $db->commit();
                    $success = "Estudiante agregado exitosamente con información de padre, madre y apoderado";
                } catch (Exception $e) {
                    $db->rollBack();
                    $error = "Error al agregar estudiante: " . $e->getMessage();
                }
                break;
                
            case 'add_teacher':
                $dni = trim($_POST['dni']);
                $nombres = trim($_POST['nombres']);
                $apellidos = trim($_POST['apellidos']);
                $correo = trim($_POST['correo']);
                $telefono = trim($_POST['telefono']);
                $direccion = trim($_POST['direccion']);
                $especialidad = trim($_POST['especialidad']);
                $condicion_laboral = $_POST['condicion_laboral'];
                $horas_semanales = $_POST['horas_semanales'];
                $salt = bin2hex(random_bytes(16)); // Generar salt aleatorio
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                
                try {
                    $db->beginTransaction();
                    
                    // Insertar usuario
                    $sql = "INSERT INTO usuarios (dni, nombres, apellidos, correo, telefono, direccion, password_hash, salt, rol_id, estado) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 3, 1)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$dni, $nombres, $apellidos, $correo, $telefono, $direccion, $password, $salt]);
                    $usuario_id = $db->lastInsertId();
                    
                    // Insertar docente
                    $sql = "INSERT INTO docentes (docente_id, especialidad, condicion_laboral, horas_semanales, estado) 
                            VALUES (?, ?, ?, ?, 1)";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$usuario_id, $especialidad, $condicion_laboral, $horas_semanales]);
                    
                    $db->commit();
                    $success = "Docente agregado exitosamente";
                } catch (Exception $e) {
                    $db->rollBack();
                    $error = "Error al agregar docente: " . $e->getMessage();
                }
                break;
        }
    }
}

// Obtener datos para los formularios
$stmt = $db->prepare("SELECT s.*, g.nombre as grado_nombre FROM secciones s 
                      JOIN grados g ON s.grado_id = g.grado_id WHERE s.estado = 1");
$stmt->execute();
$secciones = $stmt->fetchAll();

$stmt = $db->prepare("SELECT u.*, e.fecha_nacimiento, e.genero, s.nombre as seccion_nombre, g.nombre as grado_nombre,
                      a.padre_nombres, a.padre_apellidos, a.padre_telefono,
                      a.madre_nombres, a.madre_apellidos, a.madre_telefono,
                      a.apoderado_nombres, a.apoderado_apellidos, a.apoderado_telefono, a.apoderado_parentesco
                      FROM usuarios u 
                      JOIN estudiantes e ON u.usuario_id = e.estudiante_id 
                      JOIN secciones s ON e.seccion_id = s.seccion_id 
                      JOIN grados g ON s.grado_id = g.grado_id 
                      LEFT JOIN apoderados a ON u.usuario_id = a.estudiante_id
                      WHERE u.rol_id = 4 AND u.estado = 1");
$stmt->execute();
$estudiantes = $stmt->fetchAll();

$stmt = $db->prepare("SELECT u.*, d.especialidad, d.condicion_laboral, d.horas_semanales
                      FROM usuarios u 
                      JOIN docentes d ON u.usuario_id = d.docente_id 
                      WHERE u.rol_id = 3 AND u.estado = 1");
$stmt->execute();
$docentes = $stmt->fetchAll();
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
                        <i class="fas fa-users me-2"></i>
                        Gestión de Usuarios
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

                <!-- Pestañas -->
                <ul class="nav nav-tabs" id="userTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="students-tab" data-bs-toggle="tab" data-bs-target="#students" type="button" role="tab">
                            <i class="fas fa-user-graduate me-2"></i>Estudiantes
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="teachers-tab" data-bs-toggle="tab" data-bs-target="#teachers" type="button" role="tab">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Docentes
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="add-student-tab" data-bs-toggle="tab" data-bs-target="#add-student" type="button" role="tab">
                            <i class="fas fa-plus me-2"></i>Agregar Estudiante
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="add-teacher-tab" data-bs-toggle="tab" data-bs-target="#add-teacher" type="button" role="tab">
                            <i class="fas fa-plus me-2"></i>Agregar Docente
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="userTabsContent">
                    <!-- Lista de Estudiantes -->
                    <div class="tab-pane fade show active" id="students" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-user-graduate me-2"></i>Lista de Estudiantes</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>DNI</th>
                                                <th>Estudiante</th>
                                                <th>Grado/Sección</th>
                                                <th>Padre</th>
                                                <th>Madre</th>
                                                <th>Apoderado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($estudiantes as $estudiante): ?>
                                            <tr>
                                                <td><?php echo $estudiante['dni']; ?></td>
                                                <td>
                                                    <strong><?php echo $estudiante['nombres'] . ' ' . $estudiante['apellidos']; ?></strong>
                                                    <br><small class="text-muted"><?php echo $estudiante['genero'] == 'M' ? 'Masculino' : 'Femenino'; ?></small>
                                                    <?php if ($estudiante['correo']): ?>
                                                        <br><small class="text-info"><i class="fas fa-envelope"></i> <?php echo $estudiante['correo']; ?></small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo $estudiante['grado_nombre'] . ' - ' . $estudiante['seccion_nombre']; ?></td>
                                                <td>
                                                    <?php if ($estudiante['padre_nombres']): ?>
                                                        <strong><?php echo $estudiante['padre_nombres'] . ' ' . $estudiante['padre_apellidos']; ?></strong>
                                                        <?php if ($estudiante['padre_telefono']): ?>
                                                            <br><small class="text-info"><i class="fas fa-phone"></i> <?php echo $estudiante['padre_telefono']; ?></small>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">No registrado</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($estudiante['madre_nombres']): ?>
                                                        <strong><?php echo $estudiante['madre_nombres'] . ' ' . $estudiante['madre_apellidos']; ?></strong>
                                                        <?php if ($estudiante['madre_telefono']): ?>
                                                            <br><small class="text-info"><i class="fas fa-phone"></i> <?php echo $estudiante['madre_telefono']; ?></small>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">No registrado</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($estudiante['apoderado_nombres']): ?>
                                                        <strong><?php echo $estudiante['apoderado_nombres'] . ' ' . $estudiante['apoderado_apellidos']; ?></strong>
                                                        <br><small class="text-success"><?php echo $estudiante['apoderado_parentesco']; ?></small>
                                                        <?php if ($estudiante['apoderado_telefono']): ?>
                                                            <br><small class="text-info"><i class="fas fa-phone"></i> <?php echo $estudiante['apoderado_telefono']; ?></small>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">No registrado</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="editStudent(<?php echo $estudiante['usuario_id']; ?>)" title="Editar estudiante">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-info" onclick="viewFamily(<?php echo $estudiante['usuario_id']; ?>)" title="Ver detalles familiares">
                                                        <i class="fas fa-users"></i>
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

                    <!-- Lista de Docentes -->
                    <div class="tab-pane fade" id="teachers" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-chalkboard-teacher me-2"></i>Lista de Docentes</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>DNI</th>
                                                <th>Nombre Completo</th>
                                                <th>Correo</th>
                                                <th>Especialidad</th>
                                                <th>Condición</th>
                                                <th>Horas</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($docentes as $docente): ?>
                                            <tr>
                                                <td><?php echo $docente['dni']; ?></td>
                                                <td><?php echo $docente['nombres'] . ' ' . $docente['apellidos']; ?></td>
                                                <td><?php echo $docente['correo']; ?></td>
                                                <td><?php echo $docente['especialidad']; ?></td>
                                                <td><?php echo $docente['condicion_laboral']; ?></td>
                                                <td><?php echo $docente['horas_semanales']; ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="editTeacher(<?php echo $docente['usuario_id']; ?>)">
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

                    <!-- Agregar Estudiante -->
                    <div class="tab-pane fade" id="add-student" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-plus me-2"></i>Agregar Nuevo Estudiante</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="add_student">
                                    
                                    <!-- Información del Estudiante -->
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-user-graduate me-2"></i>Información del Estudiante
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">DNI <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="dni" required maxlength="8" placeholder="8 dígitos">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nombres <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="nombres" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="apellidos" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Correo <small class="text-muted">(opcional)</small></label>
                                                <input type="email" class="form-control" name="correo" placeholder="estudiante@email.com">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Teléfono <small class="text-muted">(opcional)</small></label>
                                                <input type="text" class="form-control" name="telefono" placeholder="999999999">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Dirección</label>
                                                <input type="text" class="form-control" name="direccion">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="fecha_nacimiento" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Género <span class="text-danger">*</span></label>
                                                <select class="form-control" name="genero" required>
                                                    <option value="">Seleccionar género</option>
                                                    <option value="M">Masculino</option>
                                                    <option value="F">Femenino</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Sección <span class="text-danger">*</span></label>
                                                <select class="form-control" name="seccion_id" required>
                                                    <option value="">Seleccionar sección</option>
                                                    <?php foreach ($secciones as $seccion): ?>
                                                    <option value="<?php echo $seccion['seccion_id']; ?>">
                                                        <?php echo $seccion['grado_nombre'] . ' - ' . $seccion['nombre']; ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contraseña <span class="text-danger">*</span></label>
                                                <input type="password" class="form-control" name="password" required>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Información del Padre -->
                                    <h6 class="text-info mb-3">
                                        <i class="fas fa-male me-2"></i>Información del Padre <small class="text-muted">(opcional)</small>
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nombres del Padre</label>
                                                <input type="text" class="form-control" name="padre_nombres" placeholder="Nombres del padre">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Apellidos del Padre</label>
                                                <input type="text" class="form-control" name="padre_apellidos" placeholder="Apellidos del padre">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">DNI del Padre</label>
                                                <input type="text" class="form-control" name="padre_dni" maxlength="8" placeholder="8 dígitos">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Teléfono del Padre</label>
                                                <input type="text" class="form-control" name="padre_telefono" placeholder="999999999">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Correo del Padre</label>
                                                <input type="email" class="form-control" name="padre_correo" placeholder="padre@email.com">
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Información de la Madre -->
                                    <h6 class="text-danger mb-3">
                                        <i class="fas fa-female me-2"></i>Información de la Madre <small class="text-muted">(opcional)</small>
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nombres de la Madre</label>
                                                <input type="text" class="form-control" name="madre_nombres" placeholder="Nombres de la madre">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Apellidos de la Madre</label>
                                                <input type="text" class="form-control" name="madre_apellidos" placeholder="Apellidos de la madre">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">DNI de la Madre</label>
                                                <input type="text" class="form-control" name="madre_dni" maxlength="8" placeholder="8 dígitos">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Teléfono de la Madre</label>
                                                <input type="text" class="form-control" name="madre_telefono" placeholder="999999999">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Correo de la Madre</label>
                                                <input type="email" class="form-control" name="madre_correo" placeholder="madre@email.com">
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Información del Apoderado -->
                                    <h6 class="text-success mb-3">
                                        <i class="fas fa-user-shield me-2"></i>Información del Apoderado Responsable <small class="text-muted">(opcional)</small>
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nombres del Apoderado</label>
                                                <input type="text" class="form-control" name="apoderado_nombres" placeholder="Nombres del apoderado">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Apellidos del Apoderado</label>
                                                <input type="text" class="form-control" name="apoderado_apellidos" placeholder="Apellidos del apoderado">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">DNI del Apoderado</label>
                                                <input type="text" class="form-control" name="apoderado_dni" maxlength="8" placeholder="8 dígitos">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Teléfono del Apoderado</label>
                                                <input type="text" class="form-control" name="apoderado_telefono" placeholder="999999999">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Correo del Apoderado</label>
                                                <input type="email" class="form-control" name="apoderado_correo" placeholder="apoderado@email.com">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Parentesco del Apoderado</label>
                                                <select class="form-control" name="apoderado_parentesco">
                                                    <option value="">Seleccionar parentesco</option>
                                                    <option value="Padre">Padre</option>
                                                    <option value="Madre">Madre</option>
                                                    <option value="Abuelo">Abuelo</option>
                                                    <option value="Abuela">Abuela</option>
                                                    <option value="Tio">Tío</option>
                                                    <option value="Tia">Tía</option>
                                                    <option value="Hermano">Hermano</option>
                                                    <option value="Hermana">Hermana</option>
                                                    <option value="Tutor Legal">Tutor Legal</option>
                                                    <option value="Otro">Otro</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Registrar Estudiante con Familia
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary ms-2">
                                            <i class="fas fa-undo me-2"></i>Limpiar Formulario
                                        </button>
                                    </div>
                                    
                                    <div class="alert alert-info mt-3">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Nota:</strong> Todos los campos de padre, madre y apoderado son opcionales. 
                                        Completa solo la información disponible. Si el estudiante no tiene padre o madre, 
                                        puedes dejar esos campos vacíos.
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Agregar Docente -->
                    <div class="tab-pane fade" id="add-teacher" role="tabpanel">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-plus me-2"></i>Agregar Nuevo Docente</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="add_teacher">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">DNI</label>
                                                <input type="text" class="form-control" name="dni" required maxlength="8">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nombres</label>
                                                <input type="text" class="form-control" name="nombres" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Apellidos</label>
                                                <input type="text" class="form-control" name="apellidos" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Correo</label>
                                                <input type="email" class="form-control" name="correo" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Teléfono</label>
                                                <input type="text" class="form-control" name="telefono">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Dirección</label>
                                                <input type="text" class="form-control" name="direccion">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Especialidad</label>
                                                <input type="text" class="form-control" name="especialidad" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Condición Laboral</label>
                                                <select class="form-control" name="condicion_laboral" required>
                                                    <option value="NOMBRADO">Nombrado</option>
                                                    <option value="CONTRATADO">Contratado</option>
                                                    <option value="DESIGNADO">Designado</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Horas Semanales</label>
                                                <input type="number" class="form-control" name="horas_semanales" required min="1" max="48">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contraseña</label>
                                                <input type="password" class="form-control" name="password" required>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Agregar Docente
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

<script>
function editStudent(id) {
    // Implementar edición de estudiante
    alert('Función de edición en desarrollo');
}

function editTeacher(id) {
    // Implementar edición de docente
    alert('Función de edición en desarrollo');
}
</script>

<?php include '../../includes/footer.php'; ?>