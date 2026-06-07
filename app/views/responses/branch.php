<div class="max-w-xl mx-auto space-y-8 py-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 opacity-10">
            <i data-lucide="store" class="w-48 h-48"></i>
        </div>
        <div class="relative z-10 space-y-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-300 border border-blue-500/30">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 mr-1"></i>
                <?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?>
            </span>
            <h1 class="text-2xl font-bold tracking-tight">Kính chào Quý khách!</h1>
            <p class="text-sm text-slate-300 leading-relaxed">
                Ý kiến đóng góp của Quý khách là động lực to lớn giúp chúng tôi cải tiến quy trình và nâng cao chất lượng dịch vụ mỗi ngày.
            </p>
        </div>
    </div>

    <!-- Active Surveys List -->
    <div class="space-y-4">
        <div class="flex items-center justify-between px-2">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Danh sách khảo sát đang diễn ra</h3>
            <span class="text-xs text-slate-400"><?= count($surveys) ?> khảo sát</span>
        </div>

        <?php if (empty($surveys)): ?>
            <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center shadow-sm space-y-3">
                <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 mx-auto">
                    <i data-lucide="inbox" class="w-6 h-6"></i>
                </div>
                <div class="space-y-1">
                    <h4 class="font-bold text-slate-700">Không có khảo sát nào</h4>
                    <p class="text-xs text-slate-400">Hiện tại chi nhánh chưa có chương trình khảo sát nào đang diễn ra.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($surveys as $survey): ?>
                    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm hover:shadow-md hover:border-slate-200 transition-all flex flex-col justify-between gap-4 group">
                        <div class="space-y-2">
                            <h4 class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors text-base">
                                <?= htmlspecialchars($survey['Title'], ENT_QUOTES, 'UTF-8') ?>
                            </h4>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                <?= htmlspecialchars($survey['Description'] ?: 'Nhấp vào nút bên dưới để tiến hành đóng góp ý kiến đánh giá.', ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>
                        
                        <div class="flex items-center justify-between pt-2 border-t border-slate-50">
                            <!-- Duration Info / Date -->
                            <span class="inline-flex items-center text-[10px] font-semibold text-slate-400">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 mr-1"></i>
                                Hạn cuối: <?= date('d/m/Y', strtotime($survey['EndDate'])) ?>
                            </span>

                            <a href="index.php?controller=response&action=survey&id=<?= $survey['SurveyID'] ?>&branch_id=<?= $branch['BranchID'] ?>" 
                               class="inline-flex items-center space-x-1.5 px-4  py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-xs shadow-md shadow-blue-500/10 transition-all">
                                <span>Bắt đầu</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Quick Help Note -->
    <div class="bg-slate-100 rounded-2xl p-4 text-center">
        <p class="text-[11px] text-slate-500 leading-relaxed">
            <i class="inline-block w-4 h-4 mr-0.5 text-blue-500 align-middle" data-lucide="info"></i>
            Mỗi khảo sát chỉ mất từ 1-2 phút của Quý khách. Xin cảm ơn sự hợp tác của Quý khách!
        </p>
    </div>
</div>
