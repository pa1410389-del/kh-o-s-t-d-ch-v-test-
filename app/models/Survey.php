<?php
// app/models/Survey.php

namespace App\Models;

use Database;
use PDO;

class Survey {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lấy toàn bộ danh sách khảo sát (lọc bỏ các khảo sát đã xóa mềm - Status = 3)
     * 
     * @param int|null $branchId Nếu có truyền branchId, lọc khảo sát của chi nhánh đó hoặc khảo sát hệ thống (BranchID IS NULL)
     * @return array
     */
    public function getAll($branchId = null) {
        if ($branchId !== null) {
            $sql = "SELECT s.*, b.BranchName 
                    FROM Surveys s 
                    LEFT JOIN Branches b ON s.BranchID = b.BranchID 
                    WHERE s.Status != 3 AND (s.BranchID = :branch_id OR s.BranchID IS NULL)
                    ORDER BY s.CreatedAt DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['branch_id' => $branchId]);
        } else {
            $sql = "SELECT s.*, b.BranchName 
                    FROM Surveys s 
                    LEFT JOIN Branches b ON s.BranchID = b.BranchID 
                    WHERE s.Status != 3
                    ORDER BY s.CreatedAt DESC";
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }

    /**
     * Lấy khảo sát theo ID
     * 
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT s.*, b.BranchName 
                FROM Surveys s 
                LEFT JOIN Branches b ON s.BranchID = b.BranchID 
                WHERE s.SurveyID = :id AND s.Status != 3";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Tạo khảo sát mới
     * 
     * @param string $title
     * @param string $description
     * @param string $startDate
     * @param string $endDate
     * @param int $status
     * @param int|null $branchId
     * @return int|false Trả về ID của khảo sát vừa tạo hoặc false nếu lỗi
     */
    public function create($title, $description, $startDate, $endDate, $status, $branchId = null, $title_en = null, $description_en = null, $themeColor = 'blue', $bannerLogo = null, $thankYouMessage = null) {
        $sql = "INSERT INTO Surveys (BranchID, Title, Title_EN, Description, Description_EN, StartDate, EndDate, ThemeColor, BannerLogo, ThankYouMessage, Status, CreatedAt, UpdatedAt) 
                VALUES (:branch_id, :title, :title_en, :description, :description_en, :start_date, :end_date, :theme_color, :banner_logo, :thank_you_message, :status, GETDATE(), GETDATE())";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            'branch_id' => $branchId ?: null,
            'title' => $title,
            'title_en' => $title_en,
            'description' => $description,
            'description_en' => $description_en,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'theme_color' => $themeColor ?: 'blue',
            'banner_logo' => $bannerLogo,
            'thank_you_message' => $thankYouMessage,
            'status' => $status
        ]);
        
        return $result ? $this->db->lastInsertId() : false;
    }

    /**
     * Cập nhật khảo sát
     * 
     * @param int $id
     * @param string $title
     * @param string $description
     * @param string $startDate
     * @param string $endDate
     * @param int $status
     * @param int|null $branchId
     * @return bool
     */
    public function update($id, $title, $description, $startDate, $endDate, $status, $branchId = null, $title_en = null, $description_en = null, $themeColor = 'blue', $bannerLogo = null, $thankYouMessage = null) {
        $sql = "UPDATE Surveys 
                SET BranchID = :branch_id, Title = :title, Title_EN = :title_en, Description = :description, Description_EN = :description_en, 
                    StartDate = :start_date, EndDate = :end_date, Status = :status, 
                    ThemeColor = :theme_color, BannerLogo = :banner_logo, ThankYouMessage = :thank_you_message, UpdatedAt = GETDATE() 
                WHERE SurveyID = :id AND Status != 3";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'branch_id' => $branchId ?: null,
            'title' => $title,
            'title_en' => $title_en,
            'description' => $description,
            'description_en' => $description_en,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
            'theme_color' => $themeColor ?: 'blue',
            'banner_logo' => $bannerLogo,
            'thank_you_message' => $thankYouMessage,
            'id' => $id
        ]);
    }

    /**
     * Xóa mềm khảo sát (Chuyển Status -> 3)
     * 
     * @param int $id
     * @return bool
     */
    public function softDelete($id) {
        $sql = "UPDATE Surveys SET Status = 3, UpdatedAt = GETDATE() WHERE SurveyID = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Lấy các khảo sát đang mở và còn hạn áp dụng cho chi nhánh cụ thể
     * 
     * @param int $branchId
     * @return array
     */
    public function getActiveSurveysForBranch($branchId) {
        $sql = "SELECT s.* 
                FROM Surveys s 
                WHERE s.Status = 1 
                  AND (s.BranchID = :branch_id OR s.BranchID IS NULL)
                  AND s.StartDate <= GETDATE() 
                  AND s.EndDate >= GETDATE()
                ORDER BY s.CreatedAt DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['branch_id' => $branchId]);
        return $stmt->fetchAll();
    }
}
