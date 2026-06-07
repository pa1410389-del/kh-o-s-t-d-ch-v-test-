<?php
// app/controllers/LogsController.php

namespace App\Controllers;

use App\Models\ActivityLog;

class LogsController extends Controller {
    private $logModel;

    public function __construct() {
        $this->logModel = new ActivityLog();
    }

    /**
     * Hiển thị danh sách nhật ký hoạt động hệ thống
     */
    public function index() {
        $logs = $this->logModel->getAll();

        $this->render('logs/index', [
            'pageTitle' => 'Nhật ký hoạt động',
            'pageHeader' => 'Nhật ký Hoạt động Hệ thống',
            'logs' => $logs
        ], 'admin');
    }
}
