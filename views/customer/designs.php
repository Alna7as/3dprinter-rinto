<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-white">تصاميمي ثلاثية الأبعاد</h1>
            <p class="text-xs text-slate-400 mt-1">جميع الملفات والنماذج التي قمت برفعها إلى منصة Printova</p>
        </div>
        <a href="/customer/upload" class="inline-flex items-center gap-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>رفع تصميم جديد</span>
        </a>
    </div>

    <?php if (empty($designs)): ?>
        <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-12 text-center text-slate-500">
            <svg class="w-16 h-16 mx-auto mb-3 opacity-30 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <p class="text-base text-slate-300 font-bold mb-1">لم تقم برفع أي تصميم ثلاثي الأبعاد بعد</p>
            <p class="text-xs text-slate-400 mb-6">ارفع ملفات STL الخاصة بك لحفظها وطلب طباعتها في أي وقت.</p>
            <a href="/customer/upload" class="bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition">
                رفع ملف 3D الآن
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($designs as $design): ?>
                <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm hover:border-sky-500/50 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[10px] uppercase font-mono font-bold bg-sky-500/20 text-sky-400 border border-sky-500/30 px-2 py-0.5 rounded-md">
                                .<?= strtoupper($design['file_extension']) ?>
                            </span>
                            <span class="text-xs text-slate-500 font-mono">
                                <?= round($design['file_size_bytes'] / 1024 / 1024, 2) ?> MB
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-white mb-3 truncate" title="<?= htmlspecialchars($design['original_filename']) ?>">
                            <?= htmlspecialchars($design['original_filename']) ?>
                        </h3>

                        <div class="bg-slate-900/80 rounded-xl p-3 border border-slate-700/60 space-y-1.5 text-xs text-slate-400">
                            <div class="flex justify-between">
                                <span>الأبعاد (X×Y×Z):</span>
                                <strong class="text-slate-200 font-mono"><?= $design['width_mm'] ?>×<?= $design['height_mm'] ?>×<?= $design['depth_mm'] ?> مم</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>الحجم:</span>
                                <strong class="text-slate-200 font-mono"><?= $design['volume_cm3'] ?> cm³</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>الوزن التقريبي:</span>
                                <strong class="text-sky-400 font-mono"><?= $design['estimated_weight_g'] ?> جم</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-700/60 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-500 font-mono"><?= date('d/m/Y', strtotime($design['created_at'])) ?></span>
                        <div class="flex items-center gap-2">
                            <a href="/customer/models/<?= $design['id'] ?>/stream" download="<?= htmlspecialchars($design['original_filename']) ?>" class="bg-slate-700 hover:bg-slate-600 text-slate-200 font-bold text-xs px-2.5 py-2 rounded-xl transition" title="تحميل الملف">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            </a>
                            <a href="/customer/upload?design_id=<?= $design['id'] ?>" class="bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs px-3.5 py-2 rounded-xl transition shadow-sm shadow-sky-600/20">
                                فتح ومعاينة 3D ←
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
