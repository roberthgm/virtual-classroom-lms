<?php
require_once 'Database.php';

class Course {
    private $db;
    
    public function __construct() {
        $this->db = DatabaseConnection::getInstance();
    }
    
    public function getCoursesByTeacher($teacherId) {
        $sql = "SELECT DISTINCT c.*, g.nombre as grado, s.nombre as seccion, cg.curso_grado_id, h.seccion_id
                FROM cursos c
                JOIN cursosgrados cg ON c.curso_id = cg.curso_id
                JOIN grados g ON cg.grado_id = g.grado_id
                JOIN horarios h ON cg.curso_grado_id = h.curso_grado_id
                JOIN secciones s ON h.seccion_id = s.seccion_id
                WHERE h.docente_id = ? AND h.estado = 1
                ORDER BY g.nombre, c.nombre";
        
        $stmt = $this->db->query($sql, [$teacherId]);
        return $stmt->fetchAll();
    }
    
    public function getCoursesByStudent($studentId) {
        $sql = "SELECT c.*, g.nombre as grado, s.nombre as seccion, cg.curso_grado_id
                FROM cursos c
                JOIN cursosgrados cg ON c.curso_id = cg.curso_id
                JOIN grados g ON cg.grado_id = g.grado_id
                JOIN estudiantes e ON g.grado_id = (SELECT grado_id FROM secciones WHERE seccion_id = e.seccion_id)
                JOIN secciones s ON e.seccion_id = s.seccion_id
                WHERE e.estudiante_id = ?";
        
        $stmt = $this->db->query($sql, [$studentId]);
        return $stmt->fetchAll();
    }
    
    public function getStudentsByCourse($courseGradeId) {
        // Primero obtener la sección del curso desde horarios
        $sql = "SELECT DISTINCT u.usuario_id, u.nombres, u.apellidos, u.dni, e.estudiante_id, s.nombre as seccion_nombre
                FROM usuarios u
                JOIN estudiantes e ON u.usuario_id = e.estudiante_id
                JOIN secciones s ON e.seccion_id = s.seccion_id
                JOIN cursosgrados cg ON s.grado_id = cg.grado_id
                JOIN horarios h ON h.curso_grado_id = cg.curso_grado_id AND h.seccion_id = e.seccion_id
                WHERE cg.curso_grado_id = ? AND u.estado = 1 AND e.estado = 1
                ORDER BY u.apellidos, u.nombres";
        
        $stmt = $this->db->query($sql, [$courseGradeId]);
        return $stmt->fetchAll();
    }
    
    public function getAllCourses() {
        $sql = "SELECT * FROM cursos WHERE estado = 1 ORDER BY nombre";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
?>