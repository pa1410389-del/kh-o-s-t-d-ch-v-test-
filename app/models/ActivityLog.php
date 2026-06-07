<?php
// app/models/ActivityLog.php

namespace App\Models;

use Database;
use PDO;

class ActivityLog {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Ghi nhận log hoạt động
     * 
     * @param int $userId
     * @param string $action
     * @param string $description
     * @param string|null $ipAddress
     * @return bool
     */
    public function log($userId, $action, $description, $ipAddress = null) {
        if ($ipAddress === null) {
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        }

        $sql = "INSERT INTO ActivityLogs (UserID, Action, Description, IPAddress, CreatedAt) 
                VALUES (:user_id, :action, :description, :ip, GETDATE())";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip' => $ipAddress
        ]);
    }

    /**
     * Lấy toàn bộ nhật ký kèm tên người dùng
     * 
     * @return array
     */
    public function getAll() {
        $sql = "SELECT l.*, u.Username, u.FullName 
                FROM ActivityLogs l 
                JOIN Users u ON l.UserID = u.UserID 
                ORDER BY l.CreatedAt DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
