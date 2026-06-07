<!-- app/views/resolutions/edit.php -->
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumbs -->
    <div class="mb-4">
        <a href="index.php?controller=resolution&action=index" class="inline-flex items-center space-x-1.5 text-xs text-slate-400 hover:text-slate-600 font-medium transition-all">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Quay lại danh sách khiếu nại</span>
        </a>
    </div>

    <!-- Layout Columns: Left (Feedback content) vs Right (Resolution Form) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Details & Survey Answers (2/3 width) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Ticket Info Header -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                    <div class="space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mã sự vụ</span>
                        <h3 class="text-base font-bold text-slate-800">#TKT-<?= $ticket['ResolutionID'] ?></h3>
                    </div>
                    <div>
                        <?php if ($ticket['Status'] === 'Pending'): ?>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                Chưa xử lý
                            </span>
                        <?php elseif ($ticket['Status'] === 'InProgress'): ?>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Đang xử lý
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                Đã khắc phục
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="block text-slate-400 font-semibold uppercase tracking-wider text-[9px]">Chiến dịch</span>
                        <span class="block text-slate-700 font-bold mt-0.5"><?= htmlspecialchars($ticket['SurveyTitle'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div>
                        <span class="block text-slate-400 font-semibold uppercase tracking-wider text-[9px]">Chi nhánh phát sinh</span>
                        <span class="block text-slate-700 font-bold mt-0.5"><?= htmlspecialchars($ticket['BranchName'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="mt-2">
                        <span class="block text-slate-400 font-semibold uppercase tracking-wider text-[9px]">Thời gian gửi</span>
                        <span class="block text-slate-600 mt-0.5"><?= date('d/m/Y H:i:s', strtotime($ticket['SubmittedAt'])) ?></span>
                    </div>
                    <div class="mt-2">
                        <span class="block text-slate-400 font-semibold uppercase tracking-wider text-[9px]">Thiết bị (IP Address)</span>
                        <span class="block text-slate-600 mt-0.5"><?= htmlspecialchars($ticket['IPAddress'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
            </div>

            <!-- Customer Answers -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
                <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="help-circle" class="w-4.5 h-4.5 text-blue-500"></i>
                    <span>Ý kiến chi tiết từ khách hàng</span>
                </h4>

                <div class="space-y-4 divide-y divide-slate-100">
                    <?php 
                    $idx = 1; 
                    foreach ($answers as $ans): 
                    ?>
                        <div class="pt-4 first:pt-0 space-y-2">
                            <div class="flex items-start gap-2">
                                <span class="w-4 h-4 rounded bg-slate-100 text-slate-600 font-bold flex items-center justify-center flex-shrink-0 text-[10px] mt-0.5">
                                    <?= $idx++ ?>
                                </span>
                                <span class="text-xs font-semibold text-slate-700 leading-relaxed"><?= htmlspecialchars($ans['QuestionText'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>

                            <div class="pl-6">
                                <?php if ($ans['QuestionType'] === 'Rating'): ?>
                                    <!-- Stars Display -->
                                    <div class="flex items-center space-x-2">
                                        <div class="flex text-amber-400">
                                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                                <i data-lucide="star" class="w-4 h-4 <?= $s <= $ans['RatingValue'] ? 'fill-current' : 'text-slate-200' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="text-xs text-slate-400 font-bold">(<?= $ans['RatingValue'] ?> Sao)</span>
                                    </div>

                                <?php elseif ($ans['QuestionType'] === 'SingleChoice' || $ans['QuestionType'] === 'MultipleChoice'): ?>
                                    <!-- Option Choice -->
                                    <span class="inline-flex items-center px-3 py-1 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700">
                                        <?= htmlspecialchars($ans['OptionText'] ?: '--', ENT_QUOTES, 'UTF-8') ?>
                                    </span>

                                <?php elseif ($ans['QuestionType'] === 'Text'): ?>
                                    <!-- Text Comment -->
                                    <div class="space-y-2">
                                        <p class="text-xs text-slate-600 leading-relaxed font-medium bg-slate-50 border border-slate-100 rounded-xl p-3 italic">
                                            " <?= htmlspecialchars($ans['AnswerText'] ?: '--', ENT_QUOTES, 'UTF-8') ?> "
                                        </p>
                                        <div>
                                            <?php if (($ans['Sentiment'] ?? '') === 'Positive'): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">Sắc thái: Tích cực</span>
                                            <?php elseif (($ans['Sentiment'] ?? '') === 'Negative'): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-100">Sắc thái: Tiêu cực</span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-slate-50 text-slate-600 border border-slate-100">Sắc thái: Trung lập</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Resolution Actions Form (1/3 width) -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4 sticky top-6">
                <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 border-b border-slate-100 pb-3">
                    <i data-lucide="clipboard-edit" class="w-4.5 h-4.5 text-blue-500"></i>
                    <span>Cập nhật xử lý sự cố</span>
                </h4>

                <form action="index.php?controller=resolution&action=update" method="POST" class="space-y-4">
                    <input type="hidden" name="id" value="<?= $ticket['ResolutionID'] ?>">

                    <!-- Status Selection -->
                    <div class="space-y-1.5">
                        <label for="status" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Trạng thái giải quyết</label>
                        <select name="status" id="status" class="block w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-700 bg-slate-50/20 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                            <option value="Pending" <?= $ticket['Status'] === 'Pending' ? 'selected' : '' ?>>Chưa xử lý (Pending)</option>
                            <option value="InProgress" <?= $ticket['Status'] === 'InProgress' ? 'selected' : '' ?>>Đang giải quyết (InProgress)</option>
                            <option value="Resolved" <?= $ticket['Status'] === 'Resolved' ? 'selected' : '' ?>>Đã đóng / Khắc phục xong (Resolved)</option>
                        </select>
                    </div>

                    <!-- Notes/Action Taken -->
                    <div class="space-y-1.5">
                        <label for="notes" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Ghi chú khắc phục sự vụ</label>
                        <textarea name="notes" id="notes" rows="6" required
                                  class="block w-full px-3 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-700 placeholder-slate-400 bg-slate-50/20 focus:outline-none focus:border-blue-500 focus:bg-white transition-all"
                                  placeholder="Ví dụ: Đã liên hệ trực tiếp xin lỗi khách hàng và tặng mã giảm giá dịch vụ..."><?= htmlspecialchars($ticket['Notes'] ?: '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-xs shadow-lg shadow-blue-500/20 active:scale-95 transition-all cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4 mr-1.5"></i>
                        <span>Cập nhật tiến trình</span>
                    </button>
                </form>

                <?php if ($ticket['ResolvedBy']): ?>
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 text-xs space-y-2 mt-4 text-slate-500">
                        <div class="flex justify-between">
                            <span>Người cập nhật cuối:</span>
                            <strong class="text-slate-700"><?= htmlspecialchars($ticket['ResolvedByName'], ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                        <div class="flex justify-between">
                            <span>Thời gian xử lý:</span>
                            <span class="text-slate-600 font-medium"><?= date('d/m/Y H:i', strtotime($ticket['ResolvedAt'])) ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
