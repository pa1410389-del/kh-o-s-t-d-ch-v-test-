<?php
// app/views/responses/survey_form.php

$theme = $survey['ThemeColor'] ?? 'blue';
if (!in_array($theme, ['blue', 'emerald', 'indigo', 'purple', 'rose'])) {
    $theme = 'blue';
}

$themeClasses = [
    'blue' => [
        'bg' => 'bg-blue-600',
        'bg-hover' => 'hover:bg-blue-700',
        'text' => 'text-blue-600',
        'bg-light' => 'bg-blue-50',
        'focus-ring' => 'focus:ring-blue-500/20',
        'focus-border' => 'focus:border-blue-500',
        'gradient' => 'from-slate-900 via-blue-950 to-slate-900',
        'shadow' => 'shadow-blue-500/10',
        'accent-border' => 'hover:border-blue-100 hover:bg-blue-50/20',
        'checkbox' => 'text-blue-600 focus:ring-blue-500',
        'star-hover' => '#3b82f6'
    ],
    'emerald' => [
        'bg' => 'bg-emerald-600',
        'bg-hover' => 'hover:bg-emerald-700',
        'text' => 'text-emerald-600',
        'bg-light' => 'bg-emerald-50',
        'focus-ring' => 'focus:ring-emerald-500/20',
        'focus-border' => 'focus:border-emerald-500',
        'gradient' => 'from-slate-900 via-emerald-950 to-slate-900',
        'shadow' => 'shadow-emerald-500/10',
        'accent-border' => 'hover:border-emerald-100 hover:bg-emerald-50/20',
        'checkbox' => 'text-emerald-600 focus:ring-emerald-500',
        'star-hover' => '#10b981'
    ],
    'indigo' => [
        'bg' => 'bg-indigo-600',
        'bg-hover' => 'hover:bg-indigo-700',
        'text' => 'text-indigo-600',
        'bg-light' => 'bg-indigo-50',
        'focus-ring' => 'focus:ring-indigo-500/20',
        'focus-border' => 'focus:border-indigo-500',
        'gradient' => 'from-slate-900 via-indigo-950 to-slate-900',
        'shadow' => 'shadow-indigo-500/10',
        'accent-border' => 'hover:border-indigo-100 hover:bg-indigo-50/20',
        'checkbox' => 'text-indigo-600 focus:ring-indigo-500',
        'star-hover' => '#6366f1'
    ],
    'purple' => [
        'bg' => 'bg-purple-600',
        'bg-hover' => 'hover:bg-purple-700',
        'text' => 'text-purple-600',
        'bg-light' => 'bg-purple-50',
        'focus-ring' => 'focus:ring-purple-500/20',
        'focus-border' => 'focus:border-purple-500',
        'gradient' => 'from-slate-900 via-purple-950 to-slate-900',
        'shadow' => 'shadow-purple-500/10',
        'accent-border' => 'hover:border-purple-100 hover:bg-purple-50/20',
        'checkbox' => 'text-purple-600 focus:ring-purple-500',
        'star-hover' => '#a855f7'
    ],
    'rose' => [
        'bg' => 'bg-rose-600',
        'bg-hover' => 'hover:bg-rose-700',
        'text' => 'text-rose-600',
        'bg-light' => 'bg-rose-50',
        'focus-ring' => 'focus:ring-rose-500/20',
        'focus-border' => 'focus:border-rose-500',
        'gradient' => 'from-slate-900 via-rose-950 to-slate-900',
        'shadow' => 'shadow-rose-500/10',
        'accent-border' => 'hover:border-rose-100 hover:bg-rose-50/20',
        'checkbox' => 'text-rose-600 focus:ring-rose-500',
        'star-hover' => '#f43f5e'
    ],
];
$c = $themeClasses[$theme];
$currentLang = $_SESSION['lang'] ?? 'vi';

$translations = [
    'vi' => [
        'survey_location' => 'Địa điểm khảo sát',
        'campaign_duration' => 'Thời hạn chiến dịch',
        'until_end' => 'Đến hết',
        'anonymous_title' => 'Khảo sát ẩn danh & bảo mật',
        'anonymous_desc' => 'Mọi phản hồi của bạn được hệ thống bảo mật hoàn toàn và chỉ sử dụng cho mục đích nâng cao chất lượng dịch vụ.',
        'survey_questions' => 'Câu hỏi khảo sát',
        'no_questions' => 'Chưa có câu hỏi nào được đặt ra trong chiến dịch này.',
        'submit_btn' => 'Gửi phản hồi khảo sát',
        'default_desc' => 'Xin vui lòng bớt chút thời gian quý báu để phản hồi ý kiến phục vụ của chúng tôi.',
        'placeholder_text' => 'Nhập ý kiến đóng góp của bạn...',
        'required' => 'Bắt buộc'
    ],
    'en' => [
        'survey_location' => 'Survey Location',
        'campaign_duration' => 'Campaign Duration',
        'until_end' => 'Until the end of',
        'anonymous_title' => 'Anonymous & Secure Survey',
        'anonymous_desc' => 'All your responses are completely secured by the system and only used for service quality improvement.',
        'survey_questions' => 'Survey Questions',
        'no_questions' => 'No questions have been configured for this campaign yet.',
        'submit_btn' => 'Submit Feedback',
        'default_desc' => 'Please take a few moments to share your valuable feedback with us.',
        'placeholder_text' => 'Enter your feedback or comments here...',
        'required' => 'Required'
    ]
];
$t = $translations[$currentLang];

$surveyTitle = ($currentLang === 'en' && !empty($survey['Title_EN'])) ? $survey['Title_EN'] : $survey['Title'];
$surveyDesc = ($currentLang === 'en' && !empty($survey['Description_EN'])) ? $survey['Description_EN'] : ($survey['Description'] ?: $t['default_desc']);
?>

<style>
/* Custom star rating styling for theme color support */
.rating-stars label:hover,
.rating-stars label:hover ~ label,
.rating-stars input:checked ~ label {
    color: <?= $c['star-hover'] ?> !important;
}
</style>

<!-- Language selector toggle -->
<div class="flex justify-end mb-6">
    <div class="inline-flex rounded-xl p-0.5 bg-slate-100 border border-slate-200/50 shadow-sm text-xs font-semibold">
        <a href="index.php?controller=response&action=survey&id=<?= $survey['SurveyID'] ?>&branch_id=<?= $branch['BranchID'] ?>&lang=vi" 
           class="px-3.5 py-1.5 rounded-lg transition-all <?= $currentLang === 'vi' ? $c['bg'] . ' text-white shadow-sm' : 'text-slate-600 hover:text-slate-800' ?>">
            VIE
        </a>
        <a href="index.php?controller=response&action=survey&id=<?= $survey['SurveyID'] ?>&branch_id=<?= $branch['BranchID'] ?>&lang=en" 
           class="px-3.5 py-1.5 rounded-lg transition-all <?= $currentLang === 'en' ? $c['bg'] . ' text-white shadow-sm' : 'text-slate-600 hover:text-slate-800' ?>">
            ENG
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    
    <!-- Left Column: Survey details (1/3) -->
    <div class="space-y-6">
        <div class="bg-gradient-to-br <?= $c['gradient'] ?> rounded-3xl p-6 md:p-8 text-white shadow-xl border border-slate-800">
            <!-- Brand icon or Banner Logo -->
            <?php if (!empty($survey['BannerLogo'])): ?>
                <div class="mb-6 flex justify-start">
                    <img src="<?= htmlspecialchars($survey['BannerLogo'], ENT_QUOTES, 'UTF-8') ?>" alt="Logo" class="max-h-12 max-w-full rounded-lg object-contain shadow-sm bg-white/10 p-1">
                </div>
            <?php else: ?>
                <div class="h-10 w-10 rounded-xl <?= $c['bg'] ?> flex items-center justify-center text-white shadow-md mb-6">
                    <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                </div>
            <?php endif; ?>
            
            <h1 class="text-xl md:text-2xl font-extrabold tracking-tight"><?= htmlspecialchars($surveyTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                <?= nl2br(htmlspecialchars($surveyDesc, ENT_QUOTES, 'UTF-8')) ?>
            </p>

            <div class="h-px bg-slate-800 my-6"></div>

            <div class="space-y-4 text-xs">
                <!-- Branch info -->
                <div class="flex items-center space-x-3 text-slate-300">
                    <div class="p-2 bg-slate-800/80 rounded-lg <?= $c['text'] ?>">
                        <i data-lucide="store" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-500 uppercase font-semibold"><?= $t['survey_location'] ?></span>
                        <span class="font-semibold text-slate-200"><?= htmlspecialchars($branch['BranchName'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>

                <!-- Active duration -->
                <div class="flex items-center space-x-3 text-slate-300">
                    <div class="p-2 bg-slate-800/80 rounded-lg text-emerald-400">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-500 uppercase font-semibold"><?= $t['campaign_duration'] ?></span>
                        <span class="font-semibold text-slate-200"><?= $t['until_end'] ?> <?= date('d/m/Y', strtotime($survey['EndDate'])) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Privacy Shield Card -->
        <div class="bg-slate-100 rounded-2xl p-5 border border-slate-200/50 flex items-start space-x-3 text-xs text-slate-500">
            <i data-lucide="shield-check" class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0"></i>
            <div>
                <p class="font-semibold text-slate-700"><?= $t['anonymous_title'] ?></p>
                <p class="mt-0.5 leading-relaxed"><?= $t['anonymous_desc'] ?></p>
            </div>
        </div>
    </div>

    <!-- Right Column: Form (2/3) -->
    <div class="lg:col-span-2">
        <form action="index.php?controller=response&action=submit" method="POST" class="space-y-6 bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100">
            <!-- Hidden inputs -->
            <input type="hidden" name="survey_id" value="<?= $survey['SurveyID'] ?>">
            <input type="hidden" name="branch_id" value="<?= $branch['BranchID'] ?>">

            <h2 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-3 mb-6"><?= $t['survey_questions'] ?></h2>

            <?php if (empty($questions)): ?>
                <div class="py-12 text-center text-slate-400">
                    <i data-lucide="help-circle" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                    <?= $t['no_questions'] ?>
                </div>
            <?php else: ?>
                <div class="space-y-8">
                    <?php $index = 1; foreach ($questions as $q): $qId = $q['QuestionID']; ?>
                        <?php 
                        $qText = ($currentLang === 'en' && !empty($q['QuestionText_EN'])) ? $q['QuestionText_EN'] : $q['QuestionText'];
                        ?>
                        <div class="space-y-3">
                            <!-- Question Text -->
                            <div class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-md <?= $c['bg-light'] ?> <?= $c['text'] ?> font-bold flex items-center justify-center flex-shrink-0 text-xs mt-0.5">
                                    <?= $index++ ?>
                                </span>
                                <label class="text-sm font-semibold text-slate-800">
                                    <?= htmlspecialchars($qText, ENT_QUOTES, 'UTF-8') ?>
                                    <span class="text-red-500">*</span>
                                </label>
                            </div>

                            <!-- Question Fields based on Type -->
                            <div class="pl-7">
                                <?php if ($q['QuestionType'] === 'Rating'): ?>
                                    <!-- Stars Rating -->
                                    <div class="flex flex-row-reverse items-center justify-end space-x-1.5 space-x-reverse rating-stars">
                                        <input type="radio" id="q-<?= $qId ?>-5" name="answers[<?= $qId ?>]" value="5" class="hidden peer" required>
                                        <label for="q-<?= $qId ?>-5" class="cursor-pointer text-slate-200 hover:text-amber-400 transition-colors">
                                            <i data-lucide="star" class="w-8 h-8 fill-current"></i>
                                        </label>
                                        
                                        <input type="radio" id="q-<?= $qId ?>-4" name="answers[<?= $qId ?>]" value="4" class="hidden peer" required>
                                        <label for="q-<?= $qId ?>-4" class="cursor-pointer text-slate-200 hover:text-amber-400 transition-colors">
                                            <i data-lucide="star" class="w-8 h-8 fill-current"></i>
                                        </label>

                                        <input type="radio" id="q-<?= $qId ?>-3" name="answers[<?= $qId ?>]" value="3" class="hidden peer" required>
                                        <label for="q-<?= $qId ?>-3" class="cursor-pointer text-slate-200 hover:text-amber-400 transition-colors">
                                            <i data-lucide="star" class="w-8 h-8 fill-current"></i>
                                        </label>

                                        <input type="radio" id="q-<?= $qId ?>-2" name="answers[<?= $qId ?>]" value="2" class="hidden peer" required>
                                        <label for="q-<?= $qId ?>-2" class="cursor-pointer text-slate-200 hover:text-amber-400 transition-colors">
                                            <i data-lucide="star" class="w-8 h-8 fill-current"></i>
                                        </label>

                                        <input type="radio" id="q-<?= $qId ?>-1" name="answers[<?= $qId ?>]" value="1" class="hidden peer" required>
                                        <label for="q-<?= $qId ?>-1" class="cursor-pointer text-slate-200 hover:text-amber-400 transition-colors">
                                            <i data-lucide="star" class="w-8 h-8 fill-current"></i>
                                        </label>
                                    </div>

                                <?php elseif ($q['QuestionType'] === 'SingleChoice'): ?>
                                    <!-- Single Choice Options -->
                                    <div class="grid grid-cols-1 gap-2.5 max-w-md">
                                        <?php foreach ($q['options'] as $opt): $optId = $opt['OptionID']; ?>
                                            <?php 
                                            $optText = ($currentLang === 'en' && !empty($opt['OptionText_EN'])) ? $opt['OptionText_EN'] : $opt['OptionText'];
                                            ?>
                                            <label class="flex items-center space-x-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 cursor-pointer <?= $c['accent-border'] ?> transition-all">
                                                <input type="radio" name="answers[<?= $qId ?>]" value="<?= $optId ?>" required
                                                    class="h-4.5 w-4.5 <?= $c['checkbox'] ?> border-slate-300">
                                                <span class="text-xs font-medium text-slate-700">
                                                    <?= htmlspecialchars($optText, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>

                                <?php elseif ($q['QuestionType'] === 'MultipleChoice'): ?>
                                    <!-- Multiple Choice Options -->
                                    <div class="grid grid-cols-1 gap-2.5 max-w-md">
                                        <?php foreach ($q['options'] as $opt): $optId = $opt['OptionID']; ?>
                                            <?php 
                                            $optText = ($currentLang === 'en' && !empty($opt['OptionText_EN'])) ? $opt['OptionText_EN'] : $opt['OptionText'];
                                            ?>
                                            <label class="flex items-center space-x-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 cursor-pointer <?= $c['accent-border'] ?> transition-all">
                                                <input type="checkbox" name="answers[<?= $qId ?>][]" value="<?= $optId ?>"
                                                    class="h-4.5 w-4.5 rounded <?= $c['checkbox'] ?> border-slate-300">
                                                <span class="text-xs font-medium text-slate-700">
                                                    <?= htmlspecialchars($optText, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>

                                <?php elseif ($q['QuestionType'] === 'Text'): ?>
                                    <!-- Free Text Area -->
                                    <textarea name="answers[<?= $qId ?>]" rows="3" required
                                        class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 <?= $c['focus-ring'] ?> <?= $c['focus-border'] ?> transition-all text-xs"
                                        placeholder="<?= $t['placeholder_text'] ?>"></textarea>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Submit Section -->
                <div class="pt-6 border-t border-slate-100 mt-8">
                    <button type="submit" class="w-full md:w-auto px-8 py-3.5 <?= $c['bg'] ?> <?= $c['bg-hover'] ?> text-white rounded-xl text-sm font-semibold shadow-lg <?= $c['shadow'] ?> transition-all flex items-center justify-center space-x-2 cursor-pointer">
                        <span><?= $t['submit_btn'] ?></span>
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
