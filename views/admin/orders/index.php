<div class="space-y-6">
    
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2.5 h-2.5 rounded-full bg-sky-400 animate-pulse"></span>
                <span class="text-xs font-bold text-sky-400 uppercase tracking-wider">3D Print Production & Operations Queue</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">لوحة تشغيل الإنتاج ومراجعة الطلبات</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">فحص النماذج ثلاثية الأبعاد، تنزيل ملفات الـ G-Code والـ Slicer للماكينات، وتحديث مسار التصنيع.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs font-mono font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700">
                إجمالي الطلبات: <?= $statusCounts['ALL'] ?? 0 ?>
            </span>
        </div>
    </div>

    <!-- Production Stage KPI Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="/admin/orders?status=PENDING_REVIEW" class="bg-amber-500/10 border border-amber-500/30 rounded-2xl p-4 hover:border-amber-500 transition group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-amber-600 dark:text-amber-400">1. بانتظار المراجعة</span>
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            </div>
            <p class="text-2xl font-black text-slate-900 dark:text-white font-mono"><?= $statusCounts['PENDING_REVIEW'] ?? 0 ?></p>
            <span class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 block">تحتاج فحص وتجهيز الملف</span>
        </a>

        <a href="/admin/orders?status=APPROVED" class="bg-blue-500/10 border border-blue-500/30 rounded-2xl p-4 hover:border-blue-500 transition group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-blue-600 dark:text-blue-400">2. معتمدة للطباعة</span>
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
            </div>
            <p class="text-2xl font-black text-slate-900 dark:text-white font-mono"><?= $statusCounts['APPROVED'] ?? 0 ?></p>
            <span class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 block">جاهزة للإرسال على الماكينة</span>
        </a>

        <a href="/admin/orders?status=PRINTING" class="bg-indigo-500/10 border border-indigo-500/30 rounded-2xl p-4 hover:border-indigo-500 transition group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400">3. جاري الطباعة</span>
                <span class="w-2 h-2 rounded-full bg-indigo-500 animate-ping"></span>
            </div>
            <p class="text-2xl font-black text-slate-900 dark:text-white font-mono"><?= $statusCounts['PRINTING'] ?? 0 ?></p>
            <span class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 block">تعمل على طابعات الورشة</span>
        </a>

        <a href="/admin/orders?status=READY_FOR_DELIVERY" class="bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-4 hover:border-emerald-500 transition group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400">4. جاهزة للشحن</span>
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            </div>
            <p class="text-2xl font-black text-slate-900 dark:text-white font-mono"><?= $statusCounts['READY_FOR_DELIVERY'] ?? 0 ?></p>
            <span class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 block">تمت المعالجة بانتظار التسليم</span>
        </a>
    </div>

    <!-- Status Tabs Filter -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 text-xs">
        <a href="/admin/orders" class="px-4 py-2.5 rounded-xl font-bold whitespace-nowrap transition <?= $currentStatus === 'ALL' ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700' ?>">
            الكل (<?= $statusCounts['ALL'] ?? 0 ?>)
        </a>
        <a href="/admin/orders?status=PENDING_REVIEW" class="px-4 py-2.5 rounded-xl font-bold whitespace-nowrap transition <?= $currentStatus === 'PENDING_REVIEW' ? 'bg-amber-500 text-slate-950 font-black' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700' ?>">
            قيد المراجعة (<?= $statusCounts['PENDING_REVIEW'] ?? 0 ?>)
        </a>
        <a href="/admin/orders?status=APPROVED" class="px-4 py-2.5 rounded-xl font-bold whitespace-nowrap transition <?= $currentStatus === 'APPROVED' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700' ?>">
            معتمدة للطباعة (<?= $statusCounts['APPROVED'] ?? 0 ?>)
        </a>
        <a href="/admin/orders?status=PRINTING" class="px-4 py-2.5 rounded-xl font-bold whitespace-nowrap transition <?= $currentStatus === 'PRINTING' ? 'bg-indigo-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700' ?>">
            جاري الطباعة (<?= $statusCounts['PRINTING'] ?? 0 ?>)
        </a>
        <a href="/admin/orders?status=COMPLETED" class="px-4 py-2.5 rounded-xl font-bold whitespace-nowrap transition <?= $currentStatus === 'COMPLETED' ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700' ?>">
            مكتملة (<?= $statusCounts['COMPLETED'] ?? 0 ?>)
        </a>
        <a href="/admin/orders?status=READY_FOR_DELIVERY" class="px-4 py-2.5 rounded-xl font-bold whitespace-nowrap transition <?= $currentStatus === 'READY_FOR_DELIVERY' ? 'bg-teal-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700' ?>">
            جاهزة للتسليم (<?= $statusCounts['READY_FOR_DELIVERY'] ?? 0 ?>)
        </a>
        <a href="/admin/orders?status=DELIVERED" class="px-4 py-2.5 rounded-xl font-bold whitespace-nowrap transition <?= $currentStatus === 'DELIVERED' ? 'bg-green-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700' ?>">
            تم التسليم (<?= $statusCounts['DELIVERED'] ?? 0 ?>)
        </a>
    </div>

    <!-- Orders Table & Production Grid -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl overflow-hidden shadow-sm">
        <?php if (empty($orders)): ?>
            <div class="p-16 text-center">
                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-2xl flex items-center justify-center mx-auto text-slate-400 mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">لا توجد طلبات في هذه المرحلة</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">ستظهر أي طلبات جديدة يرفعها العملاء هنا تلقائياً.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="text-slate-500 dark:text-slate-400 text-xs border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/60">
                            <th class="py-4 px-6">رقم الطلب</th>
                            <th class="py-4 px-6">العميل</th>
                            <th class="py-4 px-6">النموذج / الملف المرفوع</th>
                            <th class="py-4 px-6">مواصفات الطباعة</th>
                            <th class="py-4 px-6">الكمية والوزن</th>
                            <th class="py-4 px-6">التكلفة</th>
                            <th class="py-4 px-6">الحالة</th>
                            <th class="py-4 px-6 text-center">إجراءات المهندس والماكينة</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                                <td class="py-4 px-6 font-mono font-bold text-sky-600 dark:text-sky-400">
                                    <a href="/admin/orders/<?= $order['id'] ?>" class="hover:underline flex items-center gap-1.5">
                                        <span><?= htmlspecialchars($order['order_number']) ?></span>
                                    </a>
                                    <span class="text-[10px] text-slate-400 block font-normal"><?= date('d/m/Y - h:i A', strtotime($order['created_at'])) ?></span>
                                </td>
                                
                                <td class="py-4 px-6 text-xs">
                                    <div class="font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($order['customer_name']) ?></div>
                                    <div class="text-slate-500 dark:text-slate-400 font-mono text-[11px]"><?= htmlspecialchars($order['customer_email']) ?></div>
                                </td>

                                <td class="py-4 px-6 text-xs max-w-[200px]">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-sky-100 dark:bg-sky-500/20 text-sky-700 dark:text-sky-300 shrink-0 uppercase">
                                            <?= htmlspecialchars($order['design_ext'] ?? '3D') ?>
                                        </span>
                                        <span class="font-semibold text-slate-900 dark:text-white truncate block" title="<?= htmlspecialchars($order['item_title'] ?? '') ?>">
                                            <?= htmlspecialchars($order['item_title'] ?? 'تصميم مخصص') ?>
                                        </span>
                                    </div>
                                    <?php if (!empty($order['width_mm']) && $order['width_mm'] > 0): ?>
                                        <span class="text-[10px] font-mono text-slate-400 block mt-0.5">
                                            <?= round($order['width_mm'], 1) ?>×<?= round($order['height_mm'], 1) ?>×<?= round($order['depth_mm'], 1) ?> مم (<?= round($order['volume_cm3'], 1) ?> cm³)
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="py-4 px-6 text-xs">
                                    <div class="font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($order['material_name'] ?? 'PLA') ?></div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">
                                        Infill: <strong class="text-sky-600 dark:text-sky-400"><?= $order['infill_percent'] ?>%</strong> | جودة: <?= strtoupper($order['quality']) ?>
                                    </div>
                                </td>

                                <td class="py-4 px-6 text-xs">
                                    <div class="font-bold text-slate-900 dark:text-white font-mono"><?= $order['quantity'] ?> قطع</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">
                                        <?= $order['estimated_weight_g'] ?> جم | ~<?= round($order['estimated_print_hours'], 1) ?> س
                                    </div>
                                </td>

                                <td class="py-4 px-6 font-bold text-emerald-600 dark:text-emerald-400 font-mono text-sm">
                                    <?= format_price($order['total_price']) ?>
                                </td>

                                <td class="py-4 px-6">
                                    <?= component('status-badge', ['status' => $order['status']]) ?>
                                </td>

                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Open 3D Inspector -->
                                        <a href="/admin/orders/<?= $order['id'] ?>" class="inline-flex items-center gap-1.5 text-xs bg-sky-600 hover:bg-sky-500 text-white font-bold px-3.5 py-2 rounded-xl transition shadow-sm shadow-sky-600/20" title="فحص ومعاينة النموذج في مستعرض 3D">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            <span>فحص 3D</span>
                                        </a>

                                        <!-- Direct Download for Slicer / Printer -->
                                        <?php if (!empty($order['design_file_path'])): ?>
                                            <a href="/admin/orders/<?= $order['id'] ?>/download" class="inline-flex items-center gap-1 text-xs bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-bold px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 transition" title="تحميل الملف الأصلي لبرنامج التقطيع Slicer">
                                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                <span>تحميل</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

