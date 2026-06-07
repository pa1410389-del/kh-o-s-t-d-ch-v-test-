<?php
// app/models/Branch.php

namespace App\Models;

use Database;
use PDO;

class Branch {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Lấy toàn bộ danh sách chi nhánh
     * 
     * @return array
     */
    public function getAll() {
        $sql = "SELECT * FROM Branches ORDER BY CreatedAt DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Tìm chi nhánh theo ID
     * 
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT * FROM Branches WHERE BranchID = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Tạo chi nhánh mới
     * 
     * @param string $name
     * @param string $address
     * @param string $phone
     * @param string $email
     * @return bool
     */
    public function create($name, $address, $phone, $email) {
        $sql = "INSERT INTO Branches (BranchName, Address, Phone, Email, Status, CreatedAt, UpdatedAt) 
                VALUES (:name, :address, :phone, :email, 'Active', GETDATE(), GETDATE())";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name' => $name,
            'address' => $address,
            'phone' => $phone,
            'email' => $email
        ]);
    }

    /**
     * Cập nhật thông tin chi nhánh
     * 
     * @param int $id
     * @param string $name
     * @param string $address
     * @param string $phone
     * @param string $email
     * @param string $status
     * @return bool
     */
    public function update($id, $name, $address, $phone, $email, $status) {
        $sql = "UPDATE Branches 
                SET BranchName = :name, Address = :address, Phone = :phone, Email = :email, Status = :status, UpdatedAt = GETDATE() 
                WHERE BranchID = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name' => $name,
            'address' => $address,
            'phone' => $phone,
            'email' => $email,
            'status' => $status,
            'id' => $id
        ]);
    }

    /**
     * Chuyển đổi trạng thái (Active <-> Inactive)
     * 
     * @param int $id
     * @param string $currentStatus
     * @return bool
     */
    public function toggleStatus($id, $currentStatus) {
        $newStatus = ($currentStatus === 'Active') ? 'Inactive' : 'Active';
        $sql = "UPDATE Branches SET Status = :status, UpdatedAt = GETDATE() WHERE BranchID = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'status' => $newStatus,
            'id' => $id
        ]);
    }
}
