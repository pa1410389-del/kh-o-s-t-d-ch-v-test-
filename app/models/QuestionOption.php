<?php
// app/models/QuestionOption.php

namespace App\Models;

use Database;
use PDO;

class QuestionOption {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lấy danh sách các tùy chọn của câu hỏi
     * 
     * @param int $questionId
     * @return array
     */
    public function getByQuestionId($questionId) {
        $sql = "SELECT * FROM QuestionOptions WHERE QuestionID = :question_id ORDER BY SortOrder ASC, OptionID ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['question_id' => $questionId]);
        return $stmt->fetchAll();
    }

    /**
     * Thêm tùy chọn mới
     * 
     * @param int $questionId
     * @param string $text
     * @param int $sortOrder
     * @param string|null $text_en
     * @return bool
     */
    public function create($questionId, $text, $sortOrder = 0, $text_en = null) {
        $sql = "INSERT INTO QuestionOptions (QuestionID, OptionText, OptionText_EN, SortOrder) VALUES (:question_id, :text, :text_en, :sort_order)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'question_id' => $questionId,
            'text' => $text,
            'text_en' => $text_en,
            'sort_order' => $sortOrder
        ]);
    }

    /**
     * Xóa một tùy chọn theo ID
     * 
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $sql = "DELETE FROM QuestionOptions WHERE OptionID = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Xóa toàn bộ tùy chọn của một câu hỏi
     * 
     * @param int $questionId
     * @return bool
     */
    public function deleteByQuestionId($questionId) {
        $sql = "DELETE FROM QuestionOptions WHERE QuestionID = :question_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['question_id' => $questionId]);
    }
}
