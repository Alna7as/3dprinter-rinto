<div class="space-y-8 max-w-6xl mx-auto">
    
    <!-- Top Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="/admin/orders" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white mb-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                العودة لقائمة الطلبات
            </a>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-white">مراجعة الطلب: <?= htmlspecialchars($order['order_number']) ?></h1>
                <?= component('status-badge', ['status' => $order['status']]) ?>
            </div>
            <p class="text-xs text-slate-400 mt-1">تاريخ الطلب: <?= date('d/m/Y - h:i A', strtotime($order['created_at'])) ?></p>
        </div>

        <?php if (!empty($order['design_file_path'])): ?>
            <a href="/admin/orders/<?= $order['id'] ?>/download" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl border border-slate-700 transition">
                <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                <span>تحميل ملف التصميم الأصل (.<?= strtoupper($order['design_ext'] ?? 'STL') ?>)</span>
            </a>
        <?php endif; ?>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Customer Info & Specs -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- 3D WebGL Model Viewer Card (if custom design) -->
            <?php if (!empty($order['design_id'])): ?>
                <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-700/60 flex-wrap gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                                <span>معاينة وفحص النموذج ثلاثي الأبعاد (3D Model Inspector)</span>
                            </h3>
                            <span class="text-[10px] font-mono font-bold bg-sky-500/20 text-sky-400 px-2 py-0.5 rounded uppercase">
                                <?= htmlspecialchars($order['design_ext'] ?? '3D') ?>
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" id="admin-btn-wireframe" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-700 text-slate-300 transition">
                                Wireframe
                            </button>
                            <button type="button" id="admin-btn-reset" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-700 text-slate-300 transition">
                                Reset View
                            </button>
                            <a href="/admin/orders/<?= $order['id'] ?>/download" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white transition flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                <span>تحميل الأصل</span>
                            </a>
                        </div>
                    </div>

                    <div id="admin-three-canvas" class="viewer-3d-canvas h-72 rounded-2xl relative overflow-hidden bg-slate-950 flex items-center justify-center border border-slate-900"></div>

                    <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                        <span>اسم الملف: <strong class="text-slate-200"><?= htmlspecialchars($order['design_filename'] ?? 'model') ?></strong></span>
                        <span>💡 اسحب بالماوس للتدوير والتقريب والفحص الدقيق</span>
                    </div>
                </div>

                <script>
                document.addEventListener('DOMContentLoaded', () => {
                    if (typeof Printova3DViewer !== 'undefined') {
                        const adminViewer = new Printova3DViewer('admin-three-canvas', {
                            defaultColor: '<?= htmlspecialchars($order['material_color_hex'] ?? '#38bdf8') ?>',
                            backgroundColor: '#090d16',
                        });
                        adminViewer.loadModel(
                            '/customer/models/<?= $order['design_id'] ?>/stream',
                            '<?= strtolower($order['design_ext'] ?? 'stl') ?>',
                            '<?= htmlspecialchars($order['material_color_hex'] ?? '#38bdf8') ?>'
                        );

                        document.getElementById('admin-btn-wireframe')?.addEventListener('click', () => adminViewer.toggleWireframe());
                        document.getElementById('admin-btn-reset')?.addEventListener('click', () => adminViewer.resetCamera());
                    }
                });
                </script>
            <?php endif; ?>

            <!-- Customer Information Card -->
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-3">
                <h3 class="text-sm font-bold text-white pb-3 border-b border-slate-700/60 flex items-center gap-2">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>بيانات العميل</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-0.5">الاسم:</span>
                        <strong class="text-white text-sm"><?= htmlspecialchars($order['customer_name']) ?></strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">البريد الإلكتروني:</span>
                        <strong class="text-sky-400"><?= htmlspecialchars($order['customer_email']) ?></strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-0.5">الهاتف:</span>
                        <strong class="text-slate-200"><?= htmlspecialchars($order['customer_phone'] ?: 'غير محدد') ?></strong>
                    </div>
                </div>
            </div>

            <!-- Print Specifications Card -->
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-white pb-3 border-b border-slate-700/60">
                    مواصفات وإعدادات أمر الطباعة
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">الخامة واللون:</span>
                        <strong class="text-white font-bold"><?= htmlspecialchars($order['material_name'] ?? 'PLA') ?></strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">الجودة (Quality):</span>
                        <strong class="text-white font-bold"><?= strtoupper($order['quality']) ?></strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">نسبة الـ Infill:</span>
                        <strong class="text-white font-bold"><?= $order['infill_percent'] ?>%</strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">الكمية المطلوبة:</span>
                        <strong class="text-white font-bold"><?= $order['quantity'] ?> قطع</strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">الوزن التقديري:</span>
                        <strong class="text-sky-400 font-bold"><?= $order['estimated_weight_g'] ?> جم</strong>
                    </div>

                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/60">
                        <span class="text-slate-400 block mb-1">وقت الطباعة التقديري:</span>
                        <strong class="text-slate-200 font-bold"><?= format_time_hours($order['estimated_print_hours']) ?></strong>
                    </div>
                </div>

                <?php if (!empty($order['width_mm']) && $order['width_mm'] > 0): ?>
                    <div class="text-xs bg-slate-900/90 p-3 rounded-xl border border-slate-700/60 flex justify-between text-slate-400">
                        <span>الأبعاد الهندسية: <strong class="text-white"><?= $order['width_mm'] ?>×<?= $order['height_mm'] ?>×<?= $order['depth_mm'] ?> مم</strong></span>
                        <span>الحجم: <strong class="text-white"><?= $order['volume_cm3'] ?> cm³</strong></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($order['customer_notes'])): ?>
                    <div class="bg-slate-900 p-3 rounded-xl border border-slate-700/60 text-xs">
                        <span class="text-slate-400 font-bold block mb-1">ملاحظات العميل:</span>
                        <p class="text-slate-300"><?= nl2br(htmlspecialchars($order['customer_notes'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Financials Breakdown -->
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs text-slate-400 block">إجمالي السعر المعتمد</span>
                    <span class="text-3xl font-black text-emerald-400 font-mono"><?= format_price($order['total_price']) ?></span>
                </div>
                <div class="text-right text-xs text-slate-400 space-y-1">
                    <div>خامات: <?= format_price($order['material_cost']) ?></div>
                    <div>تشغيل ماكينة: <?= format_price($order['machine_cost']) ?></div>
                </div>
            </div>
        </div>

        <!-- Right: Admin Workflow Actions & Status Timeline -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Status Update Action Form -->
            <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/80 rounded-3xl p-6 shadow-xl space-y-4">
                <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60">
                    اتخاذ إجراء وتحديث الحالة الفنية
                </h3>

                <form action="/admin/orders/<?= $order['id'] ?>/status" method="POST" class="space-y-4">
                    <?= csrf_field() ?>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">تغيير حالة الطلب إلى:</label>
                        <select name="status" class="w-full p-3.5 bg-slate-900 border border-slate-700 rounded-xl text-sm font-bold text-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <option value="APPROVED" <?= $order['status'] === 'APPROVED' ? 'selected' : '' ?>>الموافقة والاعتماد للطباعة (Approve)</option>
                            <option value="PRINTING" <?= $order['status'] === 'PRINTING' ? 'selected' : '' ?>>جاري الطباعة على الماكينة (Printing)</option>
                            <option value="COMPLETED" <?= $order['status'] === 'COMPLETED' ? 'selected' : '' ?>>اكتملت الطباعة والمعالجة (Completed)</option>
                            <option value="READY_FOR_DELIVERY" <?= $order['status'] === 'READY_FOR_DELIVERY' ? 'selected' : '' ?>>جاهز للشحن والتسليم (Ready for Delivery)</option>
                            <option value="DELIVERED" <?= $order['status'] === 'DELIVERED' ? 'selected' : '' ?>>تم التسليم للعميل (Delivered)</option>
                            <option value="REQUIRES_MODIFICATION" <?= $order['status'] === 'REQUIRES_MODIFICATION' ? 'selected' : '' ?>>طلب تعديل من العميل (Request Modification)</option>
                            <option value="REJECTED" <?= $order['status'] === 'REJECTED' ? 'selected' : '' ?>>رفض الطلب (Reject)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">تعليق / ملاحظة تسجل في مسار التتبع:</label>
                        <textarea name="comment" rows="2" class="w-full p-3 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500" placeholder="مثال: تم فحص ملف الـ STL هندسياً وهو صالح للطباعة بدون دعامات..."></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">تعيين طابعة الورشة (Assign to 3D Printer):</label>
                        <select name="assigned_printer" class="w-full p-3 bg-slate-900 border border-slate-700 rounded-xl text-xs font-semibold text-slate-200 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <option value="">-- اختر الماكينة المناسبة للطلب --</option>
                            <option value="Bambu Lab X1-Carbon #01">Bambu Lab X1-Carbon #01 (سرعة عالية + ألوان متعددة)</option>
                            <option value="Bambu Lab P1S #02">Bambu Lab P1S #02 (Enclosed CoreXY)</option>
                            <option value="Creality K1 Max #03">Creality K1 Max #03 (مساحة طباعة كبيرة 300×300×300 مم)</option>
                            <option value="Prusa MK4 #04">Original Prusa MK4 #04 (دقة فائقة للأجزاء الهندسية)</option>
                            <option value="Elegoo Saturn 4 Ultra (Resin)">Elegoo Saturn 4 Ultra (12K Resin للمجسمات الدقيقة)</option>
                            <option value="Ender 3 V3 Plus #05">Ender 3 V3 Plus #05</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">ملاحظات داخلية للمهندسين (Admin Notes):</label>
                        <textarea name="admin_notes" rows="2" class="w-full p-3 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500"><?= htmlspecialchars($order['admin_notes'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-500 text-white font-bold py-3.5 px-4 rounded-xl transition shadow-md shadow-sky-600/30 text-sm">
                        تحديث حالة الطلب
                    </button>
                </form>
            </div>

            <!-- Timeline History -->
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-white pb-3 border-b border-slate-700/60 mb-5">
                    سجل التغييرات والقرارات
                </h3>

                <div class="relative pr-5 border-r-2 border-slate-700 space-y-5">
                    <?php foreach ($history as $h): ?>
                        <div class="relative">
                            <span class="absolute -right-[27px] top-1 w-3 h-3 rounded-full bg-sky-500 border-2 border-slate-900"></span>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-bold text-white"><?= htmlspecialchars($h['status']) ?></span>
                                    <span class="text-[10px] text-slate-500 font-mono"><?= date('d/m/Y h:i A', strtotime($h['created_at'])) ?></span>
                                </div>
                                <?php if (!empty($h['changer_name'])): ?>
                                    <span class="text-[10px] text-slate-400 block mb-1">بواسطة: <?= htmlspecialchars($h['changer_name']) ?> (<?= htmlspecialchars($h['changer_role']) ?>)</span>
                                <?php endif; ?>
                                <?php if (!empty($h['comment'])): ?>
                                    <p class="text-xs text-slate-300 bg-slate-900/60 p-2.5 rounded-xl border border-slate-700/50">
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
