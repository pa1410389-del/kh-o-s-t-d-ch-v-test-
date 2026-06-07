<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Page -->
    <div class="flex items-center space-x-3 mb-6">
        <div class="p-2 bg-blue-100 rounded-xl text-blue-600">
            <i data-lucide="file-text" class="w-6 h-6"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Báo cáo & Thống kê dữ liệu</h2>
            <p class="text-xs text-slate-500">Kết xuất báo cáo Excel chi tiết hoặc báo cáo PDF phân tích chất lượng phục vụ</p>
        </div>
    </div>

    <!-- Configuration Card -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 md:p-8 shadow-sm space-y-6">
        <h3 class="text-sm font-bold text-slate-800 border-b border-slate-50 pb-2 flex items-center gap-2">
            <i data-lucide="sliders-horizontal" class="w-4 h-4 text-blue-500"></i>
            <span>Cấu hình tham số xuất báo cáo</span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Select Survey Campaign -->
            <div>
                <label for="select_survey" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Chọn chiến dịch khảo sát <span class="text-red-500">*</span>
                </label>
                <select id="select_survey" onchange="updateExportLinks()"
                    class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-xs">
                    <?php if (empty($surveys)): ?>
                        <option value="">(Không có khảo sát nào hoạt động)</option>
                    <?php else: ?>
                        <?php foreach ($surveys as $s): ?>
                            <option value="<?= $s['SurveyID'] ?>"><?= htmlspecialchars($s['Title'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Select Branch Scope (For Admin) -->
            <div>
                <label for="select_branch" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Phạm vi chi nhánh
                </label>
                <?php if ($_SESSION['user_role'] === 'SuperAdmin'): ?>
                    <select id="select_branch" onchange="updateExportLinks()"
                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-xs">
                        <option value="">Tất cả chi nhánh (Toàn hệ thống)</option>
                        <?php foreach ($branches as $b): ?>
                            <option value="<?= $b['BranchID'] ?>"><?= htmlspecialchars($b['BranchName'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <input type="text" readonly disabled
                        value="<?= htmlspecialchars($_SESSION['branch_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="block w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 text-xs cursor-not-allowed">
                    <input type="hidden" id="select_branch" value="<?= $_SESSION['branch_id'] ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Export Actions Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Excel Export Card -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between items-start space-y-4">
            <div class="space-y-2">
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-2xl w-fit">
                    <i data-lucide="file-spreadsheet" class="w-8 h-8"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm">Xuất bảng tính Excel</h4>
                <p class="text-xs text-slate-400 leading-relaxed">Tải xuống file Excel chứa toàn bộ thông tin chi tiết từng lượt phản hồi của khách hàng (Mã phản hồi, Chi nhánh, Thời gian gửi, IP và câu trả lời chi tiết tương ứng).</p>
            </div>
            
            <a id="btn_export_excel" href="#" 
               class="w-full flex items-center justify-center gap-1.5 py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-emerald-500/10 transition-all cursor-pointer">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Tải báo cáo Excel (.xlsx)</span>
            </a>
        </div>

        <!-- PDF Export Card -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between items-start space-y-4">
            <div class="space-y-2">
                <div class="p-3 bg-rose-50 text-rose-600 rounded-2xl w-fit">
                    <i data-lucide="file-text" class="w-8 h-8"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm">Xuất báo cáo phân tích PDF</h4>
                <p class="text-xs text-slate-400 leading-relaxed">Tải xuống tài liệu PDF phân tích tổng hợp kết quả (Điểm sao trung bình, Tỷ lệ bình chọn trắc nghiệm chi tiết, Tổng hợp một số ý kiến đóng góp tự luận mới nhất).</p>
            </div>
            
            <a id="btn_export_pdf" href="#" 
               class="w-full flex items-center justify-center gap-1.5 py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-rose-500/10 transition-all cursor-pointer">
                <i data-lucide="file-down" class="w-4 h-4"></i>
                <span>Tải báo cáo phân tích (.pdf)</span>
            </a>
        </div>

        <!-- Online Statistics Card -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between items-start space-y-4">
            <div class="space-y-2">
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-2xl w-fit">
                    <i data-lucide="bar-chart-3" class="w-8 h-8"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm">Xem thống kê trực tuyến</h4>
                <p class="text-xs text-slate-400 leading-relaxed">Xem trực quan tỷ lệ mức độ hài lòng, điểm trung bình và phân bố sao, tỉ lệ bình chọn trắc nghiệm chi tiết và các ý kiến đóng góp tự luận ngay trên trình duyệt.</p>
            </div>
            
            <a id="btn_view_stats" href="#" 
               class="w-full flex items-center justify-center gap-1.5 py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-indigo-500/10 transition-all cursor-pointer">
                <i data-lucide="eye" class="w-4 h-4"></i>
                <span>Xem thống kê trực tuyến</span>
            </a>
        </div>

    </div>
</div>

<script>
    // Update href of export buttons based on selections
    function updateExportLinks() {
        const surveySelect = document.getElementById('select_survey');
        const branchSelect = document.getElementById('select_branch');
        
        const surveyId = surveySelect.value;
        const branchId = branchSelect ? branchSelect.value : '';

        const excelBtn = document.getElementById('btn_export_excel');
        const pdfBtn = document.getElementById('btn_export_pdf');
        const statsBtn = document.getElementById('btn_view_stats');

        if (!surveyId) {
            excelBtn.href = '#';
            pdfBtn.href = '#';
            statsBtn.href = '#';
            excelBtn.classList.add('opacity-50', 'pointer-events-none');
            pdfBtn.classList.add('opacity-50', 'pointer-events-none');
            statsBtn.classList.add('opacity-50', 'pointer-events-none');
            return;
        }

        excelBtn.classList.remove('opacity-50', 'pointer-events-none');
        pdfBtn.classList.remove('opacity-50', 'pointer-events-none');
        statsBtn.classList.remove('opacity-50', 'pointer-events-none');

        // Set href
        excelBtn.href = 'index.php?controller=report&action=excel&survey_id=' + surveyId + '&branch_id=' + branchId;
        pdfBtn.href = 'index.php?controller=report&action=pdf&survey_id=' + surveyId + '&branch_id=' + branchId;
        statsBtn.href = 'index.php?controller=report&action=detail&survey_id=' + surveyId + '&branch_id=' + branchId;
    }

    // Run on load
    window.onload = function() {
        updateExportLinks();
        lucide.createIcons();
    };
</script>
