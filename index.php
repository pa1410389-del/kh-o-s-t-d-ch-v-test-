<?php
// index.php

// Khởi động session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Định nghĩa các hằng số đường dẫn
define('ROOT_DIR', __DIR__);
define('APP_DIR', ROOT_DIR . '/app');

// Autoload composer
if (file_exists(ROOT_DIR . '/vendor/autoload.php')) {
    require_once ROOT_DIR . '/vendor/autoload.php';
} else {
    // Fallback if vendor not generated yet
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        $base_dir = APP_DIR . '/';
        
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }
        
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        
        if (file_exists($file)) {
            require $file;
        }
    });
}

// Load CSDL
require_once ROOT_DIR . '/config/database.php';

// Xử lý controller và action từ URL
$controllerParam = isset($_GET['controller']) ? $_GET['controller'] : 'dashboard';
$actionParam = isset($_GET['action']) ? $_GET['action'] : 'index';

// Chuyển đổi tên controller thành Tên Class chuẩn (ví dụ: branch -> App\Controllers\BranchController)
$controllerName = 'App\\Controllers\\' . ucfirst($controllerParam) . 'Controller';
$actionName = $actionParam;

// Danh sách các action công khai (không cần đăng nhập)
// Trang làm khảo sát dành cho khách hàng là public
$publicRoutes = [
    'auth' => ['login'],
    'response' => ['survey', 'submit', 'thanks', 'branch'],
    'survey' => ['view']
];

$isPublic = isset($publicRoutes[$controllerParam]) && in_array($actionParam, $publicRoutes[$controllerParam]);

// Kiểm tra đăng nhập
if (!$isPublic && !isset($_SESSION['user_id'])) {
    header("Location: index.php?controller=auth&action=login");
    exit();
}

// Kiểm tra phân quyền (SuperAdmin vs BranchManager)
if (isset($_SESSION['user_id'])) {
    $userRole = $_SESSION['user_role'] ?? 'BranchManager';
    
    // Các controller chỉ dành riêng cho SuperAdmin
    $superAdminOnlyControllers = ['branch', 'user', 'setting', 'logs'];
    
    if (in_array($controllerParam, $superAdminOnlyControllers) && $userRole !== 'SuperAdmin') {
        // Trả về trang báo lỗi không có quyền
        die("Bạn không có quyền truy cập chức năng này!");
    }
}

// Dispatcher: Khởi tạo controller và gọi action
if (class_exists($controllerName)) {
    $controller = new $controllerName();
    if (method_exists($controller, $actionName)) {
        // Thực thi action
        $controller->$actionName();
    } else {
        http_response_code(404);
        die("Hành động '$actionName' không tồn tại trong controller '$controllerParam'!");
    }
} else {
    http_response_code(404);
    die("Trang bạn yêu cầu không tồn tại (Controller '$controllerName' không tìm thấy)!");
}
