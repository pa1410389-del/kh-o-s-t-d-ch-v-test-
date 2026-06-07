<?php
// app/controllers/Controller.php

namespace App\Controllers;

abstract class Controller {
    /**
     * Render một view với layout tương ứng
     * 
     * @param string $view Tên file view (ví dụ: 'auth/login')
     * @param array $data Dữ liệu truyền sang view
     * @param string $layout Tên layout dùng chung ('admin' hoặc 'public')
     */
    protected function render($view, $data = [], $layout = 'admin') {
        // Trích xuất dữ liệu thành các biến cục bộ
        extract($data);

        // Đường dẫn file view
        $viewFile = ROOT_DIR . '/app/views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            die("View '$view' không tìm thấy tại: $viewFile");
        }

        // Bắt đầu lưu buffer nội dung view
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Load layout và truyền $content vào layout
        $layoutFile = ROOT_DIR . '/app/views/layouts/' . $layout . '.php';

        if (!file_exists($layoutFile)) {
            die("Layout '$layout' không tìm thấy tại: $layoutFile");
        }

        require $layoutFile;
    }

    /**
     * Điều hướng sang trang khác
     * 
     * @param string $url
     */
    protected function redirect($url) {
        header("Location: " . $url);
        exit();
    }
}
