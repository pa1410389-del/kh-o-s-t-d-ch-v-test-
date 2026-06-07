<div class="min-h-[60vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto w-full sm:max-w-md">
        <div class="bg-white py-12 px-6 shadow-xl shadow-slate-100/50 rounded-3xl border border-slate-100 sm:px-10 text-center space-y-6">
            <!-- Warning/Alert Icon -->
            <div class="mx-auto h-20 w-20 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 shadow-md">
                <i data-lucide="alert-triangle" class="w-12 h-12"></i>
            </div>
            
            <div class="space-y-2">
                <h2 class="text-xl font-bold text-slate-800 tracking-tight"><?= htmlspecialchars($title ?? 'Không thể truy cập', ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="text-xs text-slate-500 leading-relaxed"><?= htmlspecialchars($message ?? 'Có lỗi xảy ra, vui lòng thử lại sau!', ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <div class="h-px bg-slate-100 my-6"></div>

            <div>
                <a href="index.php" class="inline-flex items-center space-x-1 px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-xl text-xs font-medium transition-all">
                    <i data-lucide="home" class="w-4 h-4"></i>
                    <span>Về trang chủ</span>
                </a>
            </div>
        </div>
    </div>
</div>
