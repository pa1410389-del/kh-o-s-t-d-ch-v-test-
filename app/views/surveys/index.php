<?php
// Calculate statistics
$total = count($surveys);
$open = count(array_filter($surveys, function($s) { return $s['Status'] === 1; }));
$draft = count(array_filter($surveys, function($s) { return $s['Status'] === 0; }));
$closed = count(array_filter($surveys, function($s) { return $s['Status'] === 2; }));
?>

<div class="space-y-6">
    <!-- Header with Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Danh sách khảo sát</h2>
            <p class="text-xs text-slate-500">Tạo, cập nhật và theo dõi các chiến dịch khảo sát dịch vụ khách hàng</p>
        </div>
        <div>
            <a href="index.php?controller=survey&action=create" 
               class="inline-flex items-center space-x-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm shadow-md shadow-blue-500/10 transition-all cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tạo khảo sát mới</span>
            </a>
        </div>
    </div>

    <!-- Stats Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <i data-lucide="file-text" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Tổng số</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $total ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600">
                <div class="relative flex">
                    <span class="animate-ping absolute inline-flex h-3 w-3 rounded-full bg-emerald-400 opacity-75 right-0 top-0"></span>
                    <i data-lucide="play" class="w-5 h-5"></i>
                </div>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Đang mở</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $open ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-slate-100 rounded-xl text-slate-500">
                <i data-lucide="archive" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Bản nháp</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $draft ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-red-50 rounded-xl text-red-500">
                <i data-lucide="square" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Đã đóng</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $closed ?></span>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Tiêu đề khảo sát</th>
                        <th class="px-6 py-4">Phạm vi áp dụng</th>
                        <th class="px-6 py-4">Thời gian diễn ra</th>
                        <th class="px-6 py-4 text-center">Trạng thái</th>
                        <th class="px-6 py-4 text-center">Câu hỏi</th>
                        <th class="px-6 py-4 text-center">QR Code</th>
                        <th class="px-6 py-4 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    <?php if (empty($surveys)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                <i data-lucide="info" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                Chưa có khảo sát nào được tạo!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($surveys as $survey): ?>
                            <tr class="hover:bg-slate-50/50 transition-all">
                                <td class="px-6 py-4 max-w-xs md:max-w-sm">
                                    <div class="flex flex-col space-y-0.5">
                                        <span class="font-semibold text-slate-900 block truncate" title="<?= htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <span class="text-xs text-slate-400 truncate block max-w-[280px]">
                                            <?= htmlspecialchars($survey['Description'] ?: 'Không có mô tả', ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if ($survey['BranchID'] === null): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200">
                                            Hệ thống (Chung)
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                            <i data-lucide="store" class="w-3 h-3 mr-1"></i>
                                            <?= htmlspecialchars($survey['BranchName'] ?? 'Chi nhánh riêng', ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col text-xs text-slate-500 space-y-0.5">
                                        <span>Từ: <?= date('d/m/Y', strtotime($survey['StartDate'])) ?></span>
                                        <span>Đến: <?= date('d/m/Y', strtotime($survey['EndDate'])) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if ($survey['Status'] === 0): ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                            Bản nháp
                                        </span>
                                    <?php elseif ($survey['Status'] === 1): ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đang mở (Open)
                                        </span>
                                    <?php elseif ($survey['Status'] === 2): ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600 border border-red-100">
                                            Đã đóng (Closed)
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="index.php?controller=question&action=manage&survey_id=<?= $survey['SurveyID'] ?>" 
                                       class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-slate-50 hover:bg-blue-50 text-slate-600 hover:text-blue-600 font-semibold rounded-lg text-xs border border-slate-200 hover:border-blue-200 transition-all">
                                        <i data-lucide="help-circle" class="w-3.5 h-3.5"></i>
                                        <span>Thiết lập</span>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="index.php?controller=survey&action=qrcode&id=<?= $survey['SurveyID'] ?>" 
                                       class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 font-semibold rounded-lg text-xs border border-slate-200 hover:border-indigo-200 transition-all">
                                        <i data-lucide="qr-code" class="w-3.5 h-3.5"></i>
                                        <span>Mã QR</span>
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <!-- Open Survey -->
                                        <?php if ($survey['Status'] !== 1): ?>
                                            <a href="index.php?controller=survey&action=changeStatus&id=<?= $survey['SurveyID'] ?>&status=1" 
                                               class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all"
                                               title="Mở khảo sát">
                                                <i data-lucide="play-circle" class="w-4 h-4"></i>
                                            </a>
                                        <?php endif; ?>

                                        <!-- Close Survey -->
                                        <?php if ($survey['Status'] === 1): ?>
                                            <a href="index.php?controller=survey&action=changeStatus&id=<?= $survey['SurveyID'] ?>&status=2" 
                                               class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all"
                                               title="Tạm đóng khảo sát">
                                                <i data-lucide="pause-circle" class="w-4 h-4"></i>
                                            </a>
                                        <?php endif; ?>

                                         <!-- Statistics -->
                                         <a href="index.php?controller=report&action=detail&survey_id=<?= $survey['SurveyID'] ?>" 
                                            class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all"
                                            title="Xem thống kê chi tiết">
                                             <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                                         </a>

                                         <!-- Edit -->
                                         <a href="index.php?controller=survey&action=edit&id=<?= $survey['SurveyID'] ?>" 
                                            class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all"
                                            title="Chỉnh sửa thông tin">
                                             <i data-lucide="edit" class="w-4 h-4"></i>
                                         </a>

                                        <!-- Soft Delete -->
                                        <a href="index.php?controller=survey&action=delete&id=<?= $survey['SurveyID'] ?>" 
                                           class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa mềm khảo sát này? Thao tác này sẽ ẩn khảo sát nhưng giữ nguyên dữ liệu phản hồi cũ.')"
                                           title="Xóa khảo sát (xóa mềm)">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
