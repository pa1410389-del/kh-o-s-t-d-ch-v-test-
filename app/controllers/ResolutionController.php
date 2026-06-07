<?php
// app/controllers/ResolutionController.php

namespace App\Controllers;

use App\Models\FeedbackResolution;
use App\Models\Branch;
use App\Models\Survey;
use App\Models\Report;
use App\Models\ActivityLog;

class ResolutionController extends Controller {
    private $resolutionModel;
    private $branchModel;
    private $surveyModel;
    private $reportModel;
    private $logModel;

    public function __construct() {
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }

        $this->resolutionModel = new FeedbackResolution();
        $this->branchModel = new Branch();
        $this->surveyModel = new Survey();
        $this->reportModel = new Report();
        $this->logModel = new ActivityLog();
    }

    /**
     * Liệt kê các ticket khiếu nại
     */
    public function index() {
        $branchId = ($_SESSION['user_role'] === 'SuperAdmin') ? null : $_SESSION['branch_id'];

        $filters = [
            'status' => $_GET['status'] ?? '',
            'branch_id' => $branchId ?: ($_GET['branch_id'] ?? ''),
            'survey_id' => $_GET['survey_id'] ?? ''
        ];

        $tickets = $this->resolutionModel->getAll($filters);
        
        $branches = [];
        if ($_SESSION['user_role'] === 'SuperAdmin') {
            $branches = $this->branchModel->getAll();
        }
        
        $surveys = $this->surveyModel->getAll($branchId);

        $success = $_SESSION['reso_success'] ?? '';
        unset($_SESSION['reso_success']);
        
        $error = $_SESSION['reso_error'] ?? '';
        unset($_SESSION['reso_error']);

        $this->render('resolutions/index', [
            'pageTitle' => 'Xử lý khiếu nại',
            'pageHeader' => 'Xử lý Khiếu nại / Phản hồi xấu',
            'tickets' => $tickets,
            'branches' => $branches,
            'surveys' => $surveys,
            'filters' => $filters,
            'success' => $success,
            'error' => $error
        ], 'admin');
    }

    /**
     * Giao diện cập nhật xử lý khiếu nại
     */
    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $ticket = $this->resolutionModel->getById($id);

        if (!$ticket) {
            die("Không tìm thấy khiếu nại!");
        }

        // Kiểm tra phân quyền chi nhánh
        if ($_SESSION['user_role'] === 'BranchManager' && $ticket['BranchID'] != $_SESSION['branch_id']) {
            die("Bạn không có quyền xử lý khiếu nại của chi nhánh khác!");
        }

        // Lấy câu hỏi và chi tiết câu trả lời của response này
        $answers = $this->reportModel->getAnswersByResponse($ticket['ResponseID']);

        $this->render('resolutions/edit', [
            'pageTitle' => 'Chi tiết xử lý phản hồi',
            'pageHeader' => 'Chi tiết Xử lý Phản hồi',
            'ticket' => $ticket,
            'answers' => $answers
        ], 'admin');
    }

    /**
     * Thực hiện cập nhật xử lý
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=resolution&action=index');
        }

        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $status = $_POST['status'] ?? 'Pending';
        $notes = trim($_POST['notes'] ?? '');

        $ticket = $this->resolutionModel->getById($id);
        if (!$ticket) {
            $_SESSION['reso_error'] = 'Không tìm thấy khiếu nại!';
            $this->redirect('index.php?controller=resolution&action=index');
        }

        if ($_SESSION['user_role'] === 'BranchManager' && $ticket['BranchID'] != $_SESSION['branch_id']) {
            $_SESSION['reso_error'] = 'Bạn không có quyền xử lý khiếu nại của chi nhánh này!';
            $this->redirect('index.php?controller=resolution&action=index');
        }

        try {
            $this->resolutionModel->update($id, $status, $notes, $_SESSION['user_id']);

            $this->logModel->log(
                $_SESSION['user_id'],
                'Xử lý khiếu nại',
                "Cập nhật trạng thái khiếu nại ID $id thành '$status'. Ghi chú: '$notes'"
            );

            $_SESSION['reso_success'] = 'Cập nhật trạng thái xử lý phản hồi thành công!';
        } catch (\Exception $e) {
            $_SESSION['reso_error'] = 'Lỗi hệ thống khi cập nhật khiếu nại: ' . $e->getMessage();
        }

        $this->redirect('index.php?controller=resolution&action=index');
    }
}
