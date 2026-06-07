<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-2 bg-blue-100 rounded-xl text-blue-600">
            <i data-lucide="history" class="w-6 h-6"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Nhật ký hoạt động</h2>
            <p class="text-xs text-slate-500">Giám sát các thao tác đăng nhập, thêm/sửa/xóa của người dùng trên hệ thống</p>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Thời gian</th>
                        <th class="px-6 py-4">Người thực hiện</th>
                        <th class="px-6 py-4">Hành động</th>
                        <th class="px-6 py-4">Chi tiết nội dung</th>
                        <th class="px-6 py-4">Địa chỉ IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400 text-sm">
                                <i data-lucide="info" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                Chưa có nhật ký hoạt động nào được ghi lại!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <tr class="hover:bg-slate-50/30 transition-all">
                                <td class="px-6 py-3.5 text-slate-400 font-medium whitespace-nowrap">
                                    <?= date('d/m/Y H:i:s', strtotime($log['CreatedAt'])) ?>
                                </td>
                                <td class="px-6 py-3.5">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-slate-800"><?= htmlspecialchars($log['FullName'] ?? 'User', ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="text-[10px] text-slate-400 font-mono">@<?= htmlspecialchars($log['Username'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                        <?= htmlspecialchars($log['Action'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-500 font-medium max-w-md truncate" title="<?= htmlspecialchars($log['Description'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($log['Description'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-3.5 font-mono text-[10px] text-slate-400">
                                    <?= htmlspecialchars($log['IPAddress'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
