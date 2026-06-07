<?php
// Calculate statistics
$totalBranches = count($branches);
$activeBranches = count(array_filter($branches, function($b) { return $b['Status'] === 'Active'; }));
$inactiveBranches = $totalBranches - $activeBranches;
?>

<div class="space-y-6">
    <!-- Header with Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Danh sách chi nhánh</h2>
            <p class="text-xs text-slate-500">Xem và quản lý thông tin các điểm chi nhánh của hệ thống</p>
        </div>
        <div>
            <a href="index.php?controller=branch&action=create" 
               class="inline-flex items-center space-x-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm shadow-md shadow-blue-500/10 transition-all cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Thêm chi nhánh</span>
            </a>
        </div>
    </div>

    <!-- Stats Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <i data-lucide="store" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Tổng số chi nhánh</span>
                <span class="block text-2xl font-bold text-slate-800 mt-0.5"><?= $totalBranches ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-emerald-50 rounded-xl text-emerald-600">
                <i data-lucide="check-circle" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Chi nhánh hoạt động</span>
                <span class="block text-2xl font-bold text-slate-800 mt-0.5"><?= $activeBranches ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-red-50 rounded-xl text-red-600">
                <i data-lucide="x-circle" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-medium uppercase tracking-wider">Tạm khóa</span>
                <span class="block text-2xl font-bold text-slate-800 mt-0.5"><?= $inactiveBranches ?></span>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Tên chi nhánh</th>
                        <th class="px-6 py-4">Địa chỉ</th>
                        <th class="px-6 py-4">Liên hệ</th>
                        <th class="px-6 py-4 text-center">Trạng thái</th>
                        <th class="px-6 py-4">Ngày tạo</th>
                        <th class="px-6 py-4 text-center">QR Code</th>
                        <th class="px-6 py-4 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    <?php if (empty($branches)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                <i data-lucide="info" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                Chưa có chi nhánh nào được cấu hình trong hệ thống!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($branches as $branch): ?>
                            <tr class="hover:bg-slate-50/50 transition-all">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    <?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-4 text-slate-500 max-w-xs truncate">
                                    <?= htmlspecialchars($branch['Address'] ?: 'Chưa cập nhật', ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col space-y-0.5 text-xs">
                                        <span class="flex items-center text-slate-700">
                                            <i data-lucide="phone" class="w-3 h-3 mr-1 text-slate-400"></i>
                                            <?= htmlspecialchars($branch['Phone'] ?: '--', ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <span class="flex items-center text-slate-500">
                                            <i data-lucide="mail" class="w-3 h-3 mr-1 text-slate-400"></i>
                                            <?= htmlspecialchars($branch['Email'] ?: '--', ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if ($branch['Status'] === 'Active'): ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Hoạt động
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                            Tạm khóa
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    <?= date('d/m/Y H:i', strtotime($branch['CreatedAt'])) ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if ($branch['Status'] === 'Active'): ?>
                                        <a href="index.php?controller=branch&action=qrcode&id=<?= $branch['BranchID'] ?>" 
                                           class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 font-semibold rounded-lg text-xs border border-slate-200 hover:border-indigo-200 transition-all">
                                            <i data-lucide="qr-code" class="w-3.5 h-3.5"></i>
                                            <span>Mã QR</span>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400 font-medium italic">Không khả dụng</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2.5">
                                        <a href="index.php?controller=branch&action=edit&id=<?= $branch['BranchID'] ?>" 
                                           class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all"
                                           title="Chỉnh sửa">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </a>
                                        
                                        <?php if ($branch['Status'] === 'Active'): ?>
                                            <a href="index.php?controller=branch&action=toggleStatus&id=<?= $branch['BranchID'] ?>" 
                                               class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all"
                                               onclick="return confirm('Bạn có chắc chắn muốn khóa chi nhánh này?')"
                                               title="Khóa chi nhánh">
                                                <i data-lucide="lock" class="w-4 h-4"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?controller=branch&action=toggleStatus&id=<?= $branch['BranchID'] ?>" 
                                               class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all"
                                               onclick="return confirm('Bạn có chắc chắn muốn mở khóa chi nhánh này?')"
                                               title="Mở khóa chi nhánh">
                                                <i data-lucide="unlock" class="w-4 h-4"></i>
                                            </a>
                                        <?php endif; ?>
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
