<?php
// models/Gallery.php
require_once 'Database.php';

class Gallery {
    private $conn;
    private $table = 'gallery';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM " . $this->table . " ORDER BY image_id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // You can add create/delete methods for the admin panel later
}
?> 