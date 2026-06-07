<!-- app/views/settings/index.php -->
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Header Page -->
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-2.5 bg-blue-100 rounded-xl text-blue-600 shadow-md shadow-blue-100/30">
            <i data-lucide="settings" class="w-6 h-6"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Cấu hình hệ thống</h2>
            <p class="text-xs text-slate-500">Quản lý tham số toàn hệ thống, cấu hình cơ chế chống trùng phản hồi</p>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if (!empty($success)): ?>
        <div class="flex items-center space-x-3 p-4 bg-emerald-50 border border-emerald-200/50 text-emerald-800 rounded-2xl shadow-sm transition-all duration-300 animate-fade-in">
            <div class="p-1 bg-emerald-100 rounded-lg text-emerald-600">
                <i data-lucide="check" class="w-5 h-5"></i>
            </div>
            <span class="text-sm font-medium"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="flex items-center space-x-3 p-4 bg-red-50 border border-red-200/50 text-red-800 rounded-2xl shadow-sm transition-all duration-300 animate-fade-in">
            <div class="p-1 bg-red-100 rounded-lg text-red-600">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
            <span class="text-sm font-medium"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <!-- Main Form Card -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
        <div class="p-6 md:p-8 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-base font-bold text-slate-800">Thông tin & Quy tắc hoạt động</h3>
            <p class="text-xs text-slate-400 mt-1">Thiết lập thông tin thương hiệu và giới hạn chống spam cho các cuộc khảo sát công khai.</p>
        </div>

        <form action="index.php?controller=setting&action=update" method="POST" class="p-6 md:p-8 space-y-8">
            <!-- Grid for inputs -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- System Name -->
                <div class="space-y-2">
                    <label for="system_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        Tên hệ thống <span class="text-red-500">*</span>
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="terminal" class="w-4 h-4"></i>
                        </div>
                        <input type="text" name="system_name" id="system_name" required
                               value="<?= htmlspecialchars($systemName, ENT_QUOTES, 'UTF-8') ?>"
                               class="block w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm placeholder-slate-400 text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500 focus:bg-white transition-all duration-200"
                               placeholder="Ví dụ: Hệ thống Khảo sát ý kiến">
                    </div>
                </div>

                <!-- Company Name -->
                <div class="space-y-2">
                    <label for="company_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        Tên doanh nghiệp <span class="text-red-500">*</span>
                    </label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="building" class="w-4 h-4"></i>
                        </div>
                        <input type="text" name="company_name" id="company_name" required
                               value="<?= htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8') ?>"
                               class="block w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm placeholder-slate-400 text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500 focus:bg-white transition-all duration-200"
                               placeholder="Ví dụ: Tập đoàn X">
                    </div>
                </div>
            </div>

            <!-- Anti-Spam Control (Allow Duplicate Response) -->
            <div class="space-y-3">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    Quy tắc chống gửi phản hồi trùng lặp (Anti-Spam)
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Option 1: Block Duplicate (ALLOW_DUPLICATE_RESPONSE = 0) -->
                    <label for="spam_block" class="group relative flex border rounded-2xl p-4 cursor-pointer focus:outline-none bg-white hover:border-blue-200 transition-all duration-300 select-none border-slate-200">
                        <input type="radio" name="allow_duplicate_response" id="spam_block" value="0" class="sr-only" <?= $allowDuplicate === '0' ? 'checked' : '' ?>>
                        <div class="flex items-start w-full">
                            <div class="flex items-center h-5">
                                <span class="radio-custom w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center mr-3 flex-shrink-0 group-hover:border-blue-400">
                                    <span class="radio-inner w-2.5 h-2.5 rounded-full bg-blue-600 scale-0 transition-transform duration-200"></span>
                                </span>
                            </div>
                            <div class="flex flex-col">
                                <span class="block text-sm font-bold text-slate-800 transition-colors group-hover:text-blue-600">Chặn gửi trùng lặp (Khuyên dùng)</span>
                                <span class="block text-xs text-slate-400 mt-1">Hệ thống sẽ đối chiếu địa chỉ IP và cookie trình duyệt để ngăn chặn khách hàng gửi nhiều phản hồi cho cùng một khảo sát tại một chi nhánh.</span>
                            </div>
                        </div>
                    </label>

                    <!-- Option 2: Allow Duplicate (ALLOW_DUPLICATE_RESPONSE = 1) -->
                    <label for="spam_allow" class="group relative flex border rounded-2xl p-4 cursor-pointer focus:outline-none bg-white hover:border-blue-200 transition-all duration-300 select-none border-slate-200">
                        <input type="radio" name="allow_duplicate_response" id="spam_allow" value="1" class="sr-only" <?= $allowDuplicate === '1' ? 'checked' : '' ?>>
                        <div class="flex items-start w-full">
                            <div class="flex items-center h-5">
                                <span class="radio-custom w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center mr-3 flex-shrink-0 group-hover:border-blue-400">
                                    <span class="radio-inner w-2.5 h-2.5 rounded-full bg-blue-600 scale-0 transition-transform duration-200"></span>
                                </span>
                            </div>
                            <div class="flex flex-col">
                                <span class="block text-sm font-bold text-slate-800 transition-colors group-hover:text-blue-600">Cho phép gửi tự do</span>
                                <span class="block text-xs text-slate-400 mt-1">Khách hàng có thể thực hiện khảo sát nhiều lần liên tiếp trên cùng một thiết bị. Phù hợp cho mục đích chạy thử hoặc máy tính bảng khảo sát đặt cố định.</span>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Cấu hình Cảnh báo & Giải quyết phản hồi tiêu cực -->
            <div class="border-t border-slate-100 pt-6 space-y-4">
                <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="bell-ring" class="w-4.5 h-4.5 text-rose-500"></i>
                    <span>Cảnh báo & Xử lý phản hồi tiêu cực</span>
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Alert ON/OFF -->
                    <div class="space-y-2">
                        <label for="alert_on_negative" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Gửi email cảnh báo
                        </label>
                        <select name="alert_on_negative" id="alert_on_negative" 
                                class="block w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500 focus:bg-white transition-all duration-200">
                            <option value="1" <?= $alertOnNeg === '1' ? 'selected' : '' ?>>Kích hoạt (Gửi cảnh báo)</option>
                            <option value="0" <?= $alertOnNeg === '0' ? 'selected' : '' ?>>Vô hiệu hóa (Tắt cảnh báo)</option>
                        </select>
                    </div>

                    <!-- Negative Threshold -->
                    <div class="space-y-2">
                        <label for="negative_threshold" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Ngưỡng đánh giá tiêu cực
                        </label>
                        <select name="negative_threshold" id="negative_threshold"
                                class="block w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500 focus:bg-white transition-all duration-200">
                            <option value="1" <?= $negThreshold === '1' ? 'selected' : '' ?>>1 Sao trở xuống</option>
                            <option value="2" <?= $negThreshold === '2' ? 'selected' : '' ?>>2 Sao trở xuống</option>
                            <option value="3" <?= $negThreshold === '3' ? 'selected' : '' ?>>3 Sao trở xuống</option>
                        </select>
                    </div>

                    <!-- Email Recipient -->
                    <div class="space-y-2">
                        <label for="alert_email_recipient" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            Email nhận cảnh báo
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input type="email" name="alert_email_recipient" id="alert_email_recipient" required
                                   value="<?= htmlspecialchars($alertEmail, ENT_QUOTES, 'UTF-8') ?>"
                                   class="block w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm placeholder-slate-400 text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500 focus:bg-white transition-all duration-200"
                                   placeholder="mail@doanhnghiep.com">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button Section -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-4">
                <button type="submit" class="inline-flex items-center px-6 py-3 rounded-xl bg-blue-600 text-white font-semibold text-sm shadow-lg shadow-blue-600/20 hover:bg-blue-700 hover:shadow-blue-700/30 active:scale-95 transition-all duration-150 cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Lưu cấu hình
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Styling custom radio selection */
    input[type="radio"]:checked + div .radio-custom {
        border-color: #2563eb;
    }
    input[type="radio"]:checked + div .radio-custom .radio-inner {
        transform: scale(1);
    }
    input[type="radio"]:checked + div .block {
        color: #2563eb;
    }
    label:has(input[type="radio"]:checked) {
        border-color: #2563eb;
        background-color: #f8fafc;
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
    }
</style>
