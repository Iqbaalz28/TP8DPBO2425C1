<?php
require_once '../app/Models/LecturerModel.php';
require_once '../app/Models/DepartmentModel.php'; 

class LecturerController extends BaseController {
    private $lecturerModel;
    private $departmentModel;

    public function __construct() {
        $this->lecturerModel = new LecturerModel();
        $this->departmentModel = new DepartmentModel(); // Untuk dropdown
    }

    // URL: /lecturer/index
    public function index() {
        $data = [
            'title' => 'Daftar Dosen',
            'lecturers' => $this->lecturerModel->getAllLecturers()
        ];
        $this->view('lecturer/index', $data);
    }

    // URL: /lecturer/create (menampilkan form)
    public function create() {
        $data = [
            'title' => 'Tambah Dosen',
            'departments' => $this->departmentModel->getAllDepartments()
        ];
        $this->view('lecturer/create', $data);
    }

    // URL: /lecturer/store (proses simpan)
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->lecturerModel->createLecturer($_POST)) {
                $this->redirect('/lecturer');
            } else {
                echo "Gagal menambah data.";
            }
        }
    }

    // URL: /lecturer/edit/1 (menampilkan form)
    public function edit($id) {
        $data = [
            'title' => 'Edit Dosen',
            'lecturer' => $this->lecturerModel->getLecturerById($id),
            'departments' => $this->departmentModel->getAllDepartments()
        ];
        $this->view('lecturer/edit', $data);
    }

    // URL: /lecturer/update (proses update)
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->lecturerModel->updateLecturer($_POST)) {
                $this->redirect('/lecturer');
            } else {
                echo "Gagal mengubah data.";
            }
        }
    }

    // URL: /lecturer/delete/1 (proses hapus)
    public function delete($id) {
        if ($this->lecturerModel->deleteLecturer($id)) {
            $this->redirect('/lecturer');
        } else {
            echo "Gagal menghapus data.";
        }
    }
}
?>