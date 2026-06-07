<?php
// app/controllers/BranchController.php

namespace App\Controllers;

use App\Models\Branch;
use App\Models\ActivityLog;

class BranchController extends Controller {
    private $branchModel;
    private $logModel;

    public function __construct() {
        $this->branchModel = new Branch();
        $this->logModel = new ActivityLog();
    }

    /**
     * Hiển thị danh sách chi nhánh
     */
    public function index() {
        $branches = $this->branchModel->getAll();
        
        $this->render('branches/index', [
            'pageTitle' => 'Danh sách chi nhánh',
            'pageHeader' => 'Quản lý Chi nhánh',
            'branches' => $branches
        ], 'admin');
    }

    /**
     * Giao diện thêm chi nhánh
     */
    public function create() {
        $this->render('branches/create', [
            'pageTitle' => 'Thêm chi nhánh mới',
            'pageHeader' => 'Thêm Chi nhánh Mới',
            'error' => ''
        ], 'admin');
    }

    /**
     * Xử lý thêm chi nhánh
     */
    public function store() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['branch_name'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if (empty($name)) {
                $error = 'Tên chi nhánh không được để trống!';
            } else {
                if ($this->branchModel->create($name, $address, $phone, $email)) {
                    $this->logModel->log($_SESSION['user_id'], 'Thêm chi nhánh', "Thêm chi nhánh mới: $name");
                    $this->redirect('index.php?controller=branch&action=index');
                } else {
                    $error = 'Lỗi hệ thống, vui lòng thử lại sau!';
                }
            }
        }
        
        $this->render('branches/create', [
            'pageTitle' => 'Thêm chi nhánh mới',
            'pageHeader' => 'Thêm Chi nhánh Mới',
            'error' => $error
        ], 'admin');
    }

    /**
     * Giao diện chỉnh sửa chi nhánh
     */
    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $branch = $this->branchModel->getById($id);

        if (!$branch) {
            die("Không tìm thấy chi nhánh này!");
        }

        $this->render('branches/edit', [
            'pageTitle' => 'Sửa chi nhánh',
            'pageHeader' => 'Chỉnh sửa Chi nhánh',
            'branch' => $branch,
            'error' => ''
        ], 'admin');
    }

    /**
     * Xử lý cập nhật chi nhánh
     */
    public function update() {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $branch = $this->branchModel->getById($id);

        if (!$branch) {
            die("Không tìm thấy chi nhánh này!");
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['branch_name'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $status = $_POST['status'] ?? 'Active';

            if (empty($name)) {
                $error = 'Tên chi nhánh không được để trống!';
            } else {
                if ($this->branchModel->update($id, $name, $address, $phone, $email, $status)) {
                    $this->logModel->log($_SESSION['user_id'], 'Cập nhật chi nhánh', "Cập nhật chi nhánh ID $id: $name ($status)");
                    $this->redirect('index.php?controller=branch&action=index');
                } else {
                    $error = 'Lỗi hệ thống, vui lòng thử lại sau!';
                }
            }
        }

        $this->render('branches/edit', [
            'pageTitle' => 'Sửa chi nhánh',
            'pageHeader' => 'Chỉnh sửa Chi nhánh',
            'branch' => [
                'BranchID' => $id,
                'BranchName' => $_POST['branch_name'] ?? $branch['BranchName'],
                'Address' => $_POST['address'] ?? $branch['Address'],
                'Phone' => $_POST['phone'] ?? $branch['Phone'],
                'Email' => $_POST['email'] ?? $branch['Email'],
                'Status' => $_POST['status'] ?? $branch['Status']
            ],
            'error' => $error
        ], 'admin');
    }

    /**
     * Bật/Tắt trạng thái hoạt động của chi nhánh
     */
    public function toggleStatus() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $branch = $this->branchModel->getById($id);

        if ($branch) {
            $this->branchModel->toggleStatus($id, $branch['Status']);
            $newStatus = ($branch['Status'] === 'Active') ? 'Inactive' : 'Active';
            $this->logModel->log($_SESSION['user_id'], 'Thay đổi trạng thái chi nhánh', "Thay đổi trạng thái chi nhánh '$branch[BranchName]' thành '$newStatus'");
        }

        $this->redirect('index.php?controller=branch&action=index');
    }

    /**
     * Hiển thị mã QR Code của Chi nhánh (dẫn đến danh sách khảo sát của chi nhánh)
     */
    public function qrcode() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $branch = $this->branchModel->getById($id);

        if (!$branch || $branch['Status'] !== 'Active') {
            die("Không tìm thấy chi nhánh hoạt động!");
        }

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];

        $url = "{$protocol}://{$host}/index.php?controller=response&action=branch&branch_id={$branch['BranchID']}";

        // Sinh mã QR
        $options = new \chillerlan\QRCode\QROptions([
            'outputType' => \chillerlan\QRCode\QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel'   => \chillerlan\QRCode\QRCode::ECC_M,
            'addQuietzone' => true,
            'imageBase64'  => false,
            'outputBase64' => false,
        ]);
        $qrcodeGenerator = new \chillerlan\QRCode\QRCode($options);
        $svgString = $qrcodeGenerator->render($url);

        $this->render('branches/qrcode', [
            'pageTitle' => 'Mã QR Chi nhánh',
            'pageHeader' => 'Mã QR Chi nhánh',
            'branch' => $branch,
            'url' => $url,
            'svg' => $svgString
        ], 'admin');
    }
}
