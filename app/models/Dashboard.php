<?php
// app/models/Dashboard.php

namespace App\Models;

use Database;
use PDO;

class Dashboard {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lấy các chỉ số tổng quan
     * 
     * @param int|null $branchId
     * @return array
     */
    public function getSummaryStats($branchId = null) {
        $stats = [];
        
        if ($branchId === null) {
            // Stats toàn hệ thống (SuperAdmin)
            // 1. Tổng số chi nhánh
            $stats['total_branches'] = $this->db->query("SELECT COUNT(*) FROM Branches WHERE Status = 'Active'")->fetchColumn();
            
            // 2. Tổng số khảo sát (không bao gồm đã xóa mềm)
            $stats['total_surveys'] = $this->db->query("SELECT COUNT(*) FROM Surveys WHERE Status != 3")->fetchColumn();
            
            // 3. Tổng số phản hồi nhận được
            $stats['total_responses'] = $this->db->query("SELECT COUNT(*) FROM Responses")->fetchColumn();
            
            // 4. Điểm hài lòng trung bình (Tránh Division by Zero theo RULES.md)
            $stats['avg_rating'] = $this->db->query("SELECT ISNULL(AVG(CAST(RatingValue AS FLOAT)), 0) FROM Answers WHERE RatingValue IS NOT NULL")->fetchColumn();
        } else {
            // Stats theo chi nhánh (BranchManager)
            // 1. Chỉ số riêng: 1 chi nhánh
            $stats['total_branches'] = 1;
            
            // 2. Tổng khảo sát thuộc chi nhánh hoặc hệ thống dùng chung
            $stmtSurvey = $this->db->prepare("SELECT COUNT(*) FROM Surveys WHERE Status != 3 AND (BranchID = :branch_id OR BranchID IS NULL)");
            $stmtSurvey->execute(['branch_id' => $branchId]);
            $stats['total_surveys'] = $stmtSurvey->fetchColumn();
            
            // 3. Tổng phản hồi gửi về tại chi nhánh này
            $stmtResponse = $this->db->prepare("SELECT COUNT(*) FROM Responses WHERE BranchID = :branch_id");
            $stmtResponse->execute(['branch_id' => $branchId]);
            $stats['total_responses'] = $stmtResponse->fetchColumn();
            
            // 4. Điểm trung bình chi nhánh này (Tránh Division by Zero)
            $stmtRating = $this->db->prepare("
                SELECT ISNULL(AVG(CAST(a.RatingValue AS FLOAT)), 0) 
                FROM Answers a 
                JOIN Responses r ON a.ResponseID = r.ResponseID 
                WHERE r.BranchID = :branch_id AND a.RatingValue IS NOT NULL
            ");
            $stmtRating->execute(['branch_id' => $branchId]);
            $stats['avg_rating'] = $stmtRating->fetchColumn();
        }

        return $stats;
    }

    /**
     * Lấy phân bố số lượng điểm đánh giá (Rating từ 1 -> 5 sao) phục vụ Pie Chart
     * 
     * @param int|null $branchId
     * @return array
     */
    public function getRatingDistribution($branchId = null) {
        if ($branchId === null) {
            $sql = "SELECT RatingValue, COUNT(*) as Count 
                    FROM Answers 
                    WHERE RatingValue IS NOT NULL 
                    GROUP BY RatingValue 
                    ORDER BY RatingValue ASC";
            $stmt = $this->db->query($sql);
        } else {
            $sql = "SELECT a.RatingValue, COUNT(*) as Count 
                    FROM Answers a 
                    JOIN Responses r ON a.ResponseID = r.ResponseID 
                    WHERE r.BranchID = :branch_id AND a.RatingValue IS NOT NULL 
                    GROUP BY a.RatingValue 
                    ORDER BY a.RatingValue ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['branch_id' => $branchId]);
        }
        
        $raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        
        // Đảm bảo đủ từ 1 đến 5 sao
        $result = [];
        for ($i = 1; $i <= 5; $i++) {
            $result[$i . ' Sao'] = $raw[$i] ?? 0;
        }
        return $result;
    }

    /**
     * So sánh điểm hài lòng trung bình giữa các chi nhánh (Bar Chart)
     * 
     * @return array
     */
    public function getBranchComparison() {
        $sql = "SELECT b.BranchName, ISNULL(AVG(CAST(a.RatingValue AS FLOAT)), 0) as AvgRating 
                FROM Branches b 
                LEFT JOIN Responses r ON b.BranchID = r.BranchID 
                LEFT JOIN Answers a ON r.ResponseID = a.ResponseID AND a.RatingValue IS NOT NULL 
                WHERE b.Status = 'Active' 
                GROUP BY b.BranchID, b.BranchName 
                ORDER BY AvgRating DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Thống kê lượng phản hồi theo thời gian trong 7 ngày qua (Line Chart)
     * 
     * @param int|null $branchId
     * @return array
     */
    public function getResponseTrend($branchId = null) {
        $sql = "SELECT CONVERT(VARCHAR(10), SubmittedAt, 23) as SubmitDate, COUNT(*) as ResponseCount 
                FROM Responses 
                WHERE SubmittedAt >= DATEADD(day, -7, GETDATE())";
        
        if ($branchId !== null) {
            $sql .= " AND BranchID = :branch_id";
        }
        
        $sql .= " GROUP BY CONVERT(VARCHAR(10), SubmittedAt, 23) ORDER BY SubmitDate ASC";

        if ($branchId !== null) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['branch_id' => $branchId]);
        } else {
            $stmt = $this->db->query($sql);
        }

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /**
     * Xếp hạng Chi nhánh theo chất lượng phục vụ
     * 
     * @param string $order 'DESC' (Tốt nhất) hoặc 'ASC' (Cần cải thiện)
     * @param int $limit
     * @return array
     */
    public function getBranchRanking($order = 'DESC', $limit = 5) {
        $sql = "SELECT TOP (:limit) b.BranchName, 
                       ISNULL(AVG(CAST(a.RatingValue AS FLOAT)), 0) as AvgRating, 
                       COUNT(DISTINCT r.ResponseID) as ResponseCount 
                FROM Branches b 
                LEFT JOIN Responses r ON b.BranchID = r.BranchID 
                LEFT JOIN Answers a ON r.ResponseID = a.ResponseID AND a.RatingValue IS NOT NULL 
                WHERE b.Status = 'Active' 
                GROUP BY b.BranchID, b.BranchName 
                ORDER BY AvgRating " . ($order === 'ASC' ? 'ASC' : 'DESC') . ", ResponseCount DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', intval($limit), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
