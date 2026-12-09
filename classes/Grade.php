<?php
require_once 'Database.php';

class Grade {
    private $db;
    
    public function __construct() {
        $this->db = DatabaseConnection::getInstance();
    }
    
    public function saveGrade($studentId, $courseGradeId, $typeEvaluation, $grade, $date, $teacherId) {
        $sql = "INSERT INTO calificaciones (estudiante_id, curso_grado_id, tipo_evaluacion, nota, fecha_evaluacion, registrado_por) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        return $this->db->query($sql, [
            $studentId, $courseGradeId, $typeEvaluation, $grade, $date, $teacherId
        ]);
    }
    
    public function getGradesByStudent($studentId) {
        // Obtener calificaciones tradicionales
        $sql = "SELECT c.nombre as curso, cal.tipo_evaluacion, cal.nota, cal.fecha_evaluacion, cal.observaciones
                FROM calificaciones cal
                JOIN cursosgrados cg ON cal.curso_grado_id = cg.curso_grado_id
                JOIN cursos c ON cg.curso_id = c.curso_id
                WHERE cal.estudiante_id = ?
                ORDER BY cal.fecha_evaluacion DESC";
        
        $stmt = $this->db->query($sql, [$studentId]);
        $grades = $stmt->fetchAll();
        
        // Obtener calificaciones de tareas entregadas
        $sql = "SELECT c.nombre as curso, t.titulo as evaluacion, t.tipo_evaluacion, 
                et.calificacion as nota, t.puntaje_maximo, et.fecha_entrega as fecha_evaluacion, 
                et.observaciones,
                ROUND((et.calificacion / t.puntaje_maximo) * 20, 2) as nota_vigesimal
                FROM entregastareas et
                JOIN tareas t ON et.tarea_id = t.tarea_id
                JOIN cursosgrados cg ON t.curso_grado_id = cg.curso_grado_id
                JOIN cursos c ON cg.curso_id = c.curso_id
                WHERE et.estudiante_id = ? AND et.calificacion IS NOT NULL
                ORDER BY et.fecha_entrega DESC";
        
        $stmt = $this->db->query($sql, [$studentId]);
        $taskGrades = $stmt->fetchAll();
        
        // Combinar ambos tipos de calificaciones
        $allGrades = [];
        
        // Agregar calificaciones tradicionales
        foreach ($grades as $grade) {
            $allGrades[] = [
                'curso' => $grade['curso'],
                'tipo_evaluacion' => $grade['tipo_evaluacion'],
                'nota' => $grade['nota'],
                'fecha_evaluacion' => $grade['fecha_evaluacion'],
                'observaciones' => $grade['observaciones'],
                'evaluacion' => $grade['tipo_evaluacion'],
                'nota_display' => $grade['nota']
            ];
        }
        
        // Agregar calificaciones de tareas
        foreach ($taskGrades as $taskGrade) {
            $allGrades[] = [
                'curso' => $taskGrade['curso'],
                'tipo_evaluacion' => $taskGrade['tipo_evaluacion'],
                'nota' => $taskGrade['nota_vigesimal'],
                'fecha_evaluacion' => $taskGrade['fecha_evaluacion'],
                'observaciones' => $taskGrade['observaciones'],
                'evaluacion' => $taskGrade['evaluacion'],
                'nota_display' => $taskGrade['nota'] . '/' . $taskGrade['puntaje_maximo'] . ' (' . $taskGrade['nota_vigesimal'] . '/20)'
            ];
        }
        
        // Ordenar por fecha
        usort($allGrades, function($a, $b) {
            return strtotime($b['fecha_evaluacion']) - strtotime($a['fecha_evaluacion']);
        });
        
        return $allGrades;
    }
    
    public function getGradesByCourse($courseGradeId) {
        $sql = "SELECT u.nombres, u.apellidos, cal.tipo_evaluacion, cal.nota, cal.fecha_evaluacion
                FROM calificaciones cal
                JOIN usuarios u ON cal.estudiante_id = u.usuario_id
                WHERE cal.curso_grado_id = ?
                ORDER BY u.apellidos, u.nombres, cal.fecha_evaluacion DESC";
        
        $stmt = $this->db->query($sql, [$courseGradeId]);
        return $stmt->fetchAll();
    }
    
    public function getAverageGrades($studentId) {
        // Obtener promedios de calificaciones tradicionales
        $sql = "SELECT c.nombre as curso, AVG(cal.nota) as promedio
                FROM calificaciones cal
                JOIN cursosgrados cg ON cal.curso_grado_id = cg.curso_grado_id
                JOIN cursos c ON cg.curso_id = c.curso_id
                WHERE cal.estudiante_id = ?
                GROUP BY c.curso_id, c.nombre";
        
        $stmt = $this->db->query($sql, [$studentId]);
        $traditionalAverages = $stmt->fetchAll();
        
        // Obtener promedios de tareas entregadas
        $sql = "SELECT c.nombre as curso, 
                AVG(ROUND((et.calificacion / t.puntaje_maximo) * 20, 2)) as promedio
                FROM entregastareas et
                JOIN tareas t ON et.tarea_id = t.tarea_id
                JOIN cursosgrados cg ON t.curso_grado_id = cg.curso_grado_id
                JOIN cursos c ON cg.curso_id = c.curso_id
                WHERE et.estudiante_id = ? AND et.calificacion IS NOT NULL
                GROUP BY c.curso_id, c.nombre";
        
        $stmt = $this->db->query($sql, [$studentId]);
        $taskAverages = $stmt->fetchAll();
        
        // Combinar promedios por curso
        $allAverages = [];
        $courses = [];
        
        // Agregar cursos de calificaciones tradicionales
        foreach ($traditionalAverages as $avg) {
            $courses[$avg['curso']][] = $avg['promedio'];
        }
        
        // Agregar cursos de tareas
        foreach ($taskAverages as $avg) {
            $courses[$avg['curso']][] = $avg['promedio'];
        }
        
        // Calcular promedio general por curso
        foreach ($courses as $curso => $notas) {
            $allAverages[] = [
                'curso' => $curso,
                'promedio' => array_sum($notas) / count($notas)
            ];
        }
        
        return $allAverages;
    }
}
?>