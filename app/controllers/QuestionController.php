<?php
// app/controllers/QuestionController.php

namespace App\Controllers;

use App\Models\Survey;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\ActivityLog;
use Exception;

class QuestionController extends Controller {
    private $surveyModel;
    private $questionModel;
    private $optionModel;
    private $logModel;

    public function __construct() {
        $this->surveyModel = new Survey();
        $this->questionModel = new Question();
        $this->optionModel = new QuestionOption();
        $this->logModel = new ActivityLog();
    }

    /**
     * Giao diện quản lý câu hỏi tích hợp trong khảo sát
     */
    public function manage() {
        $surveyId = isset($_GET['survey_id']) ? intval($_GET['survey_id']) : 0;
        $survey = $this->surveyModel->getById($surveyId);

        if (!$survey) {
            die("Không tìm thấy khảo sát này!");
        }

        // Kiểm tra quyền
        if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
            die("Bạn không có quyền quản lý câu hỏi của khảo sát này!");
        }

        // Lấy danh sách câu hỏi hiện tại
        $questions = $this->questionModel->getBySurveyId($surveyId);

        // Đính kèm các tùy chọn nếu là SingleChoice hoặc MultipleChoice
        foreach ($questions as &$question) {
            if ($question['QuestionType'] === 'SingleChoice' || $question['QuestionType'] === 'MultipleChoice') {
                $question['options'] = $this->optionModel->getByQuestionId($question['QuestionID']);
            } else {
                $question['options'] = [];
            }
        }

        $this->render('questions/manage', [
            'pageTitle' => 'Thiết lập câu hỏi',
            'pageHeader' => 'Thiết lập Câu hỏi',
            'survey' => $survey,
            'questions' => $questions,
            'error' => isset($_GET['error']) ? $_GET['error'] : '',
            'success' => isset($_GET['success']) ? $_GET['success'] : ''
        ], 'admin');
    }

    /**
     * Thêm câu hỏi mới vào khảo sát
     */
    public function store() {
        $surveyId = isset($_POST['survey_id']) ? intval($_POST['survey_id']) : 0;
        $survey = $this->surveyModel->getById($surveyId);

        if (!$survey) {
            die("Không tìm thấy khảo sát!");
        }

        // Kiểm tra quyền
        if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
            die("Bạn không có quyền!");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $text = trim($_POST['question_text'] ?? '');
            $text_en = trim($_POST['question_text_en'] ?? '');
            $type = $_POST['question_type'] ?? 'Rating';
            $sortOrder = intval($_POST['sort_order'] ?? 0);
            
            if (empty($text)) {
                $this->redirect("index.php?controller=question&action=manage&survey_id=$surveyId&error=" . urlencode('Nội dung câu hỏi không được để trống!'));
            }

            // Tạo câu hỏi
            $questionId = $this->questionModel->create($surveyId, $text, $type, $sortOrder, $text_en ?: null);

            if ($questionId) {
                // Nếu là SingleChoice hoặc MultipleChoice thì lưu các tùy chọn
                if ($type === 'SingleChoice' || $type === 'MultipleChoice') {
                    $optionsInput = $_POST['options'] ?? '';
                    $optionsArray = array_values(array_filter(array_map('trim', explode("\n", $optionsInput))));
                    
                    $optionsEnInput = $_POST['options_en'] ?? '';
                    $optionsEnArray = array_values(array_filter(array_map('trim', explode("\n", $optionsEnInput))));
                    
                    $i = 1;
                    foreach ($optionsArray as $idx => $optText) {
                        $optTextEn = isset($optionsEnArray[$idx]) && $optionsEnArray[$idx] !== '' ? $optionsEnArray[$idx] : null;
                        $this->optionModel->create($questionId, $optText, $i++, $optTextEn);
                    }
                }

                $this->logModel->log($_SESSION['user_id'], 'Thêm câu hỏi', "Thêm câu hỏi mới ID $questionId dạng $type vào khảo sát ID $surveyId");
                $this->redirect("index.php?controller=question&action=manage&survey_id=$surveyId&success=" . urlencode('Thêm câu hỏi thành công!'));
            } else {
                $this->redirect("index.php?controller=question&action=manage&survey_id=$surveyId&error=" . urlencode('Có lỗi xảy ra, không thể tạo câu hỏi!'));
            }
        }
    }

    /**
     * Cập nhật câu hỏi và tùy chọn
     */
    public function update() {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $question = $this->questionModel->getById($id);

        if (!$question) {
            die("Không tìm thấy câu hỏi!");
        }

        $surveyId = $question['SurveyID'];
        $survey = $this->surveyModel->getById($surveyId);

        // Kiểm tra quyền
        if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
            die("Bạn không có quyền!");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $text = trim($_POST['question_text'] ?? '');
            $text_en = trim($_POST['question_text_en'] ?? '');
            $type = $_POST['question_type'] ?? 'Rating';
            $sortOrder = intval($_POST['sort_order'] ?? 0);

            if (empty($text)) {
                $this->redirect("index.php?controller=question&action=manage&survey_id=$surveyId&error=" . urlencode('Nội dung câu hỏi không được để trống!'));
            }

            // Cập nhật câu hỏi
            if ($this->questionModel->update($id, $text, $type, $sortOrder, $text_en ?: null)) {
                // Xử lý tùy chọn cho SingleChoice hoặc MultipleChoice
                if ($type === 'SingleChoice' || $type === 'MultipleChoice') {
                    try {
                        // Xóa các tùy chọn cũ và chèn lại
                        $this->optionModel->deleteByQuestionId($id);
                        
                        $optionsInput = $_POST['options'] ?? '';
                        $optionsArray = array_values(array_filter(array_map('trim', explode("\n", $optionsInput))));
                        
                        $optionsEnInput = $_POST['options_en'] ?? '';
                        $optionsEnArray = array_values(array_filter(array_map('trim', explode("\n", $optionsEnInput))));
                        
                        $i = 1;
                        foreach ($optionsArray as $idx => $optText) {
                            $optTextEn = isset($optionsEnArray[$idx]) && $optionsEnArray[$idx] !== '' ? $optionsEnArray[$idx] : null;
                            $this->optionModel->create($id, $optText, $i++, $optTextEn);
                        }
                    } catch (Exception $e) {
                        // Nếu có lỗi do ràng buộc khóa ngoại (đã có kết quả trả lời)
                        $this->redirect("index.php?controller=question&action=manage&survey_id=$surveyId&error=" . urlencode('Không thể cập nhật các lựa chọn trắc nghiệm vì câu hỏi này đã có khách hàng làm phản hồi!'));
                    }
                } else {
                    // Nếu đổi loại câu hỏi khác SingleChoice/MultipleChoice, xóa sạch options
                    $this->optionModel->deleteByQuestionId($id);
                }

                $this->logModel->log($_SESSION['user_id'], 'Cập nhật câu hỏi', "Cập nhật câu hỏi ID $id dạng $type");
                $this->redirect("index.php?controller=question&action=manage&survey_id=$surveyId&success=" . urlencode('Cập nhật câu hỏi thành công!'));
            } else {
                $this->redirect("index.php?controller=question&action=manage&survey_id=$surveyId&error=" . urlencode('Có lỗi xảy ra, không thể cập nhật!'));
            }
        }
    }

    /**
     * Xóa mềm câu hỏi (Chuyển Status -> 'Deleted')
     */
    public function delete() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $question = $this->questionModel->getById($id);

        if (!$question) {
            die("Không tìm thấy câu hỏi!");
        }

        $surveyId = $question['SurveyID'];
        $survey = $this->surveyModel->getById($surveyId);

        // Kiểm tra quyền
        if ($_SESSION['user_role'] === 'BranchManager' && $survey['BranchID'] != $_SESSION['branch_id']) {
            die("Bạn không có quyền!");
        }

        $this->questionModel->softDelete($id);
        $this->logModel->log($_SESSION['user_id'], 'Xóa câu hỏi', "Xóa mềm câu hỏi ID $id: '$question[QuestionText]'");
        
        $this->redirect("index.php?controller=question&action=manage&survey_id=$surveyId&success=" . urlencode('Đã xóa câu hỏi!'));
    }
}
