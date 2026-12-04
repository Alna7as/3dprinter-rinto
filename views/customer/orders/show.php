<div class="space-y-8 max-w-5xl mx-auto">
    
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="/customer/orders" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white mb-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                العودة لقائمة الطلبات
            </a>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-white">الطلب: <?= htmlspecialchars($order['order_number']) ?></h1>
                <?= component('status-badge', ['status' => $order['status']]) ?>
            </div>
            <p class="text-xs text-slate-400 mt-1">تاريخ الإنشاء: <?= date('d/m/Y - h:i A', strtotime($order['created_at'])) ?></p>
        </div>

        <?php if ($order['status'] === 'PENDING_REVIEW'): ?>
            <form action="/customer/orders/<?= $order['id'] ?>/cancel" method="POST" onsubmit="return confirm('هل أنت متأكد من رغبتك في إلغاء هذا الطلب؟');">
                <?= csrf_field() ?>
                <button type="submit" class="bg-rose-950/60 hover:bg-rose-900 border border-rose-800/60 text-rose-300 font-bold text-xs px-4 py-2.5 rounded-xl transition">
                    إلغاء الطلب
                </button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
        
        <!-- Left Column: Order Details & Specs -->
        <div class="md:col-span-7 space-y-6">
            
            <!-- 3D WebGL Model Viewer Card (if custom design) -->
            <?php if (!empty($order['design_id'])): ?>
                <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-700/60 flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            <h3 class="text-sm font-bold text-white">معاينة ثلاثية الأبعاد للنموذج</h3>
                            <span class="text-[10px] font-mono font-bold bg-sky-500/20 text-sky-400 px-2 py-0.5 rounded uppercase">
                                <?= htmlspecialchars($order['design_ext'] ?? '3D') ?>
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" id="cust-btn-wireframe" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-700 text-slate-300 transition">
                                Wireframe
                            </button>
                            <button type="button" id="cust-btn-reset" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-700 text-slate-300 transition">
                                Reset View
                            </button>
                            <a href="/customer/models/<?= $order['design_id'] ?>/stream" download="<?= htmlspecialchars($order['design_filename'] ?? 'model') ?>" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white transition flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                <span>تحميل التصميم</span>
                            </a>
                        </div>
                    </div>

                    <div id="cust-three-canvas" class="viewer-3d-canvas h-64 rounded-2xl relative overflow-hidden bg-slate-950 flex items-center justify-center border border-slate-900"></div>

                    <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                        <span>الملف: <strong class="text-slate-200"><?= htmlspecialchars($order['design_filename'] ?? 'model') ?></strong></span>
                        <span>💡 اسحب بالماوس للتدوير والتقريب</span>
                    </div>
                </div>

                <script>
                document.addEventListener('DOMContentLoaded', () => {
                    if (typeof Printova3DViewer !== 'undefined') {
                        const custViewer = new Printova3DViewer('cust-three-canvas', {
                            defaultColor: '<?= htmlspecialchars($order['material_color_hex'] ?? '#38bdf8') ?>',
                            backgroundColor: '#090d16',
                        });
                        custViewer.loadModel(
                            '/customer/models/<?= $order['design_id'] ?>/stream',
                            '<?= strtolower($order['design_ext'] ?? 'stl') ?>',
                            '<?= htmlspecialchars($order['material_color_hex'] ?? '#38bdf8') ?>'
                        );

                        document.getElementById('cust-btn-wireframe')?.addEventListener('click', () => custViewer.toggleWireframe());
                        document.getElementById('cust-btn-reset')?.addEventListener('click', () => custViewer.resetCamera());
                    }
                });
                </script>
            <?php endif; ?>

            <!-- Item Specifications Card -->
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
                <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60">
                    مواصفات الطباعة والتصنيع
                </h3>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">اسم العنصر / الملف:</span>
                        <strong class="text-white font-semibold block truncate" title="<?= htmlspecialchars($order['design_filename'] ?? $order['ready_design_title'] ?? 'تصميم مخصص') ?>">
                            <?= htmlspecialchars($order['design_filename'] ?? $order['ready_design_title'] ?? 'تصميم مخصص') ?>
                        </strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">الخامة المحددة:</span>
                        <strong class="text-sky-400 font-semibold"><?= htmlspecialchars($order['material_name'] ?? 'PLA') ?></strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">جودة الطباعة (Quality):</span>
                        <strong class="text-white font-semibold"><?= strtoupper($order['quality']) ?></strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">نسبة الحشو (Infill):</span>
                        <strong class="text-white font-semibold"><?= $order['infill_percent'] ?>%</strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">الكمية:</span>
                        <strong class="text-white font-semibold"><?= $order['quantity'] ?> قطعة</strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">الوزن التقديري للقطعة:</span>
                        <strong class="text-white font-semibold"><?= $order['estimated_weight_g'] ?> جم</strong>
                    </div>
                </div>

                <?php if (!empty($order['width_mm']) && $order['width_mm'] > 0): ?>
                    <div class="pt-2 text-xs text-slate-400">
                        الأبعاد الهندسية: <strong class="text-slate-200"><?= $order['width_mm'] ?> × <?= $order['height_mm'] ?> × <?= $order['depth_mm'] ?> مم</strong> | الحجم: <strong class="text-slate-200"><?= $order['volume_cm3'] ?> cm³</strong>
                    </div>
                <?php endif; ?>

                <?php if (!empty($order['customer_notes'])): ?>
                    <div class="bg-slate-900/90 p-3.5 rounded-2xl border border-slate-700/60 text-xs mt-3">
                        <span class="font-bold text-slate-300 block mb-1">ملاحظاتك مع الطلب:</span>
                        <p class="text-slate-400"><?= nl2br(htmlspecialchars($order['customer_notes'])) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($order['admin_notes'])): ?>
                    <div class="bg-sky-950/60 p-3.5 rounded-2xl border border-sky-900/60 text-xs mt-3">
                        <span class="font-bold text-sky-400 block mb-1">ملاحظات المهندس المشرف:</span>
                        <p class="text-sky-200"><?= nl2br(htmlspecialchars($order['admin_notes'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Financial Pricing Snapshot Card -->
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-3">
                <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60">
                    البيانات المالية للتكلفة
                </h3>

                <div class="space-y-2 text-xs text-slate-400">
                    <div class="flex justify-between">
                        <span>تكلفة الخامة:</span>
                        <span class="font-mono text-slate-300"><?= format_price($order['material_cost']) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>تكلفة تشغيل الماكينة:</span>
                        <span class="font-mono text-slate-300"><?= format_price($order['machine_cost']) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>رسوم الإعداد الأساسية:</span>
                        <span class="font-mono text-slate-300"><?= format_price($order['base_fee']) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>الكمية:</span>
                        <span class="font-mono text-slate-300">× <?= $order['quantity'] ?></span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-700/60 flex justify-between items-center">
                    <span class="text-sm font-bold text-white">إجمالي التكلفة:</span>
                    <span class="text-2xl font-black text-emerald-400 font-mono"><?= format_price($order['total_price']) ?></span>
                </div>
            </div>
        </div>

        <!-- Right Column: Status Timeline History -->
        <div class="md:col-span-5 space-y-6">
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm">
                <h3 class="text-base font-bold text-white pb-4 border-b border-slate-700/60 mb-6 flex items-center gap-2">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>سجل تتبع ومراحل الطلب</span>
                </h3>

                <div class="relative pr-6 border-r-2 border-slate-700 space-y-6">
                    <?php foreach ($history as $h): ?>
                        <div class="relative">
                            <span class="absolute -right-[31px] top-1 w-3.5 h-3.5 rounded-full bg-sky-500 border-2 border-slate-900"></span>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-bold text-white"><?= htmlspecialchars($h['status']) ?></span>
                                    <span class="text-[10px] text-slate-500 font-mono"><?= date('d/m/Y h:i A', strtotime($h['created_at'])) ?></span>
                                </div>
                                <?php if (!empty($h['comment'])): ?>
                                    <p class="text-xs text-slate-300 leading-relaxed bg-slate-900/60 p-2.5 rounded-xl border border-slate-700/50 mt-1">
                                        <?= nl2br(htmlspecialchars($h['comment'])) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
