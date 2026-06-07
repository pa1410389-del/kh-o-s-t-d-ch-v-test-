<?php
// app/controllers/SurveyController.php

namespace App\Controllers;

use App\Models\Survey;
use App\Models\Branch;
use App\Models\ActivityLog;

class SurveyController extends Controller {
    private $surveyModel;
    private $branchModel;
    private $logModel;

    public function __construct() {
        $this->surveyModel = new Survey();
        $this->branchModel = new Branch();
        $this->logModel = new ActivityLog();
    }

    /**
     * Danh sách khảo sát
     */
    public function index() {
        // Phân quyền: BranchManager chỉ xem khảo sát chi nhánh mình hoặc khảo sát chung
        $branchId = ($_SESSION['user_role'] === 'SuperAdmin') ? null : $_SESSION['branch_id'];
        $surveys = $this->surveyModel->getAll($branchId);

        $this->render('surveys/index', [
            'pageTitle' => 'Danh sách khảo sát',
            'pageHeader' => 'Quản lý Khảo sát',
            'surveys' => $surveys
        ], 'admin');
    }

    /**
     * Giao diện tạo khảo sát mới
     */
    public function create() {
        $branches = [];
        if ($_SESSION['user_role'] === 'SuperAdmin') {
            $branches = $this->branchModel->getAll();
        }

        $this->render('surveys/create', [
            'pageTitle' => 'Tạo khảo sát mới',
            'pageHeader' => 'Tạo Khảo sát Mới',
            'branches' => $branches,
            'error' => ''
        ], 'admin');
    }

    /**
     * Xử lý tạo khảo sát
     */
    public function store() {
        $error = '';
        $title = trim($_POST['title'] ?? '');
        $title_en = trim($_POST['title_en'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $description_en = trim($_POST['description_en'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $status = intval($_POST['status'] ?? 0); // mặc định Draft (0)
        $themeColor = trim($_POST['theme_color'] ?? 'blue');
        $bannerLogo = trim($_POST['banner_logo'] ?? '');
        $thankYouMessage = trim($_POST['thank_you_message'] ?? '');
        
        // Gán BranchID: Nếu là Manager thì tự động lấy chi nhánh của họ, nếu Admin thì lấy từ form
        $branchId = ($_SESSION['user_role'] === 'SuperAdmin') ? ($_POST['branch_id'] ?: null) : $_SESSION['branch_id'];

        if (empty($title) || empty($startDate) || empty($endDate)) {
            $error = 'Vui lòng nhập đầy đủ các trường bắt buộc (*)!';
        } elseif (strtotime($startDate) > strtotime($endDate)) {
            $error = 'Ngày bắt đầu không thể lớn hơn ngày kết thúc!';
        } else {
            $surveyId = $this->surveyModel->create($title, $description, $startDate, $endDate, $status, $branchId, $title_en, $description_en, $themeColor, $bannerLogo, $thankYouMessage);
            if ($surveyId) {
                $this->logModel->log($_SESSION['user_id'], 'Tạo khảo sát', "Tạo khảo sát mới ID $surveyId: $title");
                // Chuyển hướng sang thiết lập câu hỏi của khảo sát này
                $this->redirect("index.php?controller=question&action=manage&survey_id=" . $surveyId);
            } else {
                $error = 'Lỗi hệ thống, vui lòng thử lại sau!';
            }
        }

        $branches = [];
        if ($_SESSION['user_role'] === 'SuperAdmin') {
            $branches = $this->branchModel->getAll();
        }

        $this->render('surveys/create', [
            'pageTitle' => 'Tạo khảo sát mới',
            'pageHeader' => 'Tạo Khảo sát Mới',
            'branches' => $branches,
            'error' => $error
        ], 'admin');
    }

    /**
     * Giao diện sửa khảo sát
     */
    public function edit() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $survey = $this->surveyModel->getById($id);

        if (!$survey) {
            die("Không tìm thấy khảo sát này!");
        }

        // Kiểm tra quyền (Manager chỉ được sửa khảo sát của chi nhánh mình)
        if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
            die("Bạn không có quyền sửa khảo sát này!");
        }

        $branches = [];
        if ($_SESSION['user_role'] === 'SuperAdmin') {
            $branches = $this->branchModel->getAll();
        }

        $this->render('surveys/edit', [
            'pageTitle' => 'Chỉnh sửa khảo sát',
            'pageHeader' => 'Chỉnh sửa Khảo sát',
            'survey' => $survey,
            'branches' => $branches,
            'error' => ''
        ], 'admin');
    }

    /**
     * Xử lý cập nhật khảo sát
     */
    public function update() {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $survey = $this->surveyModel->getById($id);

        if (!$survey) {
            die("Không tìm thấy khảo sát!");
        }

        // Kiểm tra quyền
        if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
            die("Bạn không có quyền sửa khảo sát này!");
        }

        $error = '';
        $title = trim($_POST['title'] ?? '');
        $title_en = trim($_POST['title_en'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $description_en = trim($_POST['description_en'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $status = intval($_POST['status'] ?? 0);
        $themeColor = trim($_POST['theme_color'] ?? 'blue');
        $bannerLogo = trim($_POST['banner_logo'] ?? '');
        $thankYouMessage = trim($_POST['thank_you_message'] ?? '');
        $branchId = ($_SESSION['user_role'] === 'SuperAdmin') ? ($_POST['branch_id'] ?: null) : $_SESSION['branch_id'];

        if (empty($title) || empty($startDate) || empty($endDate)) {
            $error = 'Vui lòng nhập đầy đủ các trường bắt buộc (*)!';
        } elseif (strtotime($startDate) > strtotime($endDate)) {
            $error = 'Ngày bắt đầu không thể lớn hơn ngày kết thúc!';
        } else {
            if ($this->surveyModel->update($id, $title, $description, $startDate, $endDate, $status, $branchId, $title_en, $description_en, $themeColor, $bannerLogo, $thankYouMessage)) {
                $this->logModel->log($_SESSION['user_id'], 'Cập nhật khảo sát', "Cập nhật khảo sát ID $id: $title (Trạng thái: $status)");
                $this->redirect('index.php?controller=survey&action=index');
            } else {
                $error = 'Lỗi hệ thống, vui lòng thử lại sau!';
            }
        }

        $branches = [];
        if ($_SESSION['user_role'] === 'SuperAdmin') {
            $branches = $this->branchModel->getAll();
        }

        $this->render('surveys/edit', [
            'pageTitle' => 'Chỉnh sửa khảo sát',
            'pageHeader' => 'Chỉnh sửa Khảo sát',
            'survey' => [
                'SurveyID' => $id,
                'Title' => $title,
                'Description' => $description,
                'StartDate' => $startDate,
                'EndDate' => $endDate,
                'Status' => $status,
                'BranchID' => $branchId
            ],
            'branches' => $branches,
            'error' => $error
        ], 'admin');
    }

    /**
     * Xóa mềm khảo sát (Chuyển Status -> 3)
     */
    public function delete() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $survey = $this->surveyModel->getById($id);

        if ($survey) {
            // Kiểm tra quyền
            if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
                die("Bạn không có quyền xóa khảo sát này!");
            }

            $this->surveyModel->softDelete($id);
            $this->logModel->log($_SESSION['user_id'], 'Xóa khảo sát', "Xóa mềm khảo sát ID $id: '$survey[Title]'");
        }

        $this->redirect('index.php?controller=survey&action=index');
    }

    /**
     * Thay đổi trạng thái khảo sát nhanh (Draft -> Open -> Closed)
     */
    public function changeStatus() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $status = isset($_GET['status']) ? intval($_GET['status']) : 0;
        
        $survey = $this->surveyModel->getById($id);
        if ($survey && in_array($status, [0, 1, 2])) {
            // Kiểm tra quyền
            if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
                die("Bạn không có quyền thay đổi trạng thái khảo sát này!");
            }

            $this->surveyModel->update($id, $survey['Title'], $survey['Description'], $survey['StartDate'], $survey['EndDate'], $status, $survey['BranchID']);
            
            $statusName = ($status === 1) ? 'Open' : (($status === 2) ? 'Closed' : 'Draft');
            $this->logModel->log($_SESSION['user_id'], 'Thay đổi trạng thái khảo sát', "Chuyển trạng thái khảo sát ID $id thành '$statusName'");
        }

        $this->redirect('index.php?controller=survey&action=index');
    }

    /**
     * Action public phục vụ quét QR Code theo RULES.md
     */
    public function view() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $branchId = isset($_GET['branch_id']) ? intval($_GET['branch_id']) : 0;
        $this->redirect("index.php?controller=response&action=survey&id=$id&branch_id=$branchId");
    }

    /**
     * Hiển thị mã QR Code của khảo sát theo từng chi nhánh
     */
    public function qrcode() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $survey = $this->surveyModel->getById($id);

        if (!$survey) {
            die("Không tìm thấy khảo sát!");
        }

        // Kiểm tra quyền
        if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
            die("Bạn không có quyền xem QR Code của khảo sát này!");
        }

        // Xác định danh sách chi nhánh cần sinh mã QR
        $branches = [];
        if ($survey['BranchID'] === null) {
            // Khảo sát hệ thống chung -> sinh mã cho toàn bộ các chi nhánh hoạt động
            $branches = $this->branchModel->getAll();
            $branches = array_filter($branches, function($b) { return $b['Status'] === 'Active'; });
        } else {
            // Khảo sát riêng của chi nhánh -> chỉ sinh cho chi nhánh đó
            $branch = $this->branchModel->getById($survey['BranchID']);
            if ($branch && $branch['Status'] === 'Active') {
                $branches = [$branch];
            }
        }

        // Chuẩn bị dữ liệu QR Codes dưới dạng SVG
        $qrCodes = [];
        
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST']; // Ví dụ: localhost:8000

        // Import thư viện php-qrcode
        $options = new \chillerlan\QRCode\QROptions([
            'outputType' => \chillerlan\QRCode\QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel'   => \chillerlan\QRCode\QRCode::ECC_M,
            'addQuietzone' => true,
            'imageBase64'  => false,
            'outputBase64' => false,
        ]);
        $qrcodeGenerator = new \chillerlan\QRCode\QRCode($options);

        foreach ($branches as $b) {
            $url = "{$protocol}://{$host}/index.php?controller=survey&action=view&id={$survey['SurveyID']}&branch_id={$b['BranchID']}";
            
            // Render SVG string
            $svgString = $qrcodeGenerator->render($url);
            
            $qrCodes[] = [
                'branch' => $b,
                'url' => $url,
                'svg' => $svgString
            ];
        }

        $this->render('surveys/qrcode', [
            'pageTitle' => 'Mã QR Khảo sát',
            'pageHeader' => 'Mã QR Khảo sát',
            'survey' => $survey,
            'qrCodes' => $qrCodes
        ], 'admin');
    }
}
