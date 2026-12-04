<div class="space-y-8">
    
    <!-- Welcome Header Banner -->
    <div class="bg-gradient-to-r from-sky-900/80 via-slate-900 to-indigo-950/80 border border-slate-700/80 rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl text-white">
        <div>
            <span class="text-xs font-bold text-sky-400 bg-sky-500/10 border border-sky-500/20 px-3 py-1 rounded-full">بوابة العميل</span>
            <h1 class="text-2xl sm:text-3xl font-black text-white mt-2">مرحباً بك، <?= htmlspecialchars(auth()['name'] ?? 'عزيزي العميل') ?> 👋</h1>
            <p class="text-sm text-slate-300 mt-1">تابع طلباتك الحالية أو ارفع تصميماً ثلاثي الأبعاد جديداً للحصول على تسعير فوري.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="/customer/upload" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold text-sm px-6 py-3.5 rounded-2xl shadow-lg shadow-sky-600/30 transition hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                <span>رفع وتخصيص 3D جديد</span>
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">إجمالي الطلبات</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-sky-600 dark:text-sky-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-black text-slate-900 dark:text-white"><?= $totalOrders ?></p>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">قيد المراجعة</span>
                <div class="w-8 h-8 rounded-xl bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-black text-amber-600 dark:text-amber-400"><?= $pendingCount ?></p>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">جاري الطباعة / التجهيز</span>
                <div class="w-8 h-8 rounded-xl bg-sky-100 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-black text-sky-600 dark:text-sky-400"><?= $activeCount ?></p>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">التصاميم المرفوعة</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-black text-indigo-600 dark:text-indigo-400"><?= $totalDesigns ?></p>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">أحدث الطلبات</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">قائمة بآخر الطلبات المسجلة وحالتها</p>
            </div>
            <a href="/customer/orders" class="text-xs font-bold text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 transition">
                عرض جميع الطلبات ←
            </a>
        </div>

        <?php if (empty($orders)): ?>
            <div class="text-center py-12 text-slate-400 text-sm">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <p>لا توجد طلبات مسجلة حتى الآن.</p>
                <a href="/customer/upload" class="inline-block mt-3 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition">
                    ابدأ برفع أول تصميم لك
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="text-slate-500 dark:text-slate-400 text-xs border-b border-slate-200 dark:border-slate-800 pb-3">
                            <th class="py-3 px-4">رقم الطلب</th>
                            <th class="py-3 px-4">التصميم / المنتج</th>
                            <th class="py-3 px-4">الخامة</th>
                            <th class="py-3 px-4">الكمية</th>
                            <th class="py-3 px-4">التكلفة التقديرية</th>
                            <th class="py-3 px-4">الحالة</th>
                            <th class="py-3 px-4">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-slate-700 dark:text-slate-300">
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                                <td class="py-4 px-4 font-mono font-bold text-sky-600 dark:text-sky-400">
                                    <a href="/customer/orders/<?= $order['id'] ?>"><?= htmlspecialchars($order['order_number']) ?></a>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-900 dark:text-white">
                                    <?= htmlspecialchars($order['design_title'] ?? 'تصميم 3D') ?>
                                </td>
                                <td class="py-4 px-4 text-xs">
                                    <?= htmlspecialchars($order['material_name'] ?? 'PLA') ?>
                                </td>
                                <td class="py-4 px-4 font-semibold"><?= $order['quantity'] ?></td>
                                <td class="py-4 px-4 font-bold text-emerald-600 dark:text-emerald-400"><?= format_price($order['total_price']) ?></td>
                                <td class="py-4 px-4">
                                    <?= component('status-badge', ['status' => $order['status']]) ?>
                                </td>
                                <td class="py-4 px-4">
                                    <a href="/customer/orders/<?= $order['id'] ?>" class="text-xs bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-white font-bold px-3 py-1.5 rounded-lg transition">
                                        التفاصيل
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
