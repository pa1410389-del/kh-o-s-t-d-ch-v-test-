<div class="max-w-2xl mx-auto">
    <!-- Breadcrumbs -->
    <div class="mb-4">
        <a href="index.php?controller=user&action=index" class="inline-flex items-center space-x-1.5 text-xs text-slate-400 hover:text-slate-600 font-medium transition-all">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Quay lại danh sách tài khoản</span>
        </a>
    </div>

    <!-- Header Page -->
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-2 bg-blue-100 rounded-xl text-blue-600">
            <i data-lucide="edit" class="w-6 h-6"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Cập nhật tài khoản</h2>
            <p class="text-xs text-slate-500">Chỉnh sửa thông tin tài khoản: <?= htmlspecialchars($user['Username'], ENT_QUOTES, 'UTF-8') ?></p>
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

        <form action="index.php?controller=user&action=update" method="POST" class="space-y-6">
            <!-- Hidden ID field -->
            <input type="hidden" name="id" value="<?= $user['UserID'] ?>">

            <!-- Username (Readonly) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Tên đăng nhập (Không thể thay đổi)
                </label>
                <input type="text" readonly disabled
                    value="<?= htmlspecialchars($user['Username'], ENT_QUOTES, 'UTF-8') ?>"
                    class="block w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-sm cursor-not-allowed font-mono">
            </div>

            <!-- Full Name -->
            <div>
                <label for="fullname" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Họ và tên người dùng <span class="text-red-500">*</span>
                </label>
                <input id="fullname" name="fullname" type="text" required
                    value="<?= htmlspecialchars($user['FullName'], ENT_QUOTES, 'UTF-8') ?>"
                    class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                    placeholder="Nhập họ và tên đầy đủ...">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Role selection -->
                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Vai trò phân quyền
                    </label>
                    <select id="role" name="role" onchange="toggleBranchField()"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                        <option value="BranchManager" <?= $user['Role'] === 'BranchManager' ? 'selected' : '' ?>>Branch Manager (Quản lý chi nhánh)</option>
                        <option value="SuperAdmin" <?= $user['Role'] === 'SuperAdmin' ? 'selected' : '' ?>>Super Admin (Quản trị toàn hệ thống)</option>
                    </select>
                </div>

                <!-- Branch selection -->
                <div id="branch-select-container">
                    <label for="branch_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Chi nhánh trực thuộc
                    </label>
                    <select id="branch_id" name="branch_id"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                        <option value="">(Chọn chi nhánh trực thuộc...)</option>
                        <?php foreach ($branches as $branch): ?>
                            <option value="<?= $branch['BranchID'] ?>" <?= $user['BranchID'] == $branch['BranchID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Trạng thái tài khoản
                </label>
                <select id="status" name="status"
                    class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                    <option value="Active" <?= $user['Status'] === 'Active' ? 'selected' : '' ?>>Hoạt động bình thường (Active)</option>
                    <option value="Locked" <?= $user['Status'] === 'Locked' ? 'selected' : '' ?>>Khóa tài khoản (Locked)</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-50">
                <a href="index.php?controller=user&action=index" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm font-medium transition-all">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium shadow-md shadow-blue-500/10 transition-all flex items-center space-x-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Cập nhật tài khoản</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Show/hide branch selection based on role
    function toggleBranchField() {
        const roleSelect = document.getElementById('role');
        const branchContainer = document.getElementById('branch-select-container');
        const branchSelect = document.getElementById('branch_id');

        if (roleSelect.value === 'SuperAdmin') {
            branchContainer.classList.add('hidden');
            branchSelect.value = ''; // clear value
            branchSelect.removeAttribute('required');
        } else {
            branchContainer.classList.remove('hidden');
            branchSelect.setAttribute('required', 'required');
        }
    }
    
    // Run on load
    window.onload = function() {
        toggleBranchField();
        lucide.createIcons();
    }
</script>
