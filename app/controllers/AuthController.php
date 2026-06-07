<?php
// app/controllers/AuthController.php

namespace App\Controllers;

use App\Models\User;
use App\Models\ActivityLog;

class AuthController extends Controller {
    private $userModel;
    private $logModel;

    public function __construct() {
        $this->userModel = new User();
        $this->logModel = new ActivityLog();
    }

    /**
     * Hiển thị và xử lý đăng nhập
     */
    public function login() {
        // Nếu đã đăng nhập thì về Dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=dashboard&action=index');
        }

        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = 'Vui lòng điền đầy đủ tên đăng nhập và mật khẩu!';
            } else {
                $user = $this->userModel->findByUsername($username);

                if ($user && password_verify($password, $user['PasswordHash'])) {
                    if ($user['Status'] === 'Active') {
                        // Thiết lập Session
                        $_SESSION['user_id'] = $user['UserID'];
                        $_SESSION['username'] = $user['Username'];
                        $_SESSION['user_fullname'] = $user['FullName'];
                        $_SESSION['user_role'] = $user['Role'];
                        $_SESSION['branch_id'] = $user['BranchID'];
                        $_SESSION['branch_name'] = $user['BranchName'];

                        // Ghi log
                        $this->logModel->log($user['UserID'], 'Đăng nhập', 'Đăng nhập vào hệ thống thành công.');

                        // Chuyển hướng
                        $this->redirect('index.php?controller=dashboard&action=index');
                    } else {
                        $error = 'Tài khoản của bạn đã bị khóa!';
                    }
                } else {
                    $error = 'Tên đăng nhập hoặc mật khẩu không chính xác!';
                }
            }
        }

        // Render trang đăng nhập, sử dụng layout public
        $this->render('auth/login', ['error' => $error], 'public');
    }

    /**
     * Đăng xuất hệ thống
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logModel->log($_SESSION['user_id'], 'Đăng xuất', 'Đăng xuất khỏi hệ thống.');
        }

        // Hủy session
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();

        $this->redirect('index.php?controller=auth&action=login');
    }

    /**
     * Đổi mật khẩu
     */
    public function changePassword() {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $error = 'Vui lòng điền đầy đủ các trường!';
            } elseif ($newPassword !== $confirmPassword) {
                $error = 'Mật khẩu mới và mật khẩu xác nhận không khớp!';
            } elseif (strlen($newPassword) < 6) {
                $error = 'Mật khẩu mới phải từ 6 ký tự trở lên!';
            } else {
                $userId = $_SESSION['user_id'];
                $user = $this->userModel->getById($userId);

                if ($user && password_verify($currentPassword, $user['PasswordHash'])) {
                    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    if ($this->userModel->updatePassword($userId, $newHash)) {
                        $this->logModel->log($userId, 'Đổi mật khẩu', 'Đổi mật khẩu cá nhân thành công.');
                        $success = 'Đổi mật khẩu thành công!';
                    } else {
                        $error = 'Lỗi hệ thống, vui lòng thử lại sau!';
                    }
                } else {
                    $error = 'Mật khẩu hiện tại không chính xác!';
                }
            }
        }

        $this->render('auth/change_password', [
            'pageTitle' => 'Đổi mật khẩu',
            'pageHeader' => 'Hệ thống - Đổi mật khẩu',
            'error' => $error,
            'success' => $success
        ], 'admin');
    }
}
