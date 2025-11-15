<?php
class LecturerModel {
    private $db;

    public function __construct() {
        $this->db = new Database; // Inisialisasi koneksi
    }

    // Ambil semua data (JOIN dengan department)
    public function getAllLecturers() {
        $this->db->query("
            SELECT lecturers.*, departments.name as department_name 
            FROM lecturers 
            LEFT JOIN departments ON lecturers.department_id = departments.id
        ");
        return $this->db->resultSet();
    }

    // Ambil data by ID
    public function getLecturerById($id) {
        $this->db->query("SELECT * FROM lecturers WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Tambah data
    public function createLecturer($data) {
        $this->db->query("INSERT INTO lecturers (name, nidn, phone, join_date, department_id) VALUES (:name, :nidn, :phone, :join_date, :department_id)");
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':nidn', $data['nidn']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':join_date', $data['join_date']);
        $this->db->bind(':department_id', $data['department_id']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // Update data
    public function updateLecturer($data) {
        $this->db->query("UPDATE lecturers SET name = :name, nidn = :nidn, phone = :phone, join_date = :join_date, department_id = :department_id WHERE id = :id");
        
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':nidn', $data['nidn']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':join_date', $data['join_date']);
        $this->db->bind(':department_id', $data['department_id']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // Hapus data
    public function deleteLecturer($id) {
        $this->db->query("DELETE FROM lecturers WHERE id = :id");
        $this->db->bind(':id', $id);
        
        $this->db->execute();
        return $this->db->rowCount();
    }
}
?>