<?php
// app/controllers/DashboardController.php

namespace App\Controllers;

use App\Models\Dashboard;
use App\Models\ActivityLog;

class DashboardController extends Controller {
    private $dashboardModel;
    private $logModel;

    public function __construct() {
        $this->dashboardModel = new Dashboard();
        $this->logModel = new ActivityLog();
    }

    /**
     * Hiển thị bảng điều khiển Dashboard phân tích thống kê
     */
    public function index() {
        // Phân quyền chi nhánh
        $isSuperAdmin = ($_SESSION['user_role'] === 'SuperAdmin');
        $branchId = $isSuperAdmin ? null : $_SESSION['branch_id'];

        // 1. Chỉ số tổng hợp
        $stats = $this->dashboardModel->getSummaryStats($branchId);

        // 2. Dữ liệu Pie Chart (Phân bố sao)
        $ratingDistribution = $this->dashboardModel->getRatingDistribution($branchId);

        // 3. Dữ liệu Line Chart (Xu hướng 7 ngày gần nhất)
        $trendDataRaw = $this->dashboardModel->getResponseTrend($branchId);
        
        // Format dữ liệu line chart 7 ngày qua đầy đủ (kể cả những ngày 0 phản hồi)
        $trendLabels = [];
        $trendValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateStr = date('Y-m-d', strtotime("-$i days"));
            $displayDate = date('d/m', strtotime($dateStr));
            $trendLabels[] = $displayDate;
            $trendValues[] = $trendDataRaw[$dateStr] ?? 0;
        }

        // 4. Dữ liệu chỉ dành cho Super Admin (So sánh và Xếp hạng)
        $branchComparisons = [];
        $topBestBranches = [];
        $topWorstBranches = [];
        $recentLogs = [];

        if ($isSuperAdmin) {
            // So sánh các chi nhánh (Bar Chart)
            $branchComparisons = $this->dashboardModel->getBranchComparison();
            
            // Top 5 tốt nhất
            $topBestBranches = $this->dashboardModel->getBranchRanking('DESC', 5);
            
            // Top 5 cần cải thiện
            $topWorstBranches = $this->dashboardModel->getBranchRanking('ASC', 5);

            // Nhật ký hoạt động gần đây
            $recentLogs = array_slice($this->logModel->getAll(), 0, 5);
        }

        $this->render('dashboard/index', [
            'pageTitle' => 'Bảng điều khiển',
            'pageHeader' => 'Phân tích & Thống kê Chất lượng Dịch vụ',
            'isSuperAdmin' => $isSuperAdmin,
            'stats' => $stats,
            'ratingLabels' => array_keys($ratingDistribution),
            'ratingValues' => array_values($ratingDistribution),
            'trendLabels' => $trendLabels,
            'trendValues' => $trendValues,
            'branchComparisons' => $branchComparisons,
            'topBest' => $topBestBranches,
            'topWorst' => $topWorstBranches,
            'recentLogs' => $recentLogs
        ], 'admin');
    }
}
