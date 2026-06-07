<?php
// Calculate statistics
$total = count($users);
$admins = count(array_filter($users, function($u) { return $u['Role'] === 'SuperAdmin'; }));
$managers = $total - $admins;
?>

<div class="space-y-6">
    <!-- Header with Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Danh sách tài khoản</h2>
            <p class="text-xs text-slate-500">Xem và quản lý thông tin, phân quyền người dùng trong hệ thống</p>
        </div>
        <div>
            <a href="index.php?controller=user&action=create" 
               class="inline-flex items-center space-x-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm shadow-md shadow-blue-500/10 transition-all cursor-pointer">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tạo tài khoản mới</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider">Tổng số tài khoản</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $total ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600">
                <i data-lucide="shield" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider">Super Admin</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $admins ?></span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex items-center space-x-4">
            <div class="p-3 bg-slate-50 rounded-xl text-slate-600">
                <i data-lucide="user-cog" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="block text-xs text-slate-400 font-semibold uppercase tracking-wider">Branch Manager</span>
                <span class="block text-xl font-bold text-slate-800 mt-0.5"><?= $managers ?></span>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Họ và tên</th>
                        <th class="px-6 py-4">Tên đăng nhập</th>
                        <th class="px-6 py-4">Vai trò</th>
                        <th class="px-6 py-4">Chi nhánh quản lý</th>
                        <th class="px-6 py-4 text-center">Trạng thái</th>
                        <th class="px-6 py-4">Ngày tạo</th>
                        <th class="px-6 py-4 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                <i data-lucide="info" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                Chưa có tài khoản nào được tạo!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr class="hover:bg-slate-50/50 transition-all">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    <?= htmlspecialchars($user['FullName'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-500">
                                    <?= htmlspecialchars($user['Username'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if ($user['Role'] === 'SuperAdmin'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            Super Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                            Branch Manager
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    <?= $user['BranchID'] ? htmlspecialchars($user['BranchName'], ENT_QUOTES, 'UTF-8') : '<span class="text-xs text-slate-400 font-medium italic">Không gán (Toàn hệ thống)</span>' ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if ($user['Status'] === 'Active'): ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Hoạt động
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100">
                                            Bị khóa
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    <?= date('d/m/Y H:i', strtotime($user['CreatedAt'])) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center">
                                        <a href="index.php?controller=user&action=edit&id=<?= $user['UserID'] ?>" 
                                           class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all"
                                           title="Chỉnh sửa">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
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
