<?php
// app/models/FeedbackResolution.php

namespace App\Models;

use Database;
use PDO;

class FeedbackResolution {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lấy danh sách khiếu nại kèm thông tin phản hồi, chi nhánh, khảo sát
     * 
     * @param array $filters (status, branch_id, survey_id)
     * @return array
     */
    public function getAll($filters = []) {
        $sql = "SELECT fr.*, r.SubmittedAt, r.IPAddress, s.Title as SurveyTitle, b.BranchName, u.FullName as ResolvedByName
                FROM FeedbackResolutions fr
                JOIN Responses r ON fr.ResponseID = r.ResponseID
                JOIN Surveys s ON r.SurveyID = s.SurveyID
                JOIN Branches b ON r.BranchID = b.BranchID
                LEFT JOIN Users u ON fr.ResolvedBy = u.UserID
                WHERE 1=1";
        
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND fr.Status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['branch_id'])) {
            $sql .= " AND r.BranchID = :branch_id";
            $params['branch_id'] = $filters['branch_id'];
        }

        if (!empty($filters['survey_id'])) {
            $sql .= " AND r.SurveyID = :survey_id";
            $params['survey_id'] = $filters['survey_id'];
        }

        $sql .= " ORDER BY fr.CreatedAt DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Lấy chi tiết khiếu nại theo ID
     */
    public function getById($id) {
        $sql = "SELECT fr.*, r.SubmittedAt, r.IPAddress, r.SurveyID, r.BranchID, s.Title as SurveyTitle, b.BranchName, u.FullName as ResolvedByName
                FROM FeedbackResolutions fr
                JOIN Responses r ON fr.ResponseID = r.ResponseID
                JOIN Surveys s ON r.SurveyID = s.SurveyID
                JOIN Branches b ON r.BranchID = b.BranchID
                LEFT JOIN Users u ON fr.ResolvedBy = u.UserID
                WHERE fr.ResolutionID = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Cập nhật trạng thái và ghi chú xử lý khiếu nại
     */
    public function update($id, $status, $notes, $resolvedBy) {
        $sql = "UPDATE FeedbackResolutions 
                SET Status = :status, Notes = :notes, ResolvedBy = :resolved_by, ResolvedAt = GETDATE(), UpdatedAt = GETDATE()
                WHERE ResolutionID = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'status' => $status,
            'notes' => $notes,
            'resolved_by' => $resolvedBy
        ]);
    }

    /**
     * Đếm số lượng ticket chưa xử lý (Pending)
     */
    public function countPending($branchId = null) {
        $sql = "SELECT COUNT(*) FROM FeedbackResolutions fr
                JOIN Responses r ON fr.ResponseID = r.ResponseID
                WHERE fr.Status = 'Pending'";
        
        if ($branchId !== null) {
            $sql .= " AND r.BranchID = :branch_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['branch_id' => $branchId]);
        } else {
            $stmt = $this->db->query($sql);
        }
        return intval($stmt->fetchColumn());
    }
}
