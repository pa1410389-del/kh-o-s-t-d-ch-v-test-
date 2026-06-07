<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - SurveySystem' : 'Hệ thống Khảo sát & Phân tích' ?></title>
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
<body class="h-full flex flex-col md:flex-row overflow-hidden">

    <!-- Sidebar - Fixed on desktop, collapse/toggle on mobile -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex flex-col flex-shrink-0 border-r border-slate-800 z-30 transition-all duration-300 relative">
        <!-- Brand / Header -->
        <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800 bg-slate-950">
            <a href="index.php" class="flex items-center space-x-2">
                <div class="p-1.5 bg-blue-600 rounded-lg text-white">
                    <i data-lucide="check-square" class="w-5 h-5"></i>
                </div>
                <span class="text-white font-bold text-lg tracking-tight">SurveySystem</span>
            </a>
            <!-- Mobile Toggle Button (JS controlled) -->
            <button id="mobile-menu-toggle" class="md:hidden text-slate-400 hover:text-white focus:outline-none cursor-pointer">
                <span id="menu-icon-wrapper">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </span>
            </button>
        </div>

        <!-- Sidebar Content (collapsible on mobile) -->
        <div id="sidebar-menu-content" class="hidden md:flex flex-col flex-1 min-h-0 bg-slate-900 absolute md:relative top-16 md:top-0 left-0 right-0 z-40 h-[calc(100vh-64px)] md:h-auto overflow-y-auto">
            <!-- User Brief info -->
            <div class="p-4 border-b border-slate-800 flex items-center space-x-3 bg-slate-900/50">
                <div class="w-10 h-10 rounded-full bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 font-semibold uppercase text-sm">
                    <?= isset($_SESSION['user_fullname']) ? mb_substr($_SESSION['user_fullname'], 0, 2, 'UTF-8') : 'AD' ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate"><?= $_SESSION['user_fullname'] ?? 'Quản trị viên' ?></p>
                    <p class="text-xs text-slate-400 truncate flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <?= $_SESSION['user_role'] === 'SuperAdmin' ? 'Super Admin' : ($_SESSION['branch_name'] ?? 'Quản lý Chi nhánh') ?>
                    </p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <?php
                $currentController = $_GET['controller'] ?? 'dashboard';
                $currentAction = $_GET['action'] ?? 'index';
                
                // Helper function to check if active
                $isActive = function ($controller, $action = null) use ($currentController, $currentAction) {
                    if ($action === null) {
                        return $currentController === $controller ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20 font-medium' : 'hover:bg-slate-800 hover:text-white';
                    }
                    return ($currentController === $controller && $currentAction === $action) ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20 font-medium' : 'hover:bg-slate-800 hover:text-white';
                };
                ?>
                
                <!-- Dashboard (All roles) -->
                <a href="index.php?controller=dashboard&action=index" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all <?= $isActive('dashboard') ?>">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Bảng điều khiển</span>
                </a>

                <!-- Surveys (All roles) -->
                <a href="index.php?controller=survey&action=index" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all <?= $isActive('survey') ?>">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                    <span>Quản lý Khảo sát</span>
                </a>

                <?php if (($_SESSION['user_role'] ?? '') === 'SuperAdmin'): ?>
                    <!-- Branches (Super Admin only) -->
                    <a href="index.php?controller=branch&action=index" 
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all <?= $isActive('branch') ?>">
                        <i data-lucide="store" class="w-5 h-5"></i>
                        <span>Quản lý Chi nhánh</span>
                    </a>

                    <!-- Users (Super Admin only) -->
                    <a href="index.php?controller=user&action=index" 
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all <?= $isActive('user') ?>">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span>Quản lý Tài khoản</span>
                    </a>

                    <!-- Settings (Super Admin only) -->
                    <a href="index.php?controller=setting&action=index" 
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all <?= $isActive('setting') ?>">
                        <i data-lucide="settings" class="w-5 h-5"></i>
                        <span>Cấu hình Hệ thống</span>
                    </a>

                    <!-- Activity Logs (Super Admin only) -->
                    <a href="index.php?controller=logs&action=index" 
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all <?= $isActive('logs') ?>">
                        <i data-lucide="history" class="w-5 h-5"></i>
                        <span>Nhật ký Hoạt động</span>
                    </a>
                <?php endif; ?>

                <!-- Reports (All roles) -->
                <a href="index.php?controller=report&action=index" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all <?= $isActive('report') ?>">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                    <span>Báo cáo & Thống kê</span>
                </a>

                <!-- Xử lý khiếu nại (All roles) -->
                <?php 
                $pendingTicketsCount = (new \App\Models\FeedbackResolution())->countPending(
                    ($_SESSION['user_role'] === 'SuperAdmin') ? null : ($_SESSION['branch_id'] ?? null)
                );
                ?>
                <a href="index.php?controller=resolution&action=index" 
                   class="flex items-center justify-between px-4 py-2.5 rounded-xl transition-all <?= $isActive('resolution') ?>">
                    <div class="flex items-center space-x-3">
                        <i data-lucide="shield-alert" class="w-5 h-5"></i>
                        <span>Xử lý khiếu nại</span>
                    </div>
                    <?php if ($pendingTicketsCount > 0): ?>
                        <span class="inline-flex items-center justify-center px-2 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-500 rounded-full">
                            <?= $pendingTicketsCount ?>
                        </span>
                    <?php endif; ?>
                </a>
            </nav>

            <!-- Footer / Logout -->
            <div class="p-4 border-t border-slate-800">
                <a href="index.php?controller=auth&action=changePassword" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all hover:bg-slate-800 text-slate-400 hover:text-white mb-1.5">
                    <i data-lucide="key-round" class="w-5 h-5"></i>
                    <span class="text-sm">Đổi mật khẩu</span>
                </a>
                <a href="index.php?controller=auth&action=logout" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition-all bg-red-500/10 hover:bg-red-500/20 text-red-400 hover:text-red-300">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span class="text-sm font-medium">Đăng xuất</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-slate-100 flex items-center justify-between px-6 md:px-8 z-20 flex-shrink-0">
            <!-- Left Header elements -->
            <div class="flex items-center space-x-4">
                <h1 class="text-lg font-bold text-slate-800 hidden md:block">
                    <?= isset($pageHeader) ? $pageHeader : 'Hệ thống Quản lý' ?>
                </h1>
            </div>

            <!-- Right Header elements -->
            <div class="flex items-center space-x-4">
                <!-- Branch Badge if Manager -->
                <?php if (($_SESSION['user_role'] ?? '') === 'BranchManager'): ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 mr-1 text-blue-500"></i>
                        Chi nhánh: <?= $_SESSION['branch_name'] ?? 'Không rõ' ?>
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                        <i data-lucide="globe" class="w-3.5 h-3.5 mr-1 text-slate-500"></i>
                        Toàn hệ thống
                    </span>
                <?php endif; ?>

                <div class="h-8 w-px bg-slate-200"></div>

                <!-- Live time info -->
                <span class="text-xs font-medium text-slate-400 hidden lg:inline-block">
                    Hôm nay: <span id="current-date">--/--/----</span>
                </span>
            </div>
        </header>

        <!-- Main Workspace Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 md:p-8">
            <!-- Dynamic view content injected here -->
            <?= $content ?>
        </main>
        
    </div>

    <!-- Script to format current date and initialize Lucide icons -->
    <script>
        // Set date
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('vi-VN', options);
        
        // Mobile Menu Toggle
        const toggleBtn = document.getElementById('mobile-menu-toggle');
        const menuContent = document.getElementById('sidebar-menu-content');
        const menuIconWrapper = document.getElementById('menu-icon-wrapper');
        if (toggleBtn && menuContent && menuIconWrapper) {
            toggleBtn.addEventListener('click', () => {
                menuContent.classList.toggle('hidden');
                const isHidden = menuContent.classList.contains('hidden');
                menuIconWrapper.innerHTML = `<i data-lucide="${isHidden ? 'menu' : 'x'}" class="w-6 h-6"></i>`;
                lucide.createIcons();
            });
        }

        // Initialize Lucide Icons
        lucide.createIcons();
    </script>
</body>
</html>
