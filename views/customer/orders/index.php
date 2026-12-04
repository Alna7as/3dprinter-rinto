<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">طلباتي وتصاميمي ثلاثية الأبعاد</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">تتبع مسار تصنيع طلباتك، معاينة النماذج 3D، ومراجعة تفاصيل التكلفة والمواصفات.</p>
        </div>
        <a href="/customer/upload" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-md shadow-sky-600/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>رفع تصميم جديد</span>
        </a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-16 text-center shadow-sm">
            <div class="w-16 h-16 bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <h3 class="text-lg text-slate-900 dark:text-white font-bold mb-1">لا توجد لديك طلبات حتى الآن</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-6 max-w-sm mx-auto">ارفع ملفك ثلاثي الأبعاد الآن بأي صيغة لتحليله هندسياً وطلب طباعته بجودة احترافية.</p>
            <a href="/customer/upload" class="bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs px-6 py-3 rounded-xl transition shadow-md shadow-sky-600/20">
                رفع تصميم وبدء طلب جديد
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="text-slate-500 dark:text-slate-400 text-xs border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/60">
                            <th class="py-4 px-6">رقم الطلب</th>
                            <th class="py-4 px-6">التصميم المرفوع</th>
                            <th class="py-4 px-6">الخامة واللون</th>
                            <th class="py-4 px-6">الكمية</th>
                            <th class="py-4 px-6">التكلفة</th>
                            <th class="py-4 px-6">تاريخ الإنشاء</th>
                            <th class="py-4 px-6">حالة الطلب</th>
                            <th class="py-4 px-6 text-center">المعاينة والتتبع</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                                <td class="py-4 px-6 font-mono font-bold text-sky-600 dark:text-sky-400">
                                    <a href="/customer/orders/<?= $order['id'] ?>" class="hover:underline"><?= htmlspecialchars($order['order_number']) ?></a>
                                </td>
                                
                                <td class="py-4 px-6 text-xs max-w-[220px]">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-sky-100 dark:bg-sky-500/20 text-sky-700 dark:text-sky-300 shrink-0 uppercase">
                                            <?= htmlspecialchars($order['design_ext'] ?? '3D') ?>
                                        </span>
                                        <span class="font-bold text-slate-900 dark:text-white truncate block" title="<?= htmlspecialchars($order['design_title'] ?? '') ?>">
                                            <?= htmlspecialchars($order['design_title'] ?? 'تصميم 3D') ?>
                                        </span>
                                    </div>
                                    <?php if (!empty($order['width_mm']) && $order['width_mm'] > 0): ?>
                                        <span class="text-[10px] font-mono text-slate-400 block mt-0.5">
                                            <?= round($order['width_mm'], 1) ?>×<?= round($order['height_mm'], 1) ?>×<?= round($order['depth_mm'], 1) ?> مم (<?= round($order['volume_cm3'], 1) ?> cm³)
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="py-4 px-6 text-xs">
                                    <div class="flex items-center gap-1.5 font-bold text-slate-900 dark:text-white">
                                        <?php if (!empty($order['material_color_hex'])): ?>
                                            <span class="w-2.5 h-2.5 rounded-full border border-slate-300 dark:border-slate-700 shrink-0" style="background-color: <?= htmlspecialchars($order['material_color_hex']) ?>;"></span>
                                        <?php endif; ?>
                                        <span><?= htmlspecialchars($order['material_name'] ?? 'PLA') ?></span>
                                    </div>
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Infill: <?= $order['infill_percent'] ?>% | <?= strtoupper($order['quality']) ?></span>
                                </td>

                                <td class="py-4 px-6 font-mono text-xs">
                                    <strong class="text-slate-900 dark:text-white"><?= $order['quantity'] ?></strong> قطعة
                                    <span class="text-[10px] text-slate-400 block font-normal"><?= $order['estimated_weight_g'] ?> جم</span>
                                </td>

                                <td class="py-4 px-6 font-bold text-emerald-600 dark:text-emerald-400 font-mono text-sm">
                                    <?= format_price($order['total_price']) ?>
                                </td>

                                <td class="py-4 px-6 text-xs text-slate-500 dark:text-slate-400">
                                    <?= date('d/m/Y', strtotime($order['created_at'])) ?>
                                    <span class="text-[10px] block font-mono text-slate-400"><?= date('h:i A', strtotime($order['created_at'])) ?></span>
                                </td>

                                <td class="py-4 px-6">
                                    <?= component('status-badge', ['status' => $order['status']]) ?>
                                </td>

                                <td class="py-4 px-6 text-center">
                                    <a href="/customer/orders/<?= $order['id'] ?>" class="inline-flex items-center gap-1.5 text-xs bg-sky-600 hover:bg-sky-500 text-white font-bold px-3.5 py-2 rounded-xl transition shadow-sm shadow-sky-600/20">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        <span>معاينة 3D والتتبع</span>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

