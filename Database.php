<?php
class Database {
    private $host = '127.1.1.1';
    private $db_name = 'formulario_itech';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }

    // Función para ejecutar consultas SELECT
    public function select($query, $params = []) {
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            throw new Exception("Error en consulta SELECT: " . $e->getMessage());
        }
    }

    // Función para ejecutar INSERT, UPDATE, DELETE
    public function execute($query, $params = []) {
        try {
            $stmt = $this->conn->prepare($query);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            throw new Exception("Error en ejecución: " . $e->getMessage());
        }
    }

    // Función para obtener último ID insertado
    public function lastInsertId() {
        return $this->conn->lastInsertId();
    }
}
?>