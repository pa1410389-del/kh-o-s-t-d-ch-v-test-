<div class="min-h-[80vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gradient-to-br from-slate-50 via-slate-100 to-blue-50/30 rounded-3xl p-6 shadow-sm border border-slate-100/50">
    <div class="sm:mx-auto id-wrapper w-full sm:max-w-md">
        <!-- Brand logo / header -->
        <div class="text-center">
            <div class="mx-auto h-12 w-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/20">
                <i data-lucide="check-square" class="w-7 h-7"></i>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-slate-900 tracking-tight">
                Chào mừng trở lại!
            </h2>
            <p class="mt-2 text-center text-sm text-slate-600">
                Hệ thống Khảo sát & Phân tích Đa Chi nhánh
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-6 shadow-xl shadow-slate-100/50 rounded-2xl border border-slate-100 sm:px-10">
                <!-- Alert box for errors -->
                <?php if (!empty($error)): ?>
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 flex items-start space-x-3 text-sm animate-pulse">
                        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 text-red-500 mt-0.5"></i>
                        <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endif; ?>

                <form class="space-y-6" action="index.php?controller=auth&action=login" method="POST">
                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-semibold text-slate-700">
                            Tên đăng nhập
                        </label>
                        <div class="mt-1.5 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="user" class="w-4.5 h-4.5"></i>
                            </div>
                            <input id="username" name="username" type="text" required autocomplete="username"
                                class="block w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                                placeholder="Nhập tên đăng nhập...">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">
                            Mật khẩu
                        </label>
                        <div class="mt-1.5 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-4.5 h-4.5"></i>
                            </div>
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                class="block w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm"
                                placeholder="Nhập mật khẩu...">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                            class="w-full flex justify-center items-center space-x-2 py-3 px-4 border border-transparent rounded-xl shadow-md text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all cursor-pointer">
                            <span>Đăng nhập</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
