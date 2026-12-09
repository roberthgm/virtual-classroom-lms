<?php
// Configuración general del sistema
define('SITE_NAME', 'Aula Virtual');
define('SITE_URL', 'http://localhost/aula_virtual/');
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB

// Configuración de zona horaria
date_default_timezone_set('America/Lima');

// Configuración de sesiones
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Configuración de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Función para verificar si está logueado
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Función para verificar rol
function checkUserRole($requiredRole) {
    if (!isset($_SESSION['user_role']) || strtoupper($_SESSION['user_role']) !== strtoupper($requiredRole)) {
        header('Location: ../auth/login.php');
        exit;
    }
}

// Función para generar salt aleatorio
function generateSalt() {
    return bin2hex(random_bytes(16));
}
?>