<?php
require_once '../../config/config.php';
require_once '../../classes/User.php';

// Redireccionar si ya está logueado
if (isLoggedIn()) {
    switch (strtoupper($_SESSION['user_role'])) {
        case 'ADMINISTRADOR':
            header('Location: ../admin/dashboard.php');
            break;
        case 'DOCENTE':
            header('Location: ../teacher/dashboard.php');
            break;
        case 'ESTUDIANTE':
            header('Location: ../student/dashboard.php');
            break;
        case 'PSICÓLOGO':
            header('Location: ../teacher/dashboard.php'); // Temporal
            break;
        default:
            header('Location: login.php');
    }
    exit;
}

$error = '';
$success = '';

if ($_POST) {
    $dni = trim($_POST['dni']);
    $password = trim($_POST['password']);
    
    if (empty($dni) || empty($password)) {
        $error = "Por favor, complete todos los campos";
    } else {
        $user = new User();
        $userData = $user->login($dni, $password);
        
        if ($userData) {
            $_SESSION['user_id'] = $userData['usuario_id'];
            $_SESSION['user_name'] = $userData['nombres'] . ' ' . $userData['apellidos'];
            $_SESSION['user_role'] = $userData['rol_nombre'];
            $_SESSION['user_dni'] = $userData['dni'];
            $_SESSION['user_email'] = $userData['correo'];
            
            // Redireccionar según rol
            switch (strtoupper($userData['rol_nombre'])) {
                case 'ADMINISTRADOR':
                    header('Location: ../admin/dashboard.php');
                    break;
                case 'DOCENTE':
                    header('Location: ../teacher/dashboard.php');
                    break;
                case 'ESTUDIANTE':
                    header('Location: ../student/dashboard.php');
                    break;
                case 'PSICÓLOGO':
                    // Crear carpeta psychologist si no existe
                    if (!file_exists('../psychologist')) {
                        mkdir('../psychologist', 0755, true);
                    }
                    header('Location: ../teacher/dashboard.php'); // Temporal mientras se crea el dashboard
                    break;
                default:
                    $error = "Rol no reconocido: " . $userData['rol_nombre'];
            }
            
            if (empty($error)) {
                exit;
            }
        } else {
            $error = "DNI o contraseña incorrectos";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Aula Virtual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="mb-3">
                    <img src="../../assets/img/logo.png" alt="Logo" width="60" height="60">
                </div>
                <h1>Aula Virtual</h1>
                <p>Sistema de Gestión Educativa</p>
            </div>
            
            <div class="login-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" id="loginForm">
                    <div class="form-group">
                        <label for="dni">DNI</label>
                        <input type="text" class="form-control" id="dni" name="dni" 
                               placeholder="Ingrese su DNI" required maxlength="8" 
                               value="<?php echo isset($_POST['dni']) ? htmlspecialchars($_POST['dni']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Ingrese su contraseña" required>
                    </div>
                    
                    <button type="submit" class="btn-login">
                        Iniciar Sesión
                    </button>
                </form>
                
                <div class="mt-4 text-center">
                    <small class="text-muted">
                        ¿Olvidaste tu contraseña? <a href="#" class="text-primary">Recuperar</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/main.js"></script>
    <script>
        // Validación del formulario
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const dni = document.getElementById('dni').value;
            const password = document.getElementById('password').value;
            
            if (dni.length !== 8 || !/^\d+$/.test(dni)) {
                e.preventDefault();
                alert('El DNI debe tener exactamente 8 dígitos');
                return;
            }
            
            if (password.length < 3) {
                e.preventDefault();
                alert('La contraseña debe tener al menos 3 caracteres');
                return;
            }
        });
        
        // Solo permitir números en el campo DNI
        document.getElementById('dni').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>