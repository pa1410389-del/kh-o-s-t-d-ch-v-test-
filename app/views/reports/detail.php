<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumbs -->
    <div class="flex items-center justify-between">
        <a href="index.php?controller=report&action=index" class="inline-flex items-center space-x-1.5 text-xs text-slate-400 hover:text-slate-600 font-medium transition-all">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Quay lại Báo cáo & Thống kê</span>
        </a>
        <div class="flex items-center space-x-2">
            <a href="index.php?controller=report&action=excel&survey_id=<?= $survey['SurveyID'] ?>&branch_id=<?= $branchId ?>" 
               class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-lg text-xs border border-emerald-100 transition-all">
                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                <span>Xuất Excel</span>
            </a>
            <a href="index.php?controller=report&action=pdf&survey_id=<?= $survey['SurveyID'] ?>&branch_id=<?= $branchId ?>" 
               class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold rounded-lg text-xs border border-rose-100 transition-all">
                <i data-lucide="file-down" class="w-3.5 h-3.5"></i>
                <span>Xuất PDF</span>
            </a>
        </div>
    </div>

    <!-- Survey Header Info Panel -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-wider">
                    Thống kê trực quan
                </span>
                <h2 class="text-xl font-bold text-slate-900"><?= htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="text-xs text-slate-500 max-w-2xl"><?= htmlspecialchars($survey['Description'] ?: 'Không có mô tả chi tiết', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 text-center min-w-[140px] flex-shrink-0">
                <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">Phản hồi</span>
                <span class="block text-2xl font-black text-blue-600 mt-1"><?= $totalResponses ?></span>
                <span class="block text-[10px] text-slate-400 mt-0.5">lượt đánh giá</span>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4 flex flex-wrap gap-y-2 gap-x-6 text-xs text-slate-500">
            <div class="flex items-center gap-1.5">
                <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i>
                <span>Thời hạn: <strong class="text-slate-700"><?= date('d/m/Y', strtotime($survey['StartDate'])) ?></strong> - <strong class="text-slate-700"><?= date('d/m/Y', strtotime($survey['EndDate'])) ?></strong></span>
            </div>
            <div class="flex items-center gap-1.5">
                <i data-lucide="store" class="w-4 h-4 text-slate-400"></i>
                <span>Phạm vi hiển thị: <strong class="text-blue-600"><?= htmlspecialchars($selectedBranchName, ENT_QUOTES, 'UTF-8') ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Questions Detailed Stats List -->
    <div class="space-y-6">
        <?php $qIndex = 1; ?>
        <?php foreach ($surveyStats as $qId => $data): ?>
            <?php 
            $q = $data['question'];
            $stats = $data['stats'];
            $type = $q['QuestionType'];
            ?>
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-4 hover:shadow-md/50 transition-all">
                <!-- Question Title Header -->
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start space-x-3 min-w-0">
                        <div class="w-7 h-7 rounded-lg bg-slate-50 border border-slate-200 text-slate-500 font-bold flex items-center justify-center flex-shrink-0 text-xs mt-0.5">
                            <?= $qIndex++ ?>
                        </div>
                        <div class="space-y-0.5 min-w-0">
                            <h3 class="font-bold text-slate-800 text-sm md:text-base break-words">
                                <?= htmlspecialchars($q['QuestionText'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>
                            <span class="text-[10px] text-slate-400 font-medium">Thứ tự ưu tiên: <?= $q['SortOrder'] ?></span>
                        </div>
                    </div>
                    
                    <!-- Question Type Badge -->
                    <div class="flex-shrink-0">
                        <?php if ($type === 'SingleChoice'): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Trắc nghiệm (1 đáp án)
                            </span>
                        <?php elseif ($type === 'MultipleChoice'): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-purple-50 text-purple-700 border border-purple-100">
                                Trắc nghiệm (Nhiều đáp án)
                            </span>
                        <?php elseif ($type === 'Rating'): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                Đánh giá sao
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-teal-50 text-teal-700 border border-teal-100">
                                Ý kiến tự luận
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Question Statistics Body Content -->
                <div class="pt-2">
                    <?php if ($type === 'Rating'): ?>
                        <!-- RATING TYPE STATS -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                            <!-- Left: Large Average and Stars -->
                            <div class="bg-slate-50 rounded-xl p-6 border border-slate-100/50 flex flex-col items-center justify-center text-center space-y-2 md:col-span-1 min-h-[160px]">
                                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Điểm trung bình</span>
                                <div class="text-3xl font-black text-amber-500 flex items-baseline gap-0.5">
                                    <span><?= number_format($stats['avg'], 1) ?></span>
                                    <span class="text-xs text-slate-400 font-normal">/ 5.0</span>
                                </div>
                                
                                <!-- Render Stars -->
                                <div class="flex items-center space-x-0.5 text-amber-400">
                                    <?php 
                                    $floorAvg = floor($stats['avg']);
                                    $hasHalf = ($stats['avg'] - $floorAvg) >= 0.5;
                                    for ($star = 1; $star <= 5; $star++) {
                                        if ($star <= $floorAvg) {
                                            echo '<i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>';
                                        } elseif ($star == $floorAvg + 1 && $hasHalf) {
                                            echo '<i data-lucide="star-half" class="w-4 h-4 fill-amber-400"></i>';
                                        } else {
                                            echo '<i data-lucide="star" class="w-4 h-4 text-slate-200"></i>';
                                        }
                                    }
                                    ?>
                                </div>
                                <span class="text-[10px] text-slate-400 font-medium">(<?= $stats['total'] ?> lượt đánh giá)</span>
                            </div>

                            <!-- Right: Star distribution bars -->
                            <div class="space-y-2.5 md:col-span-2">
                                <?php for ($star = 5; $star >= 1; $star--): ?>
                                    <?php 
                                    $count = $stats['distribution'][$star] ?? 0;
                                    $percent = $stats['total'] > 0 ? ($count / $stats['total']) * 100 : 0;
                                    ?>
                                    <div class="flex items-center space-x-3 text-xs">
                                        <!-- Star Label -->
                                        <div class="w-12 text-slate-500 font-bold flex items-center space-x-1 flex-shrink-0">
                                            <span><?= $star ?></span>
                                            <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                                        </div>
                                        
                                        <!-- Progress Bar Wrapper -->
                                        <div class="flex-1 bg-slate-50 border border-slate-100 rounded-full h-3 overflow-hidden">
                                            <div class="bg-gradient-to-r from-amber-400 to-amber-500 h-full rounded-full transition-all duration-500" 
                                                 style="width: <?= $percent ?>%"></div>
                                        </div>
                                        
                                        <!-- Vote Count and Percentage -->
                                        <div class="w-24 text-right text-slate-400 font-medium tabular-nums flex-shrink-0">
                                            <strong class="text-slate-700 font-bold"><?= $count ?></strong>
                                            <span>(<?= number_format($percent, 1) ?>%)</span>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                    <?php elseif ($type === 'SingleChoice' || $type === 'MultipleChoice'): ?>
                        <!-- SINGLE/MULTIPLE CHOICE TYPE STATS -->
                        <?php 
                        $totalVotes = array_sum(array_column($stats, 'VoteCount')); 
                        // Đối với chọn nhiều, tỉ lệ phần trăm tính theo tổng số lượt phản hồi để ra tỉ lệ khách chọn
                        $denom = ($type === 'MultipleChoice' && $totalResponses > 0) ? $totalResponses : $totalVotes;
                        ?>
                        <?php if ($totalVotes === 0): ?>
                            <div class="py-6 text-center text-slate-400 text-xs italic bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                Chưa có dữ liệu bình chọn nào cho câu hỏi này.
                            </div>
                        <?php else: ?>
                            <div class="space-y-3.5">
                                <?php foreach ($stats as $opt): ?>
                                    <?php 
                                    $count = $opt['VoteCount'];
                                    $percent = $denom > 0 ? ($count / $denom) * 100 : 0;
                                    ?>
                                    <div class="space-y-1.5">
                                        <!-- Option Details -->
                                        <div class="flex justify-between items-center text-xs">
                                            <span class="font-semibold text-slate-700"><?= htmlspecialchars($opt['OptionText'], ENT_QUOTES, 'UTF-8') ?></span>
                                            <span class="text-slate-400 font-medium tabular-nums">
                                                <strong class="text-slate-700 font-bold"><?= $count ?></strong> lượt 
                                                <span>(<?= number_format($percent, 1) ?>%)</span>
                                            </span>
                                        </div>
                                        
                                        <!-- Progress Bar -->
                                        <div class="bg-slate-50 border border-slate-100 rounded-full h-3 overflow-hidden">
                                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-full rounded-full transition-all duration-500" 
                                                 style="width: <?= $percent ?>%"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    <?php elseif ($type === 'Text'): ?>
                        <!-- TEXT / COMMENTS TYPE STATS -->
                        <?php if (empty($stats)): ?>
                            <div class="py-6 text-center text-slate-400 text-xs italic bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                Chưa có ý kiến phản hồi dạng tự luận nào được gửi.
                            </div>
                        <?php else: ?>
                            <div class="space-y-3 max-h-[360px] overflow-y-auto pr-1 bg-slate-50/50 p-4 border border-slate-100 rounded-xl">
                                <?php foreach ($stats as $ans): ?>
                                    <div class="bg-white rounded-xl p-3 border border-slate-100 shadow-sm space-y-2">
                                        <div class="flex items-center justify-between border-b border-slate-50 pb-2 mb-2">
                                            <span class="text-[10px] font-semibold text-slate-400">Ý kiến phản hồi</span>
                                            <div>
                                                <?php if (($ans['Sentiment'] ?? 'Neutral') === 'Positive'): ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">Tích cực</span>
                                                <?php elseif (($ans['Sentiment'] ?? 'Neutral') === 'Negative'): ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-100">Tiêu cực</span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-slate-50 text-slate-600 border border-slate-100">Trung lập</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-700 leading-relaxed font-medium italic">
                                            " <?= htmlspecialchars($ans['AnswerText'], ENT_QUOTES, 'UTF-8') ?> "
                                        </p>
                                        <div class="flex items-center justify-between text-[10px] text-slate-400 border-t border-slate-50 pt-2">
                                            <span class="flex items-center gap-1 font-semibold text-slate-500">
                                                <i data-lucide="store" class="w-3.5 h-3.5"></i>
                                                <?= htmlspecialchars($ans['BranchName'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                            <span class="flex items-center gap-1">
                                                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                                <?= date('d/m/Y H:i', strtotime($ans['SubmittedAt'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    window.onload = function() {
        lucide.createIcons();
    }
</script>
