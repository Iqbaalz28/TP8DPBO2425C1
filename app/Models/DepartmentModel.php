<?php
class DepartmentModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllDepartments() {
        $this->db->query("SELECT * FROM departments");
        return $this->db->resultSet();
    }

    public function getDepartmentById($id) {
        $this->db->query("SELECT * FROM departments WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function createDepartment($data) {
        $this->db->query("INSERT INTO departments (name, head_of_department) VALUES (:name, :head_of_department)");
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':head_of_department', $data['head_of_department']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateDepartment($data) {
        $this->db->query("UPDATE departments SET name = :name, head_of_department = :head_of_department WHERE id = :id");
        
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':head_of_department', $data['head_of_department']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function deleteDepartment($id) {
        $this->db->query("DELETE FROM departments WHERE id = :id");
        $this->db->bind(':id', $id);
        
        $this->db->execute();
        return $this->db->rowCount();
    }
}
?>