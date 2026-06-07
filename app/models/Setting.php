<?php
// app/models/Setting.php

namespace App\Models;

use Database;
use PDO;

class Setting {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lấy giá trị cấu hình theo Key
     * 
     * @param string $key
     * @param string|null $default
     * @return string
     */
    public function getVal($key, $default = null) {
        $sql = "SELECT SettingValue FROM Settings WHERE SettingKey = :key";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['key' => $key]);
        $val = $stmt->fetchColumn();
        return ($val !== false) ? $val : $default;
    }

    /**
     * Cập nhật hoặc Thêm mới cấu hình
     * 
     * @param string $key
     * @param string $value
     * @return bool
     */
    public function setVal($key, $value) {
        // Kiểm tra xem Key đã tồn tại chưa
        $sqlCheck = "SELECT COUNT(*) FROM Settings WHERE SettingKey = :key";
        $stmtCheck = $this->db->prepare($sqlCheck);
        $stmtCheck->execute(['key' => $key]);
        $exists = $stmtCheck->fetchColumn() > 0;

        if ($exists) {
            $sql = "UPDATE Settings SET SettingValue = :val WHERE SettingKey = :key";
        } else {
            $sql = "INSERT INTO Settings (SettingKey, SettingValue) VALUES (:key, :val)";
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'key' => $key,
            'val' => strval($value)
        ]);
    }

    /**
     * Lấy toàn bộ cấu hình
     * 
     * @return array
     */
    public function getAll() {
        $sql = "SELECT * FROM Settings";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
