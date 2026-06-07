<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle : 'Khảo sát Ý kiến Khách hàng' ?></title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind Output CSS -->
    <link rel="stylesheet" href="public/css/style.css">
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="h-full flex flex-col justify-between">

    <!-- Top Branding Bar -->
    <header class="bg-white border-b border-slate-100 py-4 px-6 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <div class="p-1.5 bg-blue-600 rounded-lg text-white">
                    <i data-lucide="check-square" class="w-5 h-5"></i>
                </div>
                <span class="font-bold text-lg text-slate-800 tracking-tight">SurveySystem</span>
            </div>
            <span class="text-xs text-slate-400 font-medium">Khảo sát Chất lượng Dịch vụ</span>
        </div>
    </header>

    <!-- Main View Content -->
    <main class="flex-grow py-8 px-4 md:px-6">
        <div class="max-w-4xl mx-auto">
            <?= $content ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-6 text-center text-xs text-slate-400">
        <div class="max-w-4xl mx-auto px-4">
            <p>© <?= date('Y') ?> SurveySystem. Bản quyền thuộc về doanh nghiệp.</p>
            <p class="mt-1">Ý kiến của bạn là động lực giúp chúng tôi nâng cao chất lượng dịch vụ mỗi ngày.</p>
        </div>
    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
