<?php
// app/models/Response.php

namespace App\Models;

use Database;
use PDO;
use Exception;

class Response {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Kiểm tra lượt trùng lập (Anti-spam) dựa trên IP hoặc Cookie
     * 
     * @param int $surveyId
     * @param int $branchId
     * @param string $ip
     * @param string $cookie
     * @return bool Trả về true nếu đã tồn tại lượt phản hồi tương ứng
     */
    public function checkDuplicate($surveyId, $branchId, $ip, $cookie) {
        $sql = "SELECT COUNT(*) FROM Responses 
                WHERE SurveyID = :survey_id AND BranchID = :branch_id 
                AND (IPAddress = :ip OR CookieToken = :cookie)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'survey_id' => $surveyId,
            'branch_id' => $branchId,
            'ip' => $ip,
            'cookie' => $cookie
        ]);
        
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Lưu lượt phản hồi và tất cả câu trả lời đi kèm bằng Database Transaction
     * 
     * @param int $surveyId
     * @param int $branchId
     * @param string $ip
     * @param string $cookie
     * @param array $answers Mảng dạng [question_id => [type => ..., value => ...]]
     * @return bool
     */
    public function create($surveyId, $branchId, $ip, $cookie, $answers) {
        try {
            // Bắt đầu Transaction
            $this->db->beginTransaction();

            // 1. Chèn vào bảng Responses
            $sqlResponse = "INSERT INTO Responses (SurveyID, BranchID, IPAddress, CookieToken, SubmittedAt) 
                            VALUES (:survey_id, :branch_id, :ip, :cookie, GETDATE())";
            $stmtRes = $this->db->prepare($sqlResponse);
            $stmtRes->execute([
                'survey_id' => $surveyId,
                'branch_id' => $branchId,
                'ip' => $ip,
                'cookie' => $cookie
            ]);

            // Lấy ResponseID vừa chèn
            $responseId = $this->db->lastInsertId();

            // Lấy cấu hình ngưỡng tiêu cực và bật/tắt cảnh báo
            $stmtSet = $this->db->prepare("SELECT SettingValue FROM Settings WHERE SettingKey = :key");
            
            $stmtSet->execute(['key' => 'ALERT_ON_NEGATIVE']);
            $alertOnNegVal = $stmtSet->fetchColumn();
            $alertOnNeg = ($alertOnNegVal !== false) ? intval($alertOnNegVal) : 1;

            $stmtSet->execute(['key' => 'NEGATIVE_THRESHOLD']);
            $negThresholdVal = $stmtSet->fetchColumn();
            $negThreshold = ($negThresholdVal !== false) ? intval($negThresholdVal) : 2;

            $isNegative = false;

            // 2. Chèn các câu trả lời tương ứng vào bảng Answers
            $sqlAnswer = "INSERT INTO Answers (ResponseID, QuestionID, OptionID, AnswerText, RatingValue, Sentiment) 
                          VALUES (:response_id, :question_id, :option_id, :answer_text, :rating_value, :sentiment)";
            $stmtAns = $this->db->prepare($sqlAnswer);

            foreach ($answers as $qId => $ansData) {
                $type = $ansData['type'] ?? '';
                $val = $ansData['value'] ?? null;

                if ($type === 'MultipleChoice') {
                    if (is_array($val)) {
                        foreach ($val as $optVal) {
                            $optId = $optVal ? intval($optVal) : null;
                            if ($optId) {
                                $stmtAns->execute([
                                    'response_id' => $responseId,
                                    'question_id' => intval($qId),
                                    'option_id' => $optId,
                                    'answer_text' => null,
                                    'rating_value' => null,
                                    'sentiment' => null
                                ]);
                            }
                        }
                    }
                } else {
                    $optionId = null;
                    $answerText = null;
                    $ratingValue = null;
                    $sentiment = null;

                    // Áp dụng đúng quy tắc trống dữ liệu (RULES.md)
                    if ($type === 'SingleChoice') {
                        $optionId = $val ? intval($val) : null;
                    } elseif ($type === 'Rating') {
                        $ratingValue = $val ? intval($val) : null;
                        if ($ratingValue !== null && $ratingValue <= $negThreshold) {
                            $isNegative = true;
                        }
                    } elseif ($type === 'Text') {
                        $answerText = $val !== null ? trim(strval($val)) : null;
                        if ($answerText !== null) {
                            $sentiment = \App\Helpers\SentimentAnalyzer::analyze($answerText);
                            if ($sentiment === 'Negative') {
                                $isNegative = true;
                            }
                        }
                    }

                    $stmtAns->execute([
                        'response_id' => $responseId,
                        'question_id' => intval($qId),
                        'option_id' => $optionId,
                        'answer_text' => $answerText,
                        'rating_value' => $ratingValue,
                        'sentiment' => $sentiment
                    ]);
                }
            }

            if ($isNegative) {
                // 1. Tạo ticket khiếu nại trong bảng FeedbackResolutions
                $sqlReso = "INSERT INTO FeedbackResolutions (ResponseID, Status, CreatedAt, UpdatedAt) 
                            VALUES (:response_id, 'Pending', GETDATE(), GETDATE())";
                $stmtReso = $this->db->prepare($sqlReso);
                $stmtReso->execute(['response_id' => $responseId]);

                // 2. Gửi mail cảnh báo
                if ($alertOnNeg === 1) {
                    $stmtSet->execute(['key' => 'ALERT_EMAIL_RECIPIENT']);
                    $emailRecipient = $stmtSet->fetchColumn() ?: 'admin@example.com';
                    
                    $stmtSurvey = $this->db->prepare("SELECT Title FROM Surveys WHERE SurveyID = :id");
                    $stmtSurvey->execute(['id' => $surveyId]);
                    $surveyTitle = $stmtSurvey->fetchColumn() ?: 'Khảo sát';

                    $stmtBranch = $this->db->prepare("SELECT BranchName FROM Branches WHERE BranchID = :id");
                    $stmtBranch->execute(['id' => $branchId]);
                    $branchName = $stmtBranch->fetchColumn() ?: 'Chi nhánh';

                    $subject = "=?UTF-8?B?" . base64_encode("⚠️ CANH BAO: Phan hoi tieu cuc tai $branchName") . "?=";
                    $body = "Kinh gui Ban Quan Tri,\n\n";
                    $body .= "He thong vua ghi nhan mot phan hoi tu khach hang can duoc luu y (chua danh gia tieu cuc).\n\n";
                    $body .= "THONG TIN CHI TIET:\n";
                    $body .= "- Chien dich khao sat: $surveyTitle\n";
                    $body .= "- Dia diem (Chi nhanh): $branchName\n";
                    $body .= "- Thoi gian gui: " . date('d/m/Y H:i:s') . "\n";
                    $body .= "- Dia chi IP khach hang: $ip\n\n";
                    $body .= "Hanh dong khuyen nghi: Vui long truy cap trang quan tri khao sat, chon muc 'Xu ly khieu nai' de xem chi tiet va giai quyet kip thoi cho khach hang.\n\n";
                    $body .= "Tran trong,\nSystem Auto Alert Mailer.";

                    \App\Helpers\Mailer::send($emailRecipient, $subject, $body);
                }
            }

            // Commit nếu mọi thứ ok
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            // Rollback nếu có lỗi xảy ra
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e; // ném lỗi ra ngoài để controller xử lý
        }
    }

    /**
     * Lấy danh sách phản hồi (Dùng cho Admin xem hoặc báo cáo)
     * 
     * @param int|null $branchId Lọc theo chi nhánh
     * @return array
     */
    public function getSummary($branchId = null) {
        $sql = "SELECT r.*, s.Title as SurveyTitle, b.BranchName 
                FROM Responses r 
                JOIN Surveys s ON r.SurveyID = s.SurveyID 
                JOIN Branches b ON r.BranchID = b.BranchID";
        
        if ($branchId !== null) {
            $sql .= " WHERE r.BranchID = :branch_id";
            $sql .= " ORDER BY r.SubmittedAt DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['branch_id' => $branchId]);
        } else {
            $sql .= " ORDER BY r.SubmittedAt DESC";
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }
}
