<div class="max-w-xl mx-auto">
    <!-- Header Page -->
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-2 bg-blue-100 rounded-xl text-blue-600">
            <i data-lucide="key-round" class="w-6 h-6"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Đổi mật khẩu tài khoản</h2>
            <p class="text-xs text-slate-500">Cập nhật mật khẩu bảo mật định kỳ để bảo vệ tài khoản</p>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
        <!-- Success Alert -->
        <?php if (!empty($success)): ?>
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800 flex items-start space-x-3 text-sm">
                <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-500 mt-0.5"></i>
                <span><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <!-- Error Alert -->
        <?php if (!empty($error)): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 flex items-start space-x-3 text-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 text-red-500 mt-0.5"></i>
                <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <form action="index.php?controller=auth&action=changePassword" method="POST" class="space-y-6">
            <!-- Current Password -->
            <div>
                <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Mật khẩu hiện tại <span class="text-red-500">*</span>
                </label>
                <div class="relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="lock" class="w-4.5 h-4.5"></i>
                    </div>
                    <input id="current_password" name="current_password" type="password" required
                        class="block w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Nhập mật khẩu hiện tại...">
                </div>
            </div>

            <!-- New Password -->
            <div>
                <label for="new_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Mật khẩu mới <span class="text-red-500">*</span>
                </label>
                <div class="relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="shield-check" class="w-4.5 h-4.5"></i>
                    </div>
                    <input id="new_password" name="new_password" type="password" required
                        class="block w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Tối thiểu 6 ký tự...">
                </div>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="confirm_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Xác nhận mật khẩu mới <span class="text-red-500">*</span>
                </label>
                <div class="relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="shield-alert" class="w-4.5 h-4.5"></i>
                    </div>
                    <input id="confirm_password" name="confirm_password" type="password" required
                        class="block w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Nhập lại mật khẩu mới...">
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-2">
                <a href="index.php" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm font-medium transition-all">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium shadow-md shadow-blue-500/10 transition-all flex items-center space-x-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Cập nhật mật khẩu</span>
                </button>
            </div>
        </form>
    </div>
</div>
