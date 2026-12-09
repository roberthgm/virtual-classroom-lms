<?php
// Sistema de autenticación

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function checkUserRole($requiredRole) {
    if (!isLoggedIn()) {
        header('Location: ../auth/login.php');
        exit;
    }
    
    $userRole = $_SESSION['role'] ?? $_SESSION['user_role'] ?? '';
    if ($userRole !== $requiredRole) {
        header('Location: ../auth/unauthorized.php');
        exit;
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'user_id' => $_SESSION['user_id'],
        'dni' => $_SESSION['dni'] ?? '',
        'nombres' => $_SESSION['nombres'] ?? '',
        'apellidos' => $_SESSION['apellidos'] ?? '',
        'role' => $_SESSION['role'] ?? $_SESSION['user_role'] ?? ''
    ];
}

function redirectBasedOnRole() {
    if (!isLoggedIn()) {
        header('Location: ../auth/login.php');
        exit;
    }
    
    $role = $_SESSION['role'] ?? $_SESSION['user_role'] ?? '';
    switch ($role) {
        case 'ADMIN':
            header('Location: ../admin/dashboard.php');
            break;
        case 'DOCENTE':
            header('Location: ../teacher/dashboard.php');
            break;
        case 'ESTUDIANTE':
            header('Location: ../student/dashboard.php');
            break;
        case 'PSICOLOGO':
            header('Location: ../psychologist/dashboard.php');
            break;
        default:
            header('Location: ../auth/login.php');
    }
    exit;
}
?>