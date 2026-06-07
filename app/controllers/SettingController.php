<?php
// app/controllers/SettingController.php

namespace App\Controllers;

use App\Models\Setting;
use App\Models\ActivityLog;

class SettingController extends Controller {
    private $settingModel;
    private $logModel;

    public function __construct() {
        $this->settingModel = new Setting();
        $this->logModel = new ActivityLog();
    }

    /**
     * Hiển thị giao diện cấu hình hệ thống
     */
     public function index() {
        $settings = $this->settingModel->getAll();
        
        // Gán các giá trị mặc định nếu chưa tồn tại trong DB
        $systemName = $settings['SYSTEM_NAME'] ?? 'Hệ thống Khảo sát & Phân tích Chất lượng Dịch vụ';
        $companyName = $settings['COMPANY_NAME'] ?? 'Tập đoàn CommUnity';
        $allowDuplicate = $settings['ALLOW_DUPLICATE_RESPONSE'] ?? '1';
        $alertOnNeg = $settings['ALERT_ON_NEGATIVE'] ?? '1';
        $negThreshold = $settings['NEGATIVE_THRESHOLD'] ?? '2';
        $alertEmail = $settings['ALERT_EMAIL_RECIPIENT'] ?? 'admin@example.com';

        $successMessage = $_SESSION['settings_success'] ?? '';
        unset($_SESSION['settings_success']);

        $errorMessage = $_SESSION['settings_error'] ?? '';
        unset($_SESSION['settings_error']);

        $this->render('settings/index', [
            'pageTitle' => 'Cấu hình hệ thống',
            'pageHeader' => 'Cấu hình Hệ thống',
            'systemName' => $systemName,
            'companyName' => $companyName,
            'allowDuplicate' => $allowDuplicate,
            'alertOnNeg' => $alertOnNeg,
            'negThreshold' => $negThreshold,
            'alertEmail' => $alertEmail,
            'success' => $successMessage,
            'error' => $errorMessage
        ], 'admin');
    }

    /**
     * Cập nhật cấu hình hệ thống
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=setting&action=index');
        }

        $systemName = trim($_POST['system_name'] ?? '');
        $companyName = trim($_POST['company_name'] ?? '');
        $allowDuplicate = $_POST['allow_duplicate_response'] ?? '1';
        $alertOnNeg = $_POST['alert_on_negative'] ?? '1';
        $negThreshold = trim($_POST['negative_threshold'] ?? '2');
        $alertEmail = trim($_POST['alert_email_recipient'] ?? 'admin@example.com');

        if (empty($systemName) || empty($companyName)) {
            $_SESSION['settings_error'] = 'Tên hệ thống và Tên doanh nghiệp không được để trống!';
            $this->redirect('index.php?controller=setting&action=index');
        }

        try {
            // Cập nhật cấu hình
            $this->settingModel->setVal('SYSTEM_NAME', $systemName);
            $this->settingModel->setVal('COMPANY_NAME', $companyName);
            $this->settingModel->setVal('ALLOW_DUPLICATE_RESPONSE', $allowDuplicate);
            $this->settingModel->setVal('ALERT_ON_NEGATIVE', $alertOnNeg);
            $this->settingModel->setVal('NEGATIVE_THRESHOLD', $negThreshold);
            $this->settingModel->setVal('ALERT_EMAIL_RECIPIENT', $alertEmail);

            // Ghi nhật ký hệ thống
            $this->logModel->log(
                $_SESSION['user_id'],
                'Cập nhật cấu hình',
                "Cập nhật cấu hình hệ thống: Tên HT='$systemName', Doanh nghiệp='$companyName', Cho phép trùng=$allowDuplicate, Cảnh báo=$alertOnNeg, Ngưỡng=$negThreshold, Email=$alertEmail"
            );

            $_SESSION['settings_success'] = 'Cập nhật cấu hình hệ thống thành công!';
        } catch (\Exception $e) {
            $_SESSION['settings_error'] = 'Lỗi khi cập nhật cấu hình: ' . $e->getMessage();
        }

        $this->redirect('index.php?controller=setting&action=index');
    }
}
