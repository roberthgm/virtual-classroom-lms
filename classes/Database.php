<?php
require_once __DIR__ . '/../config/database.php';

class DatabaseConnection {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $db = new Database();
        $this->connection = $db->connect();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new DatabaseConnection();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new Exception("Error en consulta: " . $e->getMessage());
        }
    }
    
    // Métodos de transacciones
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }
    
    public function commit() {
        return $this->connection->commit();
    }
    
    public function rollBack() {
        return $this->connection->rollBack();
    }
    
    // Método para obtener el último ID insertado
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    // Método para preparar statements
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }
    
    // Método para ejecutar consultas directas
    public function exec($sql) {
        return $this->connection->exec($sql);
    }
    
    // Método para obtener información de error
    public function errorInfo() {
        return $this->connection->errorInfo();
    }
}
?>