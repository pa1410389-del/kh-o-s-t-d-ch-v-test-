<?php
// app/models/User.php

namespace App\Models;

use Database;
use PDO;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Tìm tài khoản bằng Username
     * 
     * @param string $username
     * @return array|false
     */
    public function findByUsername($username) {
        $sql = "SELECT u.*, b.BranchName 
                FROM Users u 
                LEFT JOIN Branches b ON u.BranchID = b.BranchID 
                WHERE u.Username = :username";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    /**
     * Tìm tài khoản bằng UserID
     * 
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT u.*, b.BranchName 
                FROM Users u 
                LEFT JOIN Branches b ON u.BranchID = b.BranchID 
                WHERE u.UserID = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Cập nhật mật khẩu mới
     * 
     * @param int $id
     * @param string $hash
     * @return bool
     */
    public function updatePassword($id, $hash) {
        $sql = "UPDATE Users SET PasswordHash = :hash, UpdatedAt = GETDATE() WHERE UserID = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'hash' => $hash,
            'id' => $id
        ]);
    }

    /**
     * Lấy toàn bộ danh sách tài khoản
     * 
     * @return array
     */
    public function getAll() {
        $sql = "SELECT u.*, b.BranchName 
                FROM Users u 
                LEFT JOIN Branches b ON u.BranchID = b.BranchID 
                ORDER BY u.CreatedAt DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Tạo tài khoản mới
     * 
     * @param string $username
     * @param string $hash
     * @param string $fullName
     * @param string $role
     * @param int|null $branchId
     * @return bool
     */
    public function create($username, $hash, $fullName, $role, $branchId = null) {
        $sql = "INSERT INTO Users (Username, PasswordHash, FullName, Role, BranchID, Status, CreatedAt, UpdatedAt) 
                VALUES (:username, :hash, :fullname, :role, :branch_id, 'Active', GETDATE(), GETDATE())";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'username' => $username,
            'hash' => $hash,
            'fullname' => $fullName,
            'role' => $role,
            'branch_id' => $branchId
        ]);
    }

    /**
     * Cập nhật thông tin tài khoản
     * 
     * @param int $id
     * @param string $fullName
     * @param string $role
     * @param int|null $branchId
     * @param string $status
     * @return bool
     */
    public function update($id, $fullName, $role, $branchId, $status) {
        $sql = "UPDATE Users 
                SET FullName = :fullname, Role = :role, BranchID = :branch_id, Status = :status, UpdatedAt = GETDATE() 
                WHERE UserID = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'fullname' => $fullName,
            'role' => $role,
            'branch_id' => $branchId,
            'status' => $status,
            'id' => $id
        ]);
    }
}
