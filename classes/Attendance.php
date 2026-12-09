<?php
require_once 'Database.php';

class Attendance {
    private $db;
    
    public function __construct() {
        $this->db = DatabaseConnection::getInstance();
    }
    
    public function markAttendance($studentId, $courseGradeId, $date, $status, $observations, $teacherId) {
        // Verificar si ya existe registro para esta fecha
        $checkSql = "SELECT asistencia_id FROM asistencia WHERE estudiante_id = ? AND curso_grado_id = ? AND fecha = ?";
        $checkStmt = $this->db->query($checkSql, [$studentId, $courseGradeId, $date]);
        
        if ($checkStmt->fetch()) {
            // Actualizar registro existente
            $sql = "UPDATE asistencia SET estado = ?, observaciones = ?, registrado_por = ? 
                    WHERE estudiante_id = ? AND curso_grado_id = ? AND fecha = ?";
            return $this->db->query($sql, [$status, $observations, $teacherId, $studentId, $courseGradeId, $date]);
        } else {
            // Crear nuevo registro
            $sql = "INSERT INTO asistencia (estudiante_id, curso_grado_id, fecha, estado, observaciones, registrado_por) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            return $this->db->query($sql, [$studentId, $courseGradeId, $date, $status, $observations, $teacherId]);
        }
    }
    
    public function getAttendanceByStudent($studentId) {
        $sql = "SELECT c.nombre as curso, a.fecha, a.estado, a.observaciones
                FROM asistencia a
                JOIN cursosgrados cg ON a.curso_grado_id = cg.curso_grado_id
                JOIN cursos c ON cg.curso_id = c.curso_id
                WHERE a.estudiante_id = ?
                ORDER BY a.fecha DESC";
        
        $stmt = $this->db->query($sql, [$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getAttendanceByCourse($courseGradeId, $date) {
        $sql = "SELECT u.nombres, u.apellidos, u.usuario_id, 
                       COALESCE(a.estado, 'PENDIENTE') as estado,
                       a.observaciones
                FROM usuarios u
                JOIN estudiantes e ON u.usuario_id = e.estudiante_id
                JOIN secciones s ON e.seccion_id = s.seccion_id
                JOIN cursosgrados cg ON s.grado_id = cg.grado_id
                LEFT JOIN asistencia a ON u.usuario_id = a.estudiante_id AND a.curso_grado_id = ? AND a.fecha = ?
                WHERE cg.curso_grado_id = ? AND u.estado = 1
                ORDER BY u.apellidos, u.nombres";
        
        $stmt = $this->db->query($sql, [$courseGradeId, $date, $courseGradeId]);
        return $stmt->fetchAll();
    }
    
    public function getAttendanceStats($studentId) {
        $sql = "SELECT 
                    COUNT(*) as total_registros,
                    SUM(CASE WHEN estado = 'ASISTIO' THEN 1 ELSE 0 END) as asistencias,
                    SUM(CASE WHEN estado = 'TARDANZA' THEN 1 ELSE 0 END) as tardanzas,
                    SUM(CASE WHEN estado = 'FALTA' THEN 1 ELSE 0 END) as faltas
                FROM asistencia 
                WHERE estudiante_id = ?";
        
        $stmt = $this->db->query($sql, [$studentId]);
        return $stmt->fetch();
    }
}
?>