<!-- app/views/resolutions/index.php -->
<?php
$totalTickets = count($tickets);
$pendingCount = count(array_filter($tickets, function($t) { return $t['Status'] === 'Pending'; }));
$inProgressCount = count(array_filter($tickets, function($t) { return $t['Status'] === 'InProgress'; }));
$resolvedCount = count(array_filter($tickets, function($t) { return $t['Status'] === 'Resolved'; }));
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Xử lý khiếu nại / phản hồi tiêu cực</h2>
            <p class="text-xs text-slate-500">Giám sát và khắc phục sự cố khách hàng phản hồi không tốt về chất lượng dịch vụ.</p>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if (!empty($success)): ?>
        <div class="flex items-center space-x-3 p-4 bg-emerald-50 border border-emerald-200/50 text-emerald-800 rounded-2xl shadow-sm transition-all duration-300">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
            <span class="text-sm font-medium"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="flex items-center space-x-3 p-4 bg-red-50 border border-red-200/50 text-red-800 rounded-2xl shadow-sm transition-all duration-300">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
            <span class="text-sm font-medium"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <i data-lucide="inbox" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Tổng số khiếu nại</span>
                <span class="block text-2xl font-bold text-slate-800 mt-0.5"><?= $totalTickets ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-amber-50 rounded-xl text-amber-600">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Chưa xử lý (Pending)</span>
                <span class="block text-2xl font-bold text-slate-855 mt-0.5 text-amber-600"><?= $pendingCount ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600">
                <i data-lucide="loader" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Đang xử lý (InProgress)</span>
                <span class="block text-2xl font-bold text-slate-800 mt-0.5 text-indigo-600"><?= $inProgressCount ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Đã khắc phục (Resolved)</span>
                <span class="block text-2xl font-bold text-slate-800 mt-0.5 text-emerald-600"><?= $resolvedCount ?></span>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <form action="index.php" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
            <input type="hidden" name="controller" value="resolution">
            <input type="hidden" name="action" value="index">

            <!-- Filter Status -->
            <div class="space-y-1.5">
                <label for="status" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Trạng thái xử lý</label>
                <select name="status" id="status" class="block w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500">
                    <option value="">Tất cả trạng thái</option>
                    <option value="Pending" <?= $filters['status'] === 'Pending' ? 'selected' : '' ?>>Chờ xử lý (Pending)</option>
                    <option value="InProgress" <?= $filters['status'] === 'InProgress' ? 'selected' : '' ?>>Đang xử lý (InProgress)</option>
                    <option value="Resolved" <?= $filters['status'] === 'Resolved' ? 'selected' : '' ?>>Đã đóng (Resolved)</option>
                </select>
            </div>

            <!-- Filter Branch -->
            <?php if ($_SESSION['user_role'] === 'SuperAdmin'): ?>
                <div class="space-y-1.5">
                    <label for="branch_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Chi nhánh phát sinh</label>
                    <select name="branch_id" id="branch_id" class="block w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500">
                        <option value="">Tất cả chi nhánh</option>
                        <?php foreach ($branches as $b): ?>
                            <option value="<?= $b['BranchID'] ?>" <?= $filters['branch_id'] == $b['BranchID'] ? 'selected' : '' ?>><?= htmlspecialchars($b['BranchName'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Filter Survey -->
            <div class="space-y-1.5">
                <label for="survey_id" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Chiến dịch khảo sát</label>
                <select name="survey_id" id="survey_id" class="block w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500">
                    <option value="">Tất cả khảo sát</option>
                    <?php foreach ($surveys as $s): ?>
                        <option value="<?= $s['SurveyID'] ?>" <?= $filters['survey_id'] == $s['SurveyID'] ? 'selected' : '' ?>><?= htmlspecialchars($s['Title'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center space-x-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-xs shadow-md shadow-blue-500/10 cursor-pointer">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                    <span>Lọc dữ liệu</span>
                </button>
                <a href="index.php?controller=resolution&action=index" class="inline-flex items-center justify-center px-3 py-2 border border-slate-200 hover:border-slate-300 text-slate-500 hover:text-slate-700 font-semibold rounded-xl text-xs">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Mã ticket</th>
                        <th class="px-6 py-4">Thông tin phản hồi</th>
                        <th class="px-6 py-4">Chi nhánh</th>
                        <th class="px-6 py-4 text-center">Trạng thái</th>
                        <th class="px-6 py-4">Thời gian tạo</th>
                        <th class="px-6 py-4">Người giải quyết</th>
                        <th class="px-6 py-4 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    <?php if (empty($tickets)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                <i data-lucide="shield-alert" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                Tuyệt vời! Hiện tại không phát sinh khiếu nại nào chưa được xử lý.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tickets as $t): ?>
                            <tr class="hover:bg-slate-50/50 transition-all">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    #TKT-<?= $t['ResolutionID'] ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col space-y-0.5">
                                        <span class="font-medium text-slate-800"><?= htmlspecialchars($t['SurveyTitle'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="text-[10px] text-slate-400">IP: <?= htmlspecialchars($t['IPAddress'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-500 font-medium">
                                    <?= htmlspecialchars($t['BranchName'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if ($t['Status'] === 'Pending'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                                            Chưa xử lý
                                        </span>
                                    <?php elseif ($t['Status'] === 'InProgress'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            Đang xử lý
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Đã khắc phục
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    <?= date('d/m/Y H:i', strtotime($t['CreatedAt'])) ?>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 font-semibold">
                                    <?= htmlspecialchars($t['ResolvedByName'] ?: '--', ENT_QUOTES, 'UTF-8') ?>
                                    <?php if ($t['ResolvedAt']): ?>
                                        <span class="block text-[10px] text-slate-400 font-normal"><?= date('d/m/Y H:i', strtotime($t['ResolvedAt'])) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="index.php?controller=resolution&action=edit&id=<?= $t['ResolutionID'] ?>" 
                                       class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold rounded-lg text-xs border border-blue-100 transition-all cursor-pointer">
                                        <i data-lucide="wrench" class="w-3.5 h-3.5"></i>
                                        <span>Chi tiết & Xử lý</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
