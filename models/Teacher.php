<?php
require_once 'Database.php';
class Teacher {
    private $conn;
    private $table = 'teachers';
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM " . $this->table);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE teacher_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function create($data) { /* ... insert ... */ }
    public function update($id, $data) { /* ... update ... */ }
    public function delete($id) { /* ... delete ... */ }
}
?>