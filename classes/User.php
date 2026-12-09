<?php
require_once 'Database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = DatabaseConnection::getInstance();
    }
    
    public function login($dni, $password) {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                JOIN roles r ON u.rol_id = r.rol_id 
                WHERE u.dni = ? AND u.estado = 1";
        
        $stmt = $this->db->query($sql, [$dni]);
        $user = $stmt->fetch();
        
        if ($user && $this->verifyPassword($password, $user['password_hash'], $user['salt'])) {
            // Registrar en logs
            $this->logUserAction($user['usuario_id'], 'LOGIN', 'usuarios');
            return $user;
        }
        return false;
    }
    
    private function verifyPassword($password, $hash, $salt) {
        // Método 1: Verificar bcrypt (PHP password_hash)
        if (password_verify($password, $hash)) {
            return true;
        }
        
        // Método 2: Verificar SHA-256 con salt
        if (!empty($salt)) {
            $sha256_hash = hash('sha256', $password . $salt);
            if ($sha256_hash === $hash) {
                return true;
            }
        }
        
        // Método 3: Verificar SHA-256 sin salt
        $sha256_simple = hash('sha256', $password);
        if ($sha256_simple === $hash) {
            return true;
        }
        
        return false;
    }
    
    public function getUserById($id) {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                JOIN roles r ON u.rol_id = r.rol_id 
                WHERE u.usuario_id = ?";
        $stmt = $this->db->query($sql, [$id]);
        return $stmt->fetch();
    }
    
    public function updateProfile($userId, $data) {
        $sql = "UPDATE usuarios SET nombres = ?, apellidos = ?, correo = ? WHERE usuario_id = ?";
        return $this->db->query($sql, [$data['nombres'], $data['apellidos'], $data['correo'], $userId]);
    }
    
    public function changePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET password_hash = ? WHERE usuario_id = ?";
        return $this->db->query($sql, [$hashedPassword, $userId]);
    }
    
    private function logUserAction($userId, $action, $table) {
        try {
            $sql = "INSERT INTO logs (usuario_id, accion, tabla_afectada, ip_origen) VALUES (?, ?, ?, ?)";
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
            $this->db->query($sql, [$userId, $action, $table, $ip]);
        } catch (Exception $e) {
            // Ignore logging errors to prevent breaking the main flow
        }
    }
}
?>