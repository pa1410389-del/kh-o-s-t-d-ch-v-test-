<?php
// app/controllers/ResponseController.php

namespace App\Controllers;

use App\Models\Survey;
use App\Models\Branch;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Response;
use App\Models\Setting;
use Exception;

class ResponseController extends Controller {
    private $surveyModel;
    private $branchModel;
    private $questionModel;
    private $optionModel;
    private $responseModel;
    private $settingModel;

    public function __construct() {
        $this->surveyModel = new Survey();
        $this->branchModel = new Branch();
        $this->questionModel = new Question();
        $this->optionModel = new QuestionOption();
        $this->responseModel = new Response();
        $this->settingModel = new Setting();
    }

    /**
     * Hiển thị Form làm khảo sát dành cho Khách hàng
     */
    public function survey() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $branchId = isset($_GET['branch_id']) ? intval($_GET['branch_id']) : 0;

        // Xử lý thiết lập ngôn ngữ
        if (isset($_GET['lang'])) {
            $lang = $_GET['lang'] === 'en' ? 'en' : 'vi';
            $_SESSION['lang'] = $lang;
        }
        $currentLang = $_SESSION['lang'] ?? 'vi';

        // 1. Kiểm tra tồn tại khảo sát và chi nhánh
        $survey = $this->surveyModel->getById($id);
        $branch = $this->branchModel->getById($branchId);

        if (!$survey) {
            $this->showErrorPage("Khảo sát không tồn tại hoặc đã bị xóa!");
            return;
        }

        if (!$branch || $branch['Status'] !== 'Active') {
            $this->showErrorPage("Chi nhánh không hợp lệ hoặc đang tạm ngưng hoạt động!");
            return;
        }

        // Kiểm tra phạm vi khảo sát (Nếu khảo sát có gán chi nhánh cụ thể, khách quét phải khớp chi nhánh đó)
        if ($survey['BranchID'] !== null && $survey['BranchID'] != $branchId) {
            $this->showErrorPage("Khảo sát này không áp dụng cho chi nhánh hiện tại!");
            return;
        }

        // 2. Kiểm tra trạng thái và thời gian diễn ra
        if ($survey['Status'] !== 1) {
            $this->showErrorPage("Khảo sát này chưa được kích hoạt hoặc đã tạm đóng!");
            return;
        }

        $now = time();
        $start = strtotime($survey['StartDate']);
        $end = strtotime($survey['EndDate']);

        if ($now < $start) {
            $this->showErrorPage("Khảo sát này chưa đến thời gian bắt đầu (Kế hoạch: " . date('d/m/Y', $start) . ")!");
            return;
        }

        if ($now > $end) {
            $this->showErrorPage("Khảo sát này đã kết thúc thời gian thu nhận phản hồi (Hạn cuối: " . date('d/m/Y', $end) . ")!");
            return;
        }

        // 3. Kiểm tra chống spam (nếu cấu hình ALLOW_DUPLICATE_RESPONSE = 0)
        $allowDuplicate = intval($this->settingModel->getVal('ALLOW_DUPLICATE_RESPONSE', '0'));
        $cookieToken = $_COOKIE['survey_cookie_token'] ?? '';
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        if ($allowDuplicate === 0 && !empty($cookieToken)) {
            $isSpam = $this->responseModel->checkDuplicate($id, $branchId, $ipAddress, $cookieToken);
            if ($isSpam) {
                if ($currentLang === 'en') {
                    $this->showErrorPage("You have already submitted a response for this survey! Thank you for your feedback.", "Thank You!");
                } else {
                    $this->showErrorPage("Bạn đã thực hiện gửi phản hồi cho cuộc khảo sát này rồi! Cảm ơn ý kiến của bạn.", "Xin cảm ơn!");
                }
                return;
            }
        }

        // 4. Lấy danh sách câu hỏi
        $questions = $this->questionModel->getBySurveyId($id);
        foreach ($questions as &$q) {
            if ($q['QuestionType'] === 'SingleChoice' || $q['QuestionType'] === 'MultipleChoice') {
                $q['options'] = $this->optionModel->getByQuestionId($q['QuestionID']);
            }
        }

        // Render giao diện khách hàng bằng layout public
        $this->render('responses/survey_form', [
            'pageTitle' => $currentLang === 'en' && !empty($survey['Title_EN']) ? $survey['Title_EN'] : $survey['Title'],
            'survey' => $survey,
            'branch' => $branch,
            'questions' => $questions,
            'currentLang' => $currentLang
        ], 'public');
    }

    /**
     * Xử lý nhận câu trả lời từ Form gửi lên
     */
    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
        }

        $surveyId = isset($_POST['survey_id']) ? intval($_POST['survey_id']) : 0;
        $branchId = isset($_POST['branch_id']) ? intval($_POST['branch_id']) : 0;

        $survey = $this->surveyModel->getById($surveyId);
        $branch = $this->branchModel->getById($branchId);

        if (!$survey || !$branch || $survey['Status'] !== 1) {
            $this->showErrorPage("Thông tin khảo sát hoặc chi nhánh không hợp lệ!");
            return;
        }

        // 1. Quản lý Cookie token để chống spam
        $cookieToken = $_COOKIE['survey_cookie_token'] ?? '';
        if (empty($cookieToken)) {
            $cookieToken = 'tk_' . uniqid('', true) . bin2hex(random_bytes(16));
            // Lưu cookie 1 năm
            setcookie('survey_cookie_token', $cookieToken, time() + (3600 * 24 * 365), "/");
        }

        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        // Kiểm tra chống spam lần nữa
        $allowDuplicate = intval($this->settingModel->getVal('ALLOW_DUPLICATE_RESPONSE', '0'));
        if ($allowDuplicate === 0) {
            $isSpam = $this->responseModel->checkDuplicate($surveyId, $branchId, $ipAddress, $cookieToken);
            if ($isSpam) {
                $this->showErrorPage("Hệ thống ghi nhận bạn đã tham gia khảo sát này trước đó rồi!", "Cảnh báo trùng lặp");
                return;
            }
        }

        // 2. Thu thập câu trả lời
        $questions = $this->questionModel->getBySurveyId($surveyId);
        $answers = []; // cấu trúc: [q_id => ['type' => ..., 'value' => ...]]

        foreach ($questions as $q) {
            $qId = $q['QuestionID'];
            $type = $q['QuestionType'];
            $value = null;

            if ($type === 'SingleChoice' || $type === 'MultipleChoice' || $type === 'Rating' || $type === 'Text') {
                $value = $_POST['answers'][$qId] ?? null;
            }

            $answers[$qId] = [
                'type' => $type,
                'value' => $value
            ];
        }

        // 3. Ghi vào CSDL
        try {
            $this->responseModel->create($surveyId, $branchId, $ipAddress, $cookieToken, $answers);
            // Chuyển hướng sang trang cảm ơn
            $this->redirect('index.php?controller=response&action=thanks&survey_id=' . $surveyId);
        } catch (Exception $e) {
            $this->showErrorPage("Lỗi hệ thống khi lưu câu trả lời: " . $e->getMessage());
        }
    }

    /**
     * Trang chủ chi nhánh - Hiển thị danh sách khảo sát của chi nhánh đó
     */
    public function branch() {
        $branchId = isset($_GET['branch_id']) ? intval($_GET['branch_id']) : 0;
        $branch = $this->branchModel->getById($branchId);

        if (!$branch || $branch['Status'] !== 'Active') {
            $this->showErrorPage("Chi nhánh không hợp lệ hoặc đang tạm ngưng hoạt động!");
            return;
        }

        // Lấy danh sách khảo sát đang hoạt động tại chi nhánh này
        $surveys = $this->surveyModel->getActiveSurveysForBranch($branchId);

        $this->render('responses/branch', [
            'pageTitle' => "Chào mừng quý khách - " . $branch['BranchName'],
            'branch' => $branch,
            'surveys' => $surveys
        ], 'public');
    }

    /**
     * Trang cảm ơn
     */
    public function thanks() {
        $surveyId = isset($_GET['survey_id']) ? intval($_GET['survey_id']) : 0;
        $survey = null;
        if ($surveyId > 0) {
            $survey = $this->surveyModel->getById($surveyId);
        }

        $this->render('responses/thank_you', [
            'pageTitle' => 'Cảm ơn bạn!',
            'survey' => $survey
        ], 'public');
    }

    /**
     * Hiển thị trang báo lỗi công cộng thân thiện
     */
    private function showErrorPage($message, $title = "Thông báo lỗi") {
        $this->render('responses/error', [
            'pageTitle' => $title,
            'title' => $title,
            'message' => $message
        ], 'public');
    }
}
