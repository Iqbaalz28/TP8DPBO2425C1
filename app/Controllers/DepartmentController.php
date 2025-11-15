<?php
require_once '../app/Models/DepartmentModel.php'; 

class DepartmentController extends BaseController {
    private $departmentModel;

    public function __construct() {
        $this->departmentModel = new DepartmentModel();
    }

    // URL: /department/index
    public function index() {
        $data = [
            'title' => 'Daftar Jurusan',
            'departments' => $this->departmentModel->getAllDepartments()
        ];
        $this->view('department/index', $data);
    }

    // URL: /department/create (menampilkan form)
    public function create() {
        $data = [
            'title' => 'Tambah Jurusan'
        ];
        $this->view('department/create', $data);
    }

    // URL: /department/store (proses simpan)
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->departmentModel->createDepartment($_POST)) {
                $this->redirect('/department');
            } else {
                echo "Gagal menambah data.";
            }
        }
    }

    // URL: /department/edit/1 (menampilkan form)
    public function edit($id) {
        $data = [
            'title' => 'Edit Jurusan',
            'department' => $this->departmentModel->getDepartmentById($id)
        ];
        $this->view('department/edit', $data);
    }

    // URL: /department/update (proses update)
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->departmentModel->updateDepartment($_POST)) {
                $this->redirect('/department');
            } else {
                echo "Gagal mengubah data.";
            }
        }
    }

    // URL: /department/delete/1 (proses hapus)
    public function delete($id) {
        if ($this->departmentModel->deleteDepartment($id)) {
            $this->redirect('/department');
        } else {
            echo "Gagal menghapus data.";
        }
    }
}
?>