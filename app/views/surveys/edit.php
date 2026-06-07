<div class="max-w-2xl mx-auto">
    <!-- Breadcrumbs -->
    <div class="mb-4">
        <a href="index.php?controller=survey&action=index" class="inline-flex items-center space-x-1.5 text-xs text-slate-400 hover:text-slate-600 font-medium transition-all">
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
            <h2 class="text-xl font-bold text-slate-900">Chỉnh sửa khảo sát</h2>
            <p class="text-xs text-slate-500">Cập nhật thông tin chiến dịch khảo sát: <?= htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') ?></p>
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

        <form action="index.php?controller=survey&action=update" method="POST" class="space-y-6">
            <!-- Hidden ID field -->
            <input type="hidden" name="id" value="<?= $survey['SurveyID'] ?>">

            <!-- Title -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Tiêu đề khảo sát <span class="text-red-500">*</span>
                    </label>
                    <input id="title" name="title" type="text" required
                        value="<?= htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') ?>"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Ví dụ: Khảo sát chất lượng phục vụ Quý 2/2026...">
                </div>
                <div>
                    <label for="title_en" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Tiêu đề khảo sát (Tiếng Anh - English Title)
                    </label>
                    <input id="title_en" name="title_en" type="text"
                        value="<?= htmlspecialchars($survey['Title_EN'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Enter survey title in English...">
                </div>
            </div>

            <!-- Description -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Mô tả / Lời chào khảo sát
                    </label>
                    <textarea id="description" name="description" rows="4"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Nhập lời mở đầu hoặc hướng dẫn khách hàng thực hiện khảo sát..."><?= htmlspecialchars($survey['Description'] ?: '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div>
                    <label for="description_en" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Mô tả khảo sát (Tiếng Anh - English Description)
                    </label>
                    <textarea id="description_en" name="description_en" rows="4"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Enter opening message in English..."><?= htmlspecialchars($survey['Description_EN'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Start Date -->
                <div>
                    <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Ngày bắt đầu <span class="text-red-500">*</span>
                    </label>
                    <input id="start_date" name="start_date" type="date" required
                        value="<?= date('Y-m-d', strtotime($survey['StartDate'])) ?>"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                </div>

                <!-- End Date -->
                <div>
                    <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Ngày kết thúc <span class="text-red-500">*</span>
                    </label>
                    <input id="end_date" name="end_date" type="date" required
                        value="<?= date('Y-m-d', strtotime($survey['EndDate'])) ?>"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Branch (For Admin) -->
                <div>
                    <label for="branch_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Phạm vi áp dụng
                    </label>
                    <?php if ($_SESSION['user_role'] === 'SuperAdmin'): ?>
                        <select id="branch_id" name="branch_id"
                            class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                            <option value="">Dùng chung toàn hệ thống (Global)</option>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?= $branch['BranchID'] ?>" <?= $survey['BranchID'] == $branch['BranchID'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="text" readonly disabled
                            value="<?= htmlspecialchars($_SESSION['branch_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            class="block w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-sm cursor-not-allowed">
                    <?php endif; ?>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Trạng thái hoạt động
                    </label>
                    <select id="status" name="status"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                        <option value="0" <?= $survey['Status'] === 0 ? 'selected' : '' ?>>Bản nháp (Draft)</option>
                        <option value="1" <?= $survey['Status'] === 1 ? 'selected' : '' ?>>Đang hoạt động (Open)</option>
                        <option value="2" <?= $survey['Status'] === 2 ? 'selected' : '' ?>>Tạm đóng (Closed)</option>
                    </select>
                </div>
            </div>

            <!-- Cấu hình Giao diện & Thương hiệu (Branding) -->
            <div class="border-t border-slate-100 pt-6 space-y-4">
                <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="palette" class="w-4.5 h-4.5 text-indigo-500"></i>
                    <span>Tùy biến Thương hiệu & Giao diện</span>
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Theme Color -->
                    <div>
                        <label for="theme_color" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Màu sắc chủ đạo (Theme Color)
                        </label>
                        <?php $tc = $survey['ThemeColor'] ?? 'blue'; ?>
                        <select id="theme_color" name="theme_color"
                            class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                            <option value="blue" <?= $tc === 'blue' ? 'selected' : '' ?>>Xanh dương (Blue)</option>
                            <option value="emerald" <?= $tc === 'emerald' ? 'selected' : '' ?>>Xanh lục (Emerald)</option>
                            <option value="indigo" <?= $tc === 'indigo' ? 'selected' : '' ?>>Tím xanh (Indigo)</option>
                            <option value="purple" <?= $tc === 'purple' ? 'selected' : '' ?>>Tím (Purple)</option>
                            <option value="rose" <?= $tc === 'rose' ? 'selected' : '' ?>>Hồng/Đỏ (Rose)</option>
                        </select>
                    </div>

                    <!-- Banner Logo URL -->
                    <div>
                        <label for="banner_logo" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            URL ảnh Logo Banner (Tùy chọn)
                        </label>
                        <input id="banner_logo" name="banner_logo" type="text"
                            value="<?= htmlspecialchars($survey['BannerLogo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                            placeholder="https://example.com/logo.png">
                    </div>
                </div>

                <!-- Custom Thank You Message -->
                <div>
                    <label for="thank_you_message" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Thông điệp cảm ơn tùy biến (Sau khi hoàn thành khảo sát)
                    </label>
                    <textarea id="thank_you_message" name="thank_you_message" rows="2"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                        placeholder="Cảm ơn Quý khách đã phản hồi ý kiến chất lượng phục vụ..."><?= htmlspecialchars($survey['ThankYouMessage'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-50">
                <a href="index.php?controller=survey&action=index" class="px-5 py-2.5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm font-medium transition-all">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-medium shadow-md shadow-blue-500/10 transition-all flex items-center space-x-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Cập nhật khảo sát</span>
                </button>
            </div>
        </form>
    </div>
</div>
