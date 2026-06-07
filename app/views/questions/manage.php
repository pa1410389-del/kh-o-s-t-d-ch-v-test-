<div class="space-y-6">
    <!-- Breadcrumbs -->
    <div class="mb-4">
        <a href="index.php?controller=survey&action=index" class="inline-flex items-center space-x-1.5 text-xs text-slate-400 hover:text-slate-600 font-medium transition-all">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Quay lại danh sách khảo sát</span>
        </a>
    </div>

    <!-- Survey info panel -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="space-y-1">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                Chiến dịch khảo sát
            </span>
            <h2 class="text-xl font-bold text-slate-900"><?= htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-xs text-slate-500"><?= htmlspecialchars($survey['Description'] ?: 'Không có mô tả chi tiết', ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="text-xs text-slate-400">
                Trạng thái: 
                <?php if ($survey['Status'] === 0): ?>
                    <span class="font-bold text-slate-500">Draft</span>
                <?php elseif ($survey['Status'] === 1): ?>
                    <span class="font-bold text-emerald-500">Open</span>
                <?php elseif ($survey['Status'] === 2): ?>
                    <span class="font-bold text-red-500">Closed</span>
                <?php endif; ?>
            </div>
            <a href="index.php?controller=survey&action=qrcode&id=<?= $survey['SurveyID'] ?>" class="px-4 py-2 border border-slate-200 hover:border-blue-200 text-slate-600 hover:text-blue-600 font-semibold rounded-xl text-xs flex items-center gap-1.5 transition-all">
                <i data-lucide="qr-code" class="w-4 h-4"></i>
                <span>Xem QR Code</span>
            </a>
        </div>
    </div>

    <!-- Feedback messages -->
    <?php if (!empty($success)): ?>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800 flex items-start space-x-3 text-sm">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-500 mt-0.5"></i>
            <span><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 flex items-start space-x-3 text-sm">
            <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 text-red-500 mt-0.5"></i>
            <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <!-- Two columns layout: Question List vs Add/Edit Form -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Question List (2/3 width) -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i data-lucide="list-ordered" class="w-5 h-5 text-blue-500"></i>
                    <span>Cấu trúc câu hỏi hiện tại (<?= count($questions) ?> câu)</span>
                </h3>

                <?php if (empty($questions)): ?>
                    <div class="py-12 text-center text-slate-400">
                        <i data-lucide="help-circle" class="w-12 h-12 mx-auto mb-3 text-slate-200"></i>
                        <p class="font-medium text-slate-500">Chưa có câu hỏi nào trong đợt khảo sát này!</p>
                        <p class="text-xs text-slate-400 mt-1">Hãy thiết lập câu hỏi đầu tiên ở cột bên phải.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($questions as $q): ?>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 hover:border-slate-200 transition-all flex items-start gap-4">
                                <!-- Question number circle -->
                                <div class="w-8 h-8 rounded-lg bg-blue-600/10 border border-blue-500/20 text-blue-600 font-bold flex items-center justify-center flex-shrink-0 text-sm">
                                    <?= htmlspecialchars($q['SortOrder'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                
                                <!-- Question details -->
                                <div class="flex-1 space-y-2 min-w-0">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-semibold text-slate-900 text-sm">
                                                <?= htmlspecialchars($q['QuestionText'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                            <?php if ($q['QuestionType'] === 'SingleChoice'): ?>
                                                <span class="px-2 py-0.5 text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100 rounded-md">Trắc nghiệm (1 đáp án)</span>
                                            <?php elseif ($q['QuestionType'] === 'MultipleChoice'): ?>
                                                <span class="px-2 py-0.5 text-[10px] font-semibold bg-purple-50 text-purple-700 border border-purple-100 rounded-md">Trắc nghiệm (Nhiều đáp án)</span>
                                            <?php elseif ($q['QuestionType'] === 'Rating'): ?>
                                                <span class="px-2 py-0.5 text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-100 rounded-md">Đánh giá sao</span>
                                            <?php else: ?>
                                                <span class="px-2 py-0.5 text-[10px] font-semibold bg-teal-50 text-teal-700 border border-teal-100 rounded-md">Tự luận</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($q['QuestionText_EN'])): ?>
                                            <span class="text-xs text-slate-400 italic block">
                                                EN: <?= htmlspecialchars($q['QuestionText_EN'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- If Single Choice, show options inline -->
                                    <?php if (($q['QuestionType'] === 'SingleChoice' || $q['QuestionType'] === 'MultipleChoice') && !empty($q['options'])): ?>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1.5">
                                            <?php foreach ($q['options'] as $opt): ?>
                                                <div class="flex flex-col text-xs text-slate-500 bg-white border border-slate-100 rounded-lg px-3 py-1.5 shadow-sm">
                                                    <div class="flex items-center space-x-2">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                        <span class="font-medium"><?= htmlspecialchars($opt['OptionText'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    </div>
                                                    <?php if (!empty($opt['OptionText_EN'])): ?>
                                                        <span class="text-[10px] text-slate-400 pl-3.5 italic">EN: <?= htmlspecialchars($opt['OptionText_EN'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php elseif ($q['QuestionType'] === 'Rating'): ?>
                                        <div class="flex items-center space-x-1 text-amber-400 pt-1">
                                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                                            <span class="text-[10px] text-slate-400 font-medium pl-1">(Thang điểm 1 - 5)</span>
                                        </div>
                                    <?php elseif ($q['QuestionType'] === 'Text'): ?>
                                        <div class="w-full max-w-md bg-white border border-slate-100 rounded-lg px-3 py-2 text-slate-400 text-xs mt-1 italic">
                                            Khách hàng tự nhập văn bản đóng góp tự do...
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center space-x-1.5 flex-shrink-0">
                                    <button onclick="editQuestion(<?= htmlspecialchars(json_encode($q), ENT_QUOTES, 'UTF-8') ?>)" 
                                            class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all"
                                            title="Sửa câu hỏi">
                                        <i data-lucide="edit" class="w-4 h-4"></i>
                                    </button>
                                    <a href="index.php?controller=question&action=delete&id=<?= $q['QuestionID'] ?>" 
                                       class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa câu hỏi này?')"
                                       title="Xóa câu hỏi">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right: Add/Edit Question Form (1/3 width) -->
        <div class="space-y-6">
            
            <!-- Dynamic Form Title and Container -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm sticky top-20">
                <div class="flex items-center space-x-2 mb-4">
                    <div id="form-icon-container" class="p-1.5 bg-blue-50 rounded-lg text-blue-600">
                        <i id="form-icon" data-lucide="plus-circle" class="w-5 h-5"></i>
                    </div>
                    <h3 id="form-title" class="text-base font-bold text-slate-800">Thêm câu hỏi mới</h3>
                </div>

                <form id="question-form" action="index.php?controller=question&action=store" method="POST" class="space-y-4">
                    <!-- Survey ID Hidden -->
                    <input type="hidden" name="survey_id" value="<?= $survey['SurveyID'] ?>">
                    
                    <!-- Question ID Hidden (Used for Edit only) -->
                    <input type="hidden" id="question-id" name="id" value="">

                    <!-- Question Text -->
                    <div class="space-y-3">
                        <div>
                            <label for="question_text" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nội dung câu hỏi <span class="text-red-500">*</span>
                            </label>
                            <input id="question_text" name="question_text" type="text" required
                                class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-xs"
                                placeholder="Ví dụ: Thái độ phục vụ của nhân viên thế nào?">
                        </div>
                        <div>
                            <label for="question_text_en" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nội dung câu hỏi (Tiếng Anh)
                            </label>
                            <input id="question_text_en" name="question_text_en" type="text"
                                class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-xs"
                                placeholder="Example: How was the staff's service attitude?">
                        </div>
                    </div>

                    <!-- Question Type -->
                    <div>
                        <label for="question_type" class="block text-xs font-semibold text-slate-700 mb-1">
                            Loại câu hỏi
                        </label>
                        <select id="question_type" name="question_type" onchange="toggleOptionsField()"
                            class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-xs">
                            <option value="Rating" selected>Đánh giá sao (Rating 1-5)</option>
                            <option value="SingleChoice">Trắc nghiệm (1 lựa chọn - Single Choice)</option>
                            <option value="MultipleChoice">Trắc nghiệm (Nhiều lựa chọn - Multiple Choice)</option>
                            <option value="Text">Tự luận tự do (Free Text)</option>
                        </select>
                    </div>

                    <!-- Single/Multiple Choice Options Input Area -->
                    <div id="options-field-container" class="hidden space-y-3">
                        <div>
                            <label for="options" class="block text-xs font-semibold text-slate-700 mb-1">
                                Các tùy chọn câu trả lời <span class="text-red-500">*</span>
                            </label>
                            <textarea id="options" name="options" rows="3"
                                class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-xs"
                                placeholder="Nhập mỗi tùy chọn trên 1 dòng. Ví dụ:&#10;Rất hài lòng&#10;Hài lòng&#10;Bình thường&#10;Không hài lòng"></textarea>
                            <span class="text-[10px] text-slate-400 mt-1 block">Mỗi dòng tương ứng với một phương án trả lời.</span>
                        </div>
                        <div>
                            <label for="options_en" class="block text-xs font-semibold text-slate-700 mb-1">
                                Các tùy chọn câu trả lời (Tiếng Anh)
                            </label>
                            <textarea id="options_en" name="options_en" rows="3"
                                class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-xs"
                                placeholder="Nhập mỗi tùy chọn tiếng Anh trên 1 dòng. Ví dụ:&#10;Very satisfied&#10;Satisfied&#10;Normal&#10;Unsatisfied"></textarea>
                            <span class="text-[10px] text-slate-400 mt-1 block">Nhập theo đúng thứ tự các dòng của tùy chọn tiếng Việt tương ứng (không bắt buộc).</span>
                        </div>
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label for="sort_order" class="block text-xs font-semibold text-slate-700 mb-1">
                            Thứ tự sắp xếp
                        </label>
                        <input id="sort_order" name="sort_order" type="number" min="0" required
                            value="<?= count($questions) + 1 ?>"
                            class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-xs">
                    </div>

                    <!-- Submit & Cancel buttons -->
                    <div class="flex items-center space-x-2 pt-2">
                        <button type="button" id="cancel-edit-btn" onclick="resetForm()" class="hidden w-1/2 text-center py-2 px-3 border border-slate-200 text-slate-600 rounded-lg hover:bg-slate-50 text-xs font-medium transition-all">
                            Hủy bỏ
                        </button>
                        <button type="submit" id="submit-btn" class="w-full py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium shadow-md shadow-blue-500/10 transition-all flex items-center justify-center space-x-1">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span id="submit-text">Lưu câu hỏi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
    // Show/hide options field based on selection
    function toggleOptionsField() {
        const typeSelect = document.getElementById('question_type');
        const container = document.getElementById('options-field-container');
        const optionsTextArea = document.getElementById('options');

        if (typeSelect.value === 'SingleChoice' || typeSelect.value === 'MultipleChoice') {
            container.classList.remove('hidden');
            optionsTextArea.setAttribute('required', 'required');
        } else {
            container.classList.add('hidden');
            optionsTextArea.removeAttribute('required');
        }
    }

    // Switch form to EDIT mode
    function editQuestion(q) {
        // Change title & icon
        document.getElementById('form-title').innerText = 'Chỉnh sửa câu hỏi';
        document.getElementById('submit-text').innerText = 'Cập nhật câu hỏi';
        document.getElementById('question-form').action = 'index.php?controller=question&action=update';
        
        // Show Cancel button and adjust widths
        const cancelBtn = document.getElementById('cancel-edit-btn');
        cancelBtn.classList.remove('hidden');
        document.getElementById('submit-btn').classList.remove('w-full');
        document.getElementById('submit-btn').classList.add('w-1/2');

        // Populate fields
        document.getElementById('question-id').value = q.QuestionID;
        document.getElementById('question_text').value = q.QuestionText;
        document.getElementById('question_text_en').value = q.QuestionText_EN || '';
        document.getElementById('question_type').value = q.QuestionType;
        document.getElementById('sort_order').value = q.SortOrder;

        // Populate Options if SingleChoice or MultipleChoice
        const optionsTextArea = document.getElementById('options');
        const optionsEnTextArea = document.getElementById('options_en');
        if ((q.QuestionType === 'SingleChoice' || q.QuestionType === 'MultipleChoice') && q.options) {
            const optionStrings = q.options.map(opt => opt.OptionText);
            optionsTextArea.value = optionStrings.join('\n');
            const optionEnStrings = q.options.map(opt => opt.OptionText_EN || '');
            optionsEnTextArea.value = optionEnStrings.join('\n');
        } else {
            optionsTextArea.value = '';
            optionsEnTextArea.value = '';
        }

        // Toggle visibility
        toggleOptionsField();
        
        // Refresh icons
        document.getElementById('form-icon-container').className = "p-1.5 bg-amber-50 rounded-lg text-amber-600";
        document.getElementById('form-icon').setAttribute('data-lucide', 'edit-3');
        lucide.createIcons();

        // Scroll to form on small screens
        document.getElementById('question-form').scrollIntoView({ behavior: 'smooth' });
    }

    // Reset form back to ADD mode
    function resetForm() {
        // Change title & icon
        document.getElementById('form-title').innerText = 'Thêm câu hỏi mới';
        document.getElementById('submit-text').innerText = 'Lưu câu hỏi';
        document.getElementById('question-form').action = 'index.php?controller=question&action=store';
        
        // Hide Cancel button and reset widths
        const cancelBtn = document.getElementById('cancel-edit-btn');
        cancelBtn.classList.add('hidden');
        document.getElementById('submit-btn').classList.remove('w-1/2');
        document.getElementById('submit-btn').classList.add('w-full');

        // Reset inputs
        document.getElementById('question-id').value = '';
        document.getElementById('question_text').value = '';
        document.getElementById('question_text_en').value = '';
        document.getElementById('question_type').value = 'Rating';
        document.getElementById('options').value = '';
        document.getElementById('options_en').value = '';
        document.getElementById('sort_order').value = <?= count($questions) + 1 ?>;

        // Toggle visibility
        toggleOptionsField();

        // Refresh icons
        document.getElementById('form-icon-container').className = "p-1.5 bg-blue-50 rounded-lg text-blue-600";
        document.getElementById('form-icon').setAttribute('data-lucide', 'plus-circle');
        lucide.createIcons();
    }
</script>
