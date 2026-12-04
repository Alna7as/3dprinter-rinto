<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="/portfolio" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-sky-600 mb-8 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        العودة لمعرض الأعمال
    </a>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 gap-8">
        <div class="md:col-span-7 bg-slate-100 flex items-center justify-center overflow-hidden min-h-[350px]">
            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="w-full h-full object-cover">
        </div>

        <div class="md:col-span-5 p-8 flex flex-col justify-between">
            <div>
                <span class="inline-block bg-sky-100 text-sky-800 text-xs font-bold px-3 py-1 rounded-full mb-3">
                    <?= htmlspecialchars($item['category']) ?>
                </span>
                <h1 class="text-2xl font-black text-slate-900 mb-4"><?= htmlspecialchars($item['title']) ?></h1>
                <p class="text-sm text-slate-600 leading-relaxed mb-6">
                    <?= nl2br(htmlspecialchars($item['description'] ?? '')) ?>
                </p>

                <div class="space-y-3 bg-slate-50 p-4 rounded-2xl border border-slate-200 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">الخامة المستخدمة:</span>
                        <span class="font-bold text-slate-800"><?= htmlspecialchars($item['material_used'] ?? 'PLA') ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">الأبعاد:</span>
                        <span class="font-bold text-slate-800"><?= htmlspecialchars($item['dimensions'] ?? '-') ?></span>
                    </div>
                    <?php if (!empty($item['print_time'])): ?>
                        <div class="flex justify-between">
                            <span class="text-slate-500">وقت الطباعة:</span>
                            <span class="font-bold text-slate-800"><?= htmlspecialchars($item['print_time']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100">
                <a href="/customer/upload" class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-bold py-3.5 px-6 rounded-2xl transition shadow-md shadow-sky-600/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    <span>طلب طباعة نموذج مشابه</span>
                </a>
            </div>
        </div>
    </div>
</div>
