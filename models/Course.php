<?php
require_once 'Database.php';
class Course {
    private $conn;
    private $table = 'courses';
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM " . $this->table);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // getById, create, update, delete similarly
}
?>