<?php
// app/models/Question.php

namespace App\Models;

use Database;
use PDO;

class Question {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lấy danh sách câu hỏi của một khảo sát (lọc bỏ các câu hỏi đã xóa mềm - Status = 'Deleted')
     * 
     * @param int $surveyId
     * @return array
     */
    public function getBySurveyId($surveyId) {
        $sql = "SELECT * FROM Questions 
                WHERE SurveyID = :survey_id AND Status != 'Deleted' 
                ORDER BY SortOrder ASC, QuestionID ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['survey_id' => $surveyId]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy thông tin chi tiết câu hỏi theo ID
     * 
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT * FROM Questions WHERE QuestionID = :id AND Status != 'Deleted'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Tạo câu hỏi mới
     * 
     * @param int $surveyId
     * @param string $text
     * @param string $type ('SingleChoice', 'Rating', 'Text')
     * @param int $sortOrder
     * @param string|null $text_en
     * @return int|false Trả về ID vừa tạo
     */
    public function create($surveyId, $text, $type, $sortOrder = 0, $text_en = null) {
        $sql = "INSERT INTO Questions (SurveyID, QuestionText, QuestionText_EN, QuestionType, SortOrder, Status, CreatedAt, UpdatedAt) 
                VALUES (:survey_id, :text, :text_en, :type, :sort_order, 'Active', GETDATE(), GETDATE())";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            'survey_id' => $surveyId,
            'text' => $text,
            'text_en' => $text_en,
            'type' => $type,
            'sort_order' => $sortOrder
        ]);
        
        return $result ? $this->db->lastInsertId() : false;
    }

    /**
     * Cập nhật câu hỏi
     * 
     * @param int $id
     * @param string $text
     * @param string $type
     * @param int $sortOrder
     * @param string|null $text_en
     * @return bool
     */
    public function update($id, $text, $type, $sortOrder = 0, $text_en = null) {
        $sql = "UPDATE Questions 
                SET QuestionText = :text, QuestionText_EN = :text_en, QuestionType = :type, SortOrder = :sort_order, UpdatedAt = GETDATE() 
                WHERE QuestionID = :id AND Status != 'Deleted'";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'text' => $text,
            'text_en' => $text_en,
            'type' => $type,
            'sort_order' => $sortOrder,
            'id' => $id
        ]);
    }

    /**
     * Xóa mềm câu hỏi (Chuyển Status -> 'Deleted')
     * 
     * @param int $id
     * @return bool
     */
    public function softDelete($id) {
        $sql = "UPDATE Questions SET Status = 'Deleted', UpdatedAt = GETDATE() WHERE QuestionID = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
