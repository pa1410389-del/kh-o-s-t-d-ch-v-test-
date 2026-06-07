<!-- Load Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6">
    <!-- Welcome card -->
    <div class="bg-gradient-to-r from-slate-900 via-blue-950 to-slate-900 rounded-3xl p-6 md:p-8 text-white shadow-lg border border-slate-800 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2">
            <h2 class="text-xl md:text-2xl font-bold">Xin chào, <?= htmlspecialchars($_SESSION['user_fullname'] ?? 'User', ENT_QUOTES, 'UTF-8') ?>!</h2>
            <p class="text-slate-400 text-xs md:text-sm max-w-xl">Hôm nay hệ thống hoạt động bình thường. Dưới đây là phân tích chi tiết dữ liệu khảo sát và chất lượng dịch vụ khách hàng.</p>
        </div>
        <div class="flex items-center space-x-3 flex-shrink-0">
            <a href="index.php?controller=survey&action=create" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-xs transition-all shadow-md shadow-blue-500/10">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tạo khảo sát</span>
            </a>
            <a href="index.php?controller=report&action=index" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-semibold rounded-xl text-xs transition-all">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Xuất báo cáo</span>
            </a>
        </div>
    </div>

    <!-- Stats Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Branches Stat -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <i data-lucide="store" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider">Chi nhánh</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $stats['total_branches'] ?></span>
            </div>
        </div>

        <!-- Surveys Stat -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600">
                <i data-lucide="clipboard-list" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider">Khảo sát</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $stats['total_surveys'] ?></span>
            </div>
        </div>

        <!-- Responses Stat -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600">
                <i data-lucide="message-square-more" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider">Phản hồi</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= number_format($stats['total_responses']) ?></span>
            </div>
        </div>

        <!-- Average Score Stat -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-amber-50 rounded-xl text-amber-500">
                <i data-lucide="star" class="w-6 h-6 fill-amber-500"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider">Điểm hài lòng</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= number_format($stats['avg_rating'], 1) ?> <span class="text-xs text-slate-400">/ 5.0</span></span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Line Chart: Trend (2/3 width on desktop) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between border-b border-slate-50 pb-3 mb-4">
                <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                    <i data-lucide="trending-up" class="w-4 h-4 text-blue-500"></i>
                    <span>Lượng phản hồi nhận được (7 ngày qua)</span>
                </h3>
                <span class="text-[10px] text-slate-400 font-medium">Cập nhật trực tiếp</span>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Pie Chart: Distribution (1/3 width) -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between border-b border-slate-50 pb-3 mb-4">
                <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                    <i data-lucide="pie-chart" class="w-4 h-4 text-indigo-500"></i>
                    <span>Tỷ lệ mức độ hài lòng (Sao)</span>
                </h3>
            </div>
            <div class="relative h-64 w-full flex items-center justify-center">
                <canvas id="ratingChart"></canvas>
            </div>
        </div>
        
    </div>

    <?php if ($isSuperAdmin): ?>
        <!-- Section 3: Branch comparison (Super Admin only) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Bar Chart: Branch Comparison (2/3 width) -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-50 pb-3 mb-4">
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                        <i data-lucide="bar-chart-3" class="w-4 h-4 text-blue-500"></i>
                        <span>So sánh điểm hài lòng trung bình giữa các chi nhánh</span>
                    </h3>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="branchChart"></canvas>
                </div>
            </div>

            <!-- Branch Rankings (1/3 width) -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                <div class="border-b border-slate-50 pb-3">
                    <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                        <i data-lucide="award" class="w-4 h-4 text-amber-500"></i>
                        <span>Hiệu suất chi nhánh</span>
                    </h3>
                </div>
                
                <div class="space-y-4">
                    <!-- Top Best -->
                    <div>
                        <span class="block text-[10px] font-bold text-emerald-600 uppercase tracking-wider mb-2">Top Chi nhánh tốt nhất</span>
                        <div class="space-y-2">
                            <?php if (empty($topBest)): ?>
                                <p class="text-xs text-slate-400 italic">Chưa xếp hạng...</p>
                            <?php else: ?>
                                <?php foreach (array_slice($topBest, 0, 2) as $index => $b): ?>
                                    <div class="flex items-center justify-between p-2 rounded-xl bg-emerald-50/50 border border-emerald-100 text-xs">
                                        <span class="font-semibold text-slate-800 truncate max-w-[120px]"><?= htmlspecialchars($b['BranchName'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <div class="flex items-center space-x-1">
                                            <span class="font-bold text-emerald-700"><?= number_format($b['AvgRating'], 1) ?></span>
                                            <i data-lucide="star" class="w-3.5 h-3.5 text-amber-500 fill-amber-500"></i>
                                            <span class="text-[9px] text-slate-400">(<?= $b['ResponseCount'] ?> lượt)</span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Top Needs Improvement -->
                    <div>
                        <span class="block text-[10px] font-bold text-red-600 uppercase tracking-wider mb-2">Chi nhánh cần cải thiện</span>
                        <div class="space-y-2">
                            <?php if (empty($topWorst)): ?>
                                <p class="text-xs text-slate-400 italic">Chưa xếp hạng...</p>
                            <?php else: ?>
                                <?php foreach (array_slice($topWorst, 0, 2) as $index => $b): ?>
                                    <div class="flex items-center justify-between p-2 rounded-xl bg-red-50/50 border border-red-100 text-xs">
                                        <span class="font-semibold text-slate-800 truncate max-w-[120px]"><?= htmlspecialchars($b['BranchName'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <div class="flex items-center space-x-1">
                                            <span class="font-bold text-red-700"><?= number_format($b['AvgRating'], 1) ?></span>
                                            <i data-lucide="star" class="w-3.5 h-3.5 text-slate-300"></i>
                                            <span class="text-[9px] text-slate-400">(<?= $b['ResponseCount'] ?> lượt)</span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Section 4: Recent System Activity Logs (Super Admin only) -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-50 pb-3 mb-4">
                <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                    <i data-lucide="history" class="w-4 h-4 text-slate-500"></i>
                    <span>Nhật ký hoạt động hệ thống gần đây</span>
                </h3>
                <a href="index.php?controller=logs&action=index" class="text-xs text-blue-600 hover:text-blue-700 font-semibold transition-colors flex items-center gap-1">
                    <span>Xem tất cả</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            
            <div class="flow-root">
                <ul class="-mb-8">
                    <?php if (empty($recentLogs)): ?>
                        <p class="text-xs text-slate-400 italic text-center py-4">Chưa ghi nhận hoạt động nào.</p>
                    <?php else: ?>
                        <?php foreach ($recentLogs as $index => $log): ?>
                            <li>
                                <div class="relative pb-8">
                                    <?php if ($index !== count($recentLogs) - 1): ?>
                                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                                    <?php endif; ?>
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 border border-slate-200">
                                                <i data-lucide="activity" class="w-4 h-4"></i>
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                            <div>
                                                <p class="text-xs text-slate-800">
                                                    <span class="font-bold text-slate-900"><?= htmlspecialchars($log['FullName'] ?? 'User', ENT_QUOTES, 'UTF-8') ?></span>
                                                    đã thực hiện <span class="font-semibold text-blue-700"><?= htmlspecialchars($log['Action'], ENT_QUOTES, 'UTF-8') ?></span>:
                                                    <span class="text-slate-500 font-medium"><?= htmlspecialchars($log['Description'], ENT_QUOTES, 'UTF-8') ?></span>
                                                </p>
                                            </div>
                                            <div class="text-right text-[10px] whitespace-nowrap text-slate-400 font-medium">
                                                <span><?= date('H:i d/m/Y', strtotime($log['CreatedAt'])) ?></span>
                                                <span class="block font-mono text-[9px]"><?= $log['IPAddress'] ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

</div>

<!-- Initialize Charts -->
<script>
    // 1. Line Chart: Trend Data
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($trendLabels) ?>,
            datasets: [{
                label: 'Số lượng phản hồi',
                data: <?= json_encode($trendValues) ?>,
                borderColor: '#2563eb', // blue-600
                backgroundColor: 'rgba(37, 99, 235, 0.05)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#2563eb',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 }
                }
            }
        }
    });

    // 2. Pie Chart: Satisfaction Rating Distribution
    const ratingCtx = document.getElementById('ratingChart').getContext('2d');
    new Chart(ratingCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($ratingLabels) ?>,
            datasets: [{
                data: <?= json_encode($ratingValues) ?>,
                backgroundColor: [
                    '#f87171', // 1 star - red-400
                    '#fb923c', // 2 stars - orange-400
                    '#fde047', // 3 stars - yellow-300
                    '#a3e635', // 4 stars - lime-400
                    '#34d399'  // 5 stars - emerald-400
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, font: { size: 10 } }
                }
            },
            cutout: '65%'
        }
    });

    // 3. Bar Chart: Branch Comparisons (Super Admin only)
    <?php if ($isSuperAdmin): ?>
        <?php
        $branchNames = array_map(function($b) { return $b['BranchName']; }, $branchComparisons);
        $branchRatings = array_map(function($b) { return round($b['AvgRating'], 2); }, $branchComparisons);
        ?>
        const branchCtx = document.getElementById('branchChart').getContext('2d');
        new Chart(branchCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($branchNames) ?>,
                datasets: [{
                    label: 'Điểm trung bình',
                    data: <?= json_encode($branchRatings) ?>,
                    backgroundColor: 'rgba(37, 99, 235, 0.8)',
                    hoverBackgroundColor: '#2563eb',
                    borderRadius: 8,
                    barThickness: 24
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 5.0,
                        ticks: { stepSize: 1.0 }
                    }
                }
            }
        });
    <?php endif; ?>
</script>
