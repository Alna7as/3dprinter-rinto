<div class="space-y-8">
    
    <!-- Top Greeting -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">لوحة تشغيل الإنتاج والمراجعة</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">متابعة خطوط الطباعة، مراجعة الملفات الواردة، واعتماد أوامر التشغيل.</p>
        </div>
        <a href="/admin/orders?status=PENDING_REVIEW" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs px-4 py-2.5 rounded-xl transition shadow-sm">
            <span class="w-2 h-2 rounded-full bg-slate-950 animate-ping"></span>
            <span>طلبات تنتظر المراجعة (<?= $statusCounts['PENDING_REVIEW'] ?? 0 ?>)</span>
        </a>
    </div>

    <!-- Status Counters Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm">
            <span class="text-xs font-bold text-amber-600 dark:text-amber-400 block mb-1">قيد المراجعة الفنية</span>
            <p class="text-3xl font-black text-slate-900 dark:text-white"><?= $statusCounts['PENDING_REVIEW'] ?? 0 ?></p>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm">
            <span class="text-xs font-bold text-sky-600 dark:text-sky-400 block mb-1">تمت الموافقة / جاهز</span>
            <p class="text-3xl font-black text-slate-900 dark:text-white"><?= $statusCounts['APPROVED'] ?? 0 ?></p>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm">
            <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400 block mb-1">جاري الطباعة الآن</span>
            <p class="text-3xl font-black text-slate-900 dark:text-white"><?= $statusCounts['PRINTING'] ?? 0 ?></p>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm">
            <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 block mb-1">مكتملة / تم التسليم</span>
            <p class="text-3xl font-black text-slate-900 dark:text-white"><?= ($statusCounts['COMPLETED'] ?? 0) + ($statusCounts['DELIVERED'] ?? 0) ?></p>
        </div>
    </div>

    <!-- Low Stock Alerts (if any) -->
    <?php if (!empty($lowStockMaterials)): ?>
        <div class="bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 rounded-3xl p-6">
            <div class="flex items-center gap-3 text-rose-700 dark:text-rose-400 font-bold text-sm mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <span>تنبيه: خامات قريبة من النفاد (Low Stock Alert)</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <?php foreach ($lowStockMaterials as $lsm): ?>
                    <div class="bg-white dark:bg-slate-900/80 p-3 rounded-2xl border border-rose-200 dark:border-rose-900/40 flex justify-between items-center text-xs">
                        <span class="text-slate-900 dark:text-white font-bold"><?= htmlspecialchars($lsm['name']) ?></span>
                        <span class="text-rose-600 dark:text-rose-400 font-mono font-bold"><?= format_weight($lsm['stock_grams']) ?> متبقي</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Recent Production Orders Table -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">طابور الإنتاج وأحدث الطلبات</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">قائمة بأحدث طلبات العملاء المطلوب مراجعتها وتشغيلها</p>
            </div>
            <a href="/admin/orders" class="text-xs font-bold text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 transition">
                جميع الطلبات ←
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">
                <thead>
                    <tr class="text-slate-500 dark:text-slate-400 text-xs border-b border-slate-200 dark:border-slate-800 pb-3">
                        <th class="py-3 px-4">رقم الطلب</th>
                        <th class="py-3 px-4">العميل</th>
                        <th class="py-3 px-4">العنصر / الملف</th>
                        <th class="py-3 px-4">الخامة</th>
                        <th class="py-3 px-4">الكمية</th>
                        <th class="py-3 px-4">التكلفة</th>
                        <th class="py-3 px-4">الحالة</th>
                        <th class="py-3 px-4">الإجراء</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-slate-700 dark:text-slate-300">
                    <?php foreach ($recentOrders as $order): ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-sky-600 dark:text-sky-400">
                                <a href="/admin/orders/<?= $order['id'] ?>"><?= htmlspecialchars($order['order_number']) ?></a>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-slate-900 dark:text-white">
                                <?= htmlspecialchars($order['customer_name'] ?? 'عميل') ?>
                            </td>
                            <td class="py-3.5 px-4 text-xs max-w-[150px] truncate" title="<?= htmlspecialchars($order['item_title'] ?? '') ?>">
                                <?= htmlspecialchars($order['item_title'] ?? 'تصميم') ?>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                <?= htmlspecialchars($order['material_name'] ?? 'PLA') ?>
                            </td>
                            <td class="py-3.5 px-4 font-mono"><?= $order['quantity'] ?></td>
                            <td class="py-3.5 px-4 font-bold text-emerald-600 dark:text-emerald-400 font-mono"><?= format_price($order['total_price']) ?></td>
                            <td class="py-3.5 px-4">
                                <?= component('status-badge', ['status' => $order['status']]) ?>
                            </td>
                            <td class="py-3.5 px-4">
                                <a href="/admin/orders/<?= $order['id'] ?>" class="text-xs bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-white font-bold px-3 py-1.5 rounded-lg transition">
                                    مراجعة
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
