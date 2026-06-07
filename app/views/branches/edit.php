<div class="max-w-2xl mx-auto">
    <!-- Breadcrumbs / Back button -->
    <div class="mb-4">
        <a href="index.php?controller=branch&action=index" class="inline-flex items-center space-x-1.5 text-xs text-slate-400 hover:text-slate-600 font-medium transition-all">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <!-- Header Page -->
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-2 bg-blue-100 rounded-xl text-blue-600">
            <i data-lucide="edit" class="w-6 h-6"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Chỉnh sửa chi nhánh</h2>
            <p class="text-xs text-slate-500">Cập nhật thông tin chi nhánh: <?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
        <!-- Error Alert -->
        <?php if (!empty($error)): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 flex items-start space-x-3 text-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 text-red-500 mt-0.5"></i>
                <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <form action="index.php?controller=branch&action=update" method="POST" class="space-y-6">
            <!-- Hidden ID field -->
            <input type="hidden" name="id" value="<?= $branch['BranchID'] ?>">

            <!-- Branch Name -->
            <div>
                <label for="branch_name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Tên chi nhánh <span class="text-red-500">*</span>
                </label>
                <input id="branch_name" name="branch_name" type="text" required
                    value="<?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?>"
                    class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                    placeholder="Ví dụ: Chi nhánh Quận 1, Chi nhánh Hà Nội...">
            </div>

            <!-- Address -->
            <div>
                <label for="address" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Địa chỉ chi nhánh
                </label>
                <input id="address" name="address" type="text"
                    value="<?= htmlspecialchars($branch['Address'] ?: '', ENT_QUOTES, 'UTF-8') ?>"
                    class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                    placeholder="Nhập địa chỉ chi tiết...">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Số điện thoại liên hệ
                    </label>
                    <input id="phone" name="phone" type="tel"
                        value="<?= htmlspecialchars($branch['Phone'] ?: '', ENT_QUOTES, 'UTF-8') ?>"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Số điện thoại bàn hoặc di động...">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Email liên hệ
                    </label>
                    <input id="email" name="email" type="email"
                        value="<?= htmlspecialchars($branch['Email'] ?: '', ENT_QUOTES, 'UTF-8') ?>"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Email đại diện chi nhánh...">
                </div>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Trạng thái hoạt động
                </label>
                <select id="status" name="status"
                    class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                    <option value="Active" <?= $branch['Status'] === 'Active' ? 'selected' : '' ?>>Đang hoạt động (Active)</option>
                    <option value="Inactive" <?= $branch['Status'] === 'Inactive' ? 'selected' : '' ?>>Tạm khóa (Inactive)</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-50">
                <a href="index.php?controller=branch&action=index" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm font-medium transition-all">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium shadow-md shadow-blue-500/10 transition-all flex items-center space-x-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Cập nhật chi nhánh</span>
                </button>
            </div>
        </form>
    </div>
</div>
