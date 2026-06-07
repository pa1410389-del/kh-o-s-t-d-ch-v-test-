<?php
// app/views/responses/thank_you.php

$theme = $survey['ThemeColor'] ?? 'blue';
if (!in_array($theme, ['blue', 'emerald', 'indigo', 'purple', 'rose'])) {
    $theme = 'blue';
}

$themeClasses = [
    'blue' => [
        'text' => 'text-blue-600',
        'bg-light' => 'bg-blue-50',
        'border-light' => 'border-blue-100',
    ],
    'emerald' => [
        'text' => 'text-emerald-600',
        'bg-light' => 'bg-emerald-50',
        'border-light' => 'border-emerald-100',
    ],
    'indigo' => [
        'text' => 'text-indigo-600',
        'bg-light' => 'bg-indigo-50',
        'border-light' => 'border-indigo-100',
    ],
    'purple' => [
        'text' => 'text-purple-600',
        'bg-light' => 'bg-purple-50',
        'border-light' => 'border-purple-100',
    ],
    'rose' => [
        'text' => 'text-rose-600',
        'bg-light' => 'bg-rose-50',
        'border-light' => 'border-rose-100',
    ],
];
$c = $themeClasses[$theme];
$currentLang = $_SESSION['lang'] ?? 'vi';

$translations = [
    'vi' => [
        'success' => 'Gửi phản hồi thành công!',
        'default_thanks' => 'Cảm ơn bạn đã tham gia đóng góp ý kiến. Những chia sẻ của bạn là nguồn dữ liệu quý giá giúp chúng tôi nâng cao chất lượng dịch vụ mỗi ngày.',
        'secured' => 'Đã lưu bảo mật hệ thống'
    ],
    'en' => [
        'success' => 'Feedback submitted successfully!',
        'default_thanks' => 'Thank you for taking the time to share your feedback. Your responses are highly valuable in helping us improve our services every day.',
        'secured' => 'Saved securely in our system'
    ]
];
$t = $translations[$currentLang];

$thanksMessage = $survey['ThankYouMessage'] ?? '';
if (empty($thanksMessage)) {
    $thanksMessage = $t['default_thanks'];
}
?>

<div class="min-h-[60vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto w-full sm:max-w-md">
        <div class="bg-white py-12 px-6 shadow-xl shadow-slate-100/50 rounded-3xl border border-slate-100 sm:px-10 text-center space-y-6">
            
            <!-- Brand Logo if available -->
            <?php if (!empty($survey['BannerLogo'])): ?>
                <div class="mx-auto mb-4 flex justify-center">
                    <img src="<?= htmlspecialchars($survey['BannerLogo'], ENT_QUOTES, 'UTF-8') ?>" alt="Logo" class="max-h-16 max-w-full rounded-lg object-contain bg-slate-50 p-2 border border-slate-100 shadow-sm">
                </div>
            <?php endif; ?>

            <!-- Checkmark Animation container -->
            <div class="mx-auto h-20 w-20 rounded-full <?= $c['bg-light'] ?> <?= $c['text'] ?> flex items-center justify-center border <?= $c['border-light'] ?> shadow-md">
                <i data-lucide="check-circle" class="w-12 h-12"></i>
            </div>
            
            <div class="space-y-2">
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight"><?= $t['success'] ?></h2>
                <p class="text-sm text-slate-500"><?= nl2br(htmlspecialchars($thanksMessage, ENT_QUOTES, 'UTF-8')) ?></p>
            </div>

            <div class="h-px bg-slate-100 my-6"></div>

            <div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-medium bg-slate-50 text-slate-400 border border-slate-200">
                    <i data-lucide="lock" class="w-3.5 h-3.5 mr-1"></i>
                    <?= $t['secured'] ?>
                </span>
            </div>
        </div>
    </div>
</div>
