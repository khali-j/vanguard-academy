<?php
// models/Student.php
require_once 'Database.php';

class Student {
    private $conn;
    private $table = 'students';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
            (full_name, gender, age, educational_level, school_name, grade, parent_name, parent_phone, student_phone, email, address, english_level, session, emergency_contact, registration_date, notes)
            VALUES (:full_name, :gender, :age, :edu_level, :school, :grade, :parent_name, :parent_phone, :student_phone, :email, :address, :english_level, :session, :emergency, :reg_date, :notes)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function getAll($filters = []) {
        $query = "SELECT * FROM " . $this->table . " WHERE 1=1";
        $params = [];
        if (!empty($filters['session'])) {
            $query .= " AND session = :session";
            $params['session'] = $filters['session'];
        }
        if (!empty($filters['english_level'])) {
            $query .= " AND english_level = :level";
            $params['level'] = $filters['english_level'];
        }
        if (!empty($filters['search'])) {
            $query .= " AND (full_name LIKE :search OR email LIKE :search2)";
            $params['search'] = "%{$filters['search']}%";
            $params['search2'] = "%{$filters['search']}%";
        }
        $query .= " ORDER BY registration_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE student_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $data['id'] = $id;
        $query = "UPDATE " . $this->table . " SET
            full_name = :full_name, gender = :gender, age = :age,
            educational_level = :edu_level, school_name = :school, grade = :grade,
            parent_name = :parent_name, parent_phone = :parent_phone,
            student_phone = :student_phone, email = :email, address = :address,
            english_level = :english_level, session = :session,
            emergency_contact = :emergency, notes = :notes
            WHERE student_id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE student_id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    public function countAll() {
        $stmt = $this->conn->query("SELECT COUNT(*) FROM " . $this->table);
        return $stmt->fetchColumn();
    }

    public function countByGender($gender) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM " . $this->table . " WHERE gender = :gender");
        $stmt->execute(['gender' => $gender]);
        return $stmt->fetchColumn();
    }

    public function countBySession($session) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM " . $this->table . " WHERE session = :session");
        $stmt->execute(['session' => $session]);
        return $stmt->fetchColumn();
    }
}
?>