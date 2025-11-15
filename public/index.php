<?php
// Mulai session jika perlu
if (!session_id()) session_start();

// Load semua file inti
require_once '../config/Config.php';
require_once '../config/Database.php';
require_once '../app/Controllers/BaseController.php';

// Logika Router Sederhana
$url = isset($_GET['url']) ? $_GET['url'] : 'lecturer/index'; // Default ke Lecturer
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$urlParts = explode('/', $url);

// Tentukan Controller
$controllerName = !empty($urlParts[0]) ? ucwords($urlParts[0]) . 'Controller' : 'LecturerController';
$controllerFile = '../app/Controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controllerName)) {
        $controller = new $controllerName;

        // Tentukan Method
        $methodName = isset($urlParts[1]) ? $urlParts[1] : 'index';

        if (method_exists($controller, $methodName)) {
            // Tentukan Parameter
            unset($urlParts[0], $urlParts[1]);
            $params = $urlParts ? array_values($urlParts) : [];
            
            // Panggil controller, method, dan kirim parameter
            call_user_func_array([$controller, $methodName], $params);
        } else {
            echo "404 - Method '$methodName' not found in $controllerName";
        }
    } else {
        echo "404 - Class '$controllerName' not found in $controllerFile";
    }
} else {
    echo "404 - Controller '$controllerName' not found";
}
?>