<?php
// app/controllers/UserController.php

namespace App\Controllers;

use App\Models\User;
use App\Models\Branch;
use App\Models\ActivityLog;

class UserController extends Controller {
    private $userModel;
    private $branchModel;
    private $logModel;

    public function __construct() {
        $this->userModel = new User();
        $this->branchModel = new Branch();
        $this->logModel = new ActivityLog();
    }

    /**
     * Danh sách người dùng
     */
    public function index() {
        $users = $this->userModel->getAll();
        
        $this->render('users/index', [
            'pageTitle' => 'Quản lý tài khoản',
            'pageHeader' => 'Quản lý Tài khoản',
            'users' => $users
        ], 'admin');
    }

    /**
     * Giao diện thêm người dùng
     */
    public function create() {
        $branches = $this->branchModel->getAll();
        
        $this->render('users/create', [
            'pageTitle' => 'Thêm tài khoản mới',
            'pageHeader' => 'Tạo Tài khoản',
            'branches' => $branches,
            'error' => ''
        ], 'admin');
    }

    /**
     * Xử lý thêm người dùng
     */
    public function store() {
        $error = '';
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullName = trim($_POST['fullname'] ?? '');
        $role = $_POST['role'] ?? 'BranchManager';
        $branchId = isset($_POST['branch_id']) && $_POST['branch_id'] !== '' ? intval($_POST['branch_id']) : null;

        if (empty($username) || empty($password) || empty($fullName)) {
            $error = 'Vui lòng điền đầy đủ thông tin bắt buộc (*)!';
        } elseif (strlen($password) < 6) {
            $error = 'Mật khẩu phải từ 6 ký tự trở lên!';
        } else {
            // Kiểm tra trùng username
            if ($this->userModel->findByUsername($username)) {
                $error = 'Tên đăng nhập này đã được sử dụng!';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($this->userModel->create($username, $hash, $fullName, $role, $branchId)) {
                    $this->logModel->log($_SESSION['user_id'], 'Tạo tài khoản', "Tạo tài khoản người dùng mới: $username ($role)");
                    $this->redirect('index.php?controller=user&action=index');
                } else {
                    $error = 'Lỗi hệ thống, vui lòng thử lại sau!';
                }
            }
        }

        $branches = $this->branchModel->getAll();
        $this->render('users/create', [
            'pageTitle' => 'Thêm tài khoản mới',
            'pageHeader' => 'Tạo Tài khoản',
            'branches' => $branches,
            'error' => $error
        ], 'admin');
    }

    /**
     * Giao diện sửa người dùng
     */
    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $user = $this->userModel->getById($id);

        if (!$user) {
            die("Không tìm thấy tài khoản này!");
        }

        $branches = $this->branchModel->getAll();

        $this->render('users/edit', [
            'pageTitle' => 'Sửa tài khoản',
            'pageHeader' => 'Cập nhật Tài khoản',
            'user' => $user,
            'branches' => $branches,
            'error' => ''
        ], 'admin');
    }

    /**
     * Xử lý cập nhật người dùng
     */
    public function update() {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $user = $this->userModel->getById($id);

        if (!$user) {
            die("Không tìm thấy tài khoản!");
        }

        $error = '';
        $fullName = trim($_POST['fullname'] ?? '');
        $role = $_POST['role'] ?? 'BranchManager';
        $branchId = isset($_POST['branch_id']) && $_POST['branch_id'] !== '' ? intval($_POST['branch_id']) : null;
        $status = $_POST['status'] ?? 'Active';

        if (empty($fullName)) {
            $error = 'Họ tên không được để trống!';
        } else {
            // Admin không được gán chi nhánh
            if ($role === 'SuperAdmin') {
                $branchId = null;
            }

            if ($this->userModel->update($id, $fullName, $role, $branchId, $status)) {
                $this->logModel->log($_SESSION['user_id'], 'Cập nhật tài khoản', "Cập nhật tài khoản ID $id: $user[Username] ($role - $status)");
                $this->redirect('index.php?controller=user&action=index');
            } else {
                $error = 'Lỗi hệ thống, vui lòng thử lại sau!';
            }
        }

        $branches = $this->branchModel->getAll();
        $this->render('users/edit', [
            'pageTitle' => 'Sửa tài khoản',
            'pageHeader' => 'Cập nhật Tài khoản',
            'user' => [
                'UserID' => $id,
                'Username' => $user['Username'],
                'FullName' => $fullName,
                'Role' => $role,
                'BranchID' => $branchId,
                'Status' => $status
            ],
            'branches' => $branches,
            'error' => $error
        ], 'admin');
    }
}
