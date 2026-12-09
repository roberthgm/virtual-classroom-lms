<?php
session_start();
require_once 'config/config.php';

// Verificar si el usuario está logueado
if (isset($_SESSION['user_id'])) {
    // Redireccionar según el rol del usuario
    switch ($_SESSION['user_role']) {
        case 'Administrador':
            header('Location: modules/admin/dashboard.php');
            break;
        case 'Docente':
            header('Location: modules/teacher/dashboard.php');
            break;
        case 'Estudiante':
            header('Location: modules/student/dashboard.php');
            break;
        case 'Psicólogo':
            header('Location: modules/psychologist/dashboard.php');
            break;
        default:
            header('Location: modules/auth/login.php');
    }
    exit;
} else {
    // Redireccionar al login si no está logueado
    header('Location: modules/auth/login.php');
    exit;
}
?>