<?php
require_once '../../config/config.php';
require_once '../../classes/User.php';

// Verificar autenticación
if (!isLoggedIn()) {
    header('Location: ../auth/login.php');
    exit;
}

$pageTitle = 'Mi Perfil - Aula Virtual';

$user = new User();
$userInfo = $user->getUserById($_SESSION['user_id']);

// Procesar actualización de perfil
if ($_POST && isset($_POST['action'])) {
    if ($_POST['action'] == 'update_profile') {
        $data = [
            'nombres' => trim($_POST['nombres']),
            'apellidos' => trim($_POST['apellidos']),
            'correo' => trim($_POST['correo'])
        ];
        
        if ($user->updateProfile($_SESSION['user_id'], $data)) {
            $_SESSION['user_name'] = $data['nombres'] . ' ' . $data['apellidos'];
            $_SESSION['user_email'] = $data['correo'];
            $success = "Perfil actualizado exitosamente";
            $userInfo = $user->getUserById($_SESSION['user_id']);
        } else {
            $error = "Error al actualizar el perfil";
        }
    }
    
    if ($_POST['action'] == 'change_password') {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        if ($newPassword !== $confirmPassword) {
            $error = "Las contraseñas no coinciden";
        } elseif (strlen($newPassword) < 6) {
            $error = "La contraseña debe tener al menos 6 caracteres";
        } else {
            // Verificar contraseña actual
            if (password_verify($currentPassword, $userInfo['contrasena'])) {
                if ($user->changePassword($_SESSION['user_id'], $newPassword)) {
                    $success = "Contraseña cambiada exitosamente";
                } else {
                    $error = "Error al cambiar la contraseña";
                }
            } else {
                $error = "Contraseña actual incorrecta";
            }
        }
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
                        <i class="fas fa-user me-2"></i>
                        Mi Perfil
                    </h2>
                    <a href="dashboard.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                    </a>
                </div>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="row">
                    <!-- Información Personal -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-user-edit me-2"></i>Información Personal</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="update_profile">
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nombres" class="form-label">Nombres:</label>
                                                <input type="text" class="form-control" id="nombres" name="nombres" 
                                                       value="<?php echo htmlspecialchars($userInfo['nombres']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="apellidos" class="form-label">Apellidos:</label>
                                                <input type="text" class="form-control" id="apellidos" name="apellidos" 
                                                       value="<?php echo htmlspecialchars($userInfo['apellidos']); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="dni" class="form-label">DNI:</label>
                                                <input type="text" class="form-control" id="dni" 
                                                       value="<?php echo htmlspecialchars($userInfo['dni']); ?>" readonly>
                                                <small class="text-muted">El DNI no se puede modificar</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="rol" class="form-label">Rol:</label>
                                                <input type="text" class="form-control" id="rol" 
                                                       value="<?php echo htmlspecialchars($userInfo['rol_nombre']); ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="correo" class="form-label">Correo Electrónico:</label>
                                        <input type="email" class="form-control" id="correo" name="correo" 
                                               value="<?php echo htmlspecialchars($userInfo['correo']); ?>" required>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Actualizar Información
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información Adicional -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-info-circle me-2"></i>Información de Cuenta</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Usuario ID:</strong> <?php echo $userInfo['usuario_id']; ?></p>
                                <p><strong>Estado:</strong> 
                                    <span class="badge bg-success">Activo</span>
                                </p>
                                <p><strong>Fecha de Registro:</strong><br>
                                    <small class="text-muted">
                                        <?php echo date('d/m/Y', strtotime($userInfo['fecha_creacion'])); ?>
                                    </small>
                                </p>
                            </div>
                        </div>
                        
                        <!-- Cambiar Contraseña -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5><i class="fas fa-lock me-2"></i>Cambiar Contraseña</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="change_password">
                                    
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Contraseña Actual:</label>
                                        <input type="password" class="form-control" id="current_password" 
                                               name="current_password" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">Nueva Contraseña:</label>
                                        <input type="password" class="form-control" id="new_password" 
                                               name="new_password" required minlength="6">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Confirmar Contraseña:</label>
                                        <input type="password" class="form-control" id="confirm_password" 
                                               name="confirm_password" required minlength="6">
                                    </div>
                                    
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-key me-2"></i>Cambiar Contraseña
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

<?php include '../../includes/footer.php'; ?>

<script>
// Validar que las contraseñas coincidan
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('new_password').value;
    const confirmPassword = this.value;
    
    if (password !== confirmPassword) {
        this.setCustomValidity('Las contraseñas no coinciden');
    } else {
        this.setCustomValidity('');
    }
});
</script>