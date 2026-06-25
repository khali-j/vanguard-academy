<?php
// models/Announcement.php
require_once 'Database.php';

class Announcement {
    private $conn;
    private $table = 'announcements';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM " . $this->table . " ORDER BY date_created DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // create, update, delete methods for admin
}
?>