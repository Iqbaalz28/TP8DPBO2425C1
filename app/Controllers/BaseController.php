<?php
class BaseController {
    public function view($view, $data = []) {
        // Ekstrak data agar bisa diakses sebagai variabel di view
        extract($data);
        
        // Panggil header
        require_once '../app/Views/layouts/header.php';
        // Panggil view
        require_once '../app/Views/' . $view . '.php';
        // Panggil footer
        require_once '../app/Views/layouts/footer.php';
    }

    public function redirect($url) {
        header('Location: ' . BASE_URL . $url);
        exit;
    }
}
?>