<?php
// app/models/Report.php

namespace App\Models;

use Database;
use PDO;

class Report {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lấy danh sách lượt phản hồi theo chiến dịch khảo sát
     * 
     * @param int $surveyId
     * @param int|null $branchId Lọc theo chi nhánh
     * @return array
     */
    public function getResponsesBySurvey($surveyId, $branchId = null) {
        $sql = "SELECT r.*, b.BranchName 
                FROM Responses r 
                JOIN Branches b ON r.BranchID = b.BranchID 
                WHERE r.SurveyID = :survey_id";
        
        if ($branchId !== null) {
            $sql .= " AND r.BranchID = :branch_id";
        }
        $sql .= " ORDER BY r.SubmittedAt DESC";

        $stmt = $this->db->prepare($sql);
        $params = ['survey_id' => $surveyId];
        if ($branchId !== null) {
            $params['branch_id'] = $branchId;
        }
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách câu trả lời chi tiết của một lượt phản hồi
     * 
     * @param int $responseId
     * @return array
     */
    public function getAnswersByResponse($responseId) {
        $sql = "SELECT a.*, q.QuestionText, q.QuestionType, qo.OptionText 
                FROM Answers a 
                JOIN Questions q ON a.QuestionID = q.QuestionID 
                LEFT JOIN QuestionOptions qo ON a.OptionID = qo.OptionID 
                WHERE a.ResponseID = :response_id
                ORDER BY q.SortOrder ASC, q.QuestionID ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['response_id' => $responseId]);
        return $stmt->fetchAll();
    }

    /**
     * Thống kê tỷ lệ biểu quyết cho từng tùy chọn của câu hỏi trắc nghiệm SingleChoice
     * 
     * @param int $questionId
     * @param int|null $branchId
     * @return array
     */
    public function getSingleChoiceStats($questionId, $branchId = null) {
        if ($branchId !== null) {
            $sql = "SELECT qo.OptionID, qo.OptionText, COUNT(r.ResponseID) as VoteCount 
                    FROM QuestionOptions qo 
                    LEFT JOIN Answers a ON qo.OptionID = a.OptionID 
                    LEFT JOIN Responses r ON a.ResponseID = r.ResponseID AND r.BranchID = :branch_id
                    WHERE qo.QuestionID = :question_id 
                    GROUP BY qo.OptionID, qo.OptionText, qo.SortOrder
                    ORDER BY qo.SortOrder ASC, qo.OptionID ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['question_id' => $questionId, 'branch_id' => $branchId]);
        } else {
            $sql = "SELECT qo.OptionID, qo.OptionText, COUNT(a.AnswerID) as VoteCount 
                    FROM QuestionOptions qo 
                    LEFT JOIN Answers a ON qo.OptionID = a.OptionID 
                    WHERE qo.QuestionID = :question_id 
                    GROUP BY qo.OptionID, qo.OptionText, qo.SortOrder
                    ORDER BY qo.SortOrder ASC, qo.OptionID ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['question_id' => $questionId]);
        }
        return $stmt->fetchAll();
    }

    /**
     * Thống kê điểm số và phân bố sao cho câu hỏi dạng Rating
     * 
     * @param int $questionId
     * @param int|null $branchId
     * @return array
     */
    public function getRatingStats($questionId, $branchId = null) {
        // 1. Phân bố sao
        if ($branchId !== null) {
            $sqlDist = "SELECT a.RatingValue, COUNT(*) as Count 
                        FROM Answers a 
                        JOIN Responses r ON a.ResponseID = r.ResponseID 
                        WHERE a.QuestionID = :question_id AND a.RatingValue IS NOT NULL AND r.BranchID = :branch_id
                        GROUP BY a.RatingValue";
            $stmtDist = $this->db->prepare($sqlDist);
            $stmtDist->execute(['question_id' => $questionId, 'branch_id' => $branchId]);
        } else {
            $sqlDist = "SELECT RatingValue, COUNT(*) as Count 
                        FROM Answers 
                        WHERE QuestionID = :question_id AND RatingValue IS NOT NULL 
                        GROUP BY RatingValue";
            $stmtDist = $this->db->prepare($sqlDist);
            $stmtDist->execute(['question_id' => $questionId]);
        }
        $raw = $stmtDist->fetchAll(PDO::FETCH_KEY_PAIR);

        $distribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $distribution[$i] = $raw[$i] ?? 0;
        }

        // 2. Điểm trung bình và tổng số lượt đánh giá
        if ($branchId !== null) {
            $sqlAvg = "SELECT ISNULL(AVG(CAST(a.RatingValue AS FLOAT)), 0) as AvgRating, 
                              COUNT(a.AnswerID) as TotalVotes 
                       FROM Answers a 
                       JOIN Responses r ON a.ResponseID = r.ResponseID 
                       WHERE a.QuestionID = :question_id AND a.RatingValue IS NOT NULL AND r.BranchID = :branch_id";
            $stmtAvg = $this->db->prepare($sqlAvg);
            $stmtAvg->execute(['question_id' => $questionId, 'branch_id' => $branchId]);
        } else {
            $sqlAvg = "SELECT ISNULL(AVG(CAST(RatingValue AS FLOAT)), 0) as AvgRating, 
                              COUNT(AnswerID) as TotalVotes 
                       FROM Answers 
                       WHERE QuestionID = :question_id AND RatingValue IS NOT NULL";
            $stmtAvg = $this->db->prepare($sqlAvg);
            $stmtAvg->execute(['question_id' => $questionId]);
        }
        $avgData = $stmtAvg->fetch();

        return [
            'distribution' => $distribution,
            'avg' => $avgData['AvgRating'] ?? 0,
            'total' => $avgData['TotalVotes'] ?? 0
        ];
    }

    /**
     * Lấy danh sách các câu trả lời tự luận của câu hỏi dạng Text
     * 
     * @param int $questionId
     * @param int|null $branchId
     * @param int $limit
     * @return array
     */
    public function getTextAnswers($questionId, $branchId = null, $limit = 50) {
        if ($branchId !== null) {
            $sql = "SELECT TOP (:limit) a.AnswerText, a.Sentiment, r.SubmittedAt, b.BranchName 
                    FROM Answers a 
                    JOIN Responses r ON a.ResponseID = r.ResponseID 
                    JOIN Branches b ON r.BranchID = b.BranchID 
                    WHERE a.QuestionID = :question_id AND a.AnswerText IS NOT NULL AND TRIM(a.AnswerText) != '' AND r.BranchID = :branch_id
                    ORDER BY r.SubmittedAt DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', intval($limit), PDO::PARAM_INT);
            $stmt->bindValue(':question_id', intval($questionId), PDO::PARAM_INT);
            $stmt->bindValue(':branch_id', intval($branchId), PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $sql = "SELECT TOP (:limit) a.AnswerText, a.Sentiment, r.SubmittedAt, b.BranchName 
                    FROM Answers a 
                    JOIN Responses r ON a.ResponseID = r.ResponseID 
                    JOIN Branches b ON r.BranchID = b.BranchID 
                    WHERE a.QuestionID = :question_id AND a.AnswerText IS NOT NULL AND TRIM(a.AnswerText) != '' 
                    ORDER BY r.SubmittedAt DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', intval($limit), PDO::PARAM_INT);
            $stmt->bindValue(':question_id', intval($questionId), PDO::PARAM_INT);
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }
}
