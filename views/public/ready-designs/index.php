<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center max-w-3xl mx-auto mb-16">
        <h1 class="text-4xl font-black text-slate-900 dark:text-white mb-4">التصاميم الجاهزة للطلب الفوري</h1>
        <p class="text-base text-slate-600 dark:text-slate-400">
            مجموعة مختارة من أفضل التصاميم الوظيفية والديكورية الجاهزة للطباعة والتسليم المباشر.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($designs as $design): ?>
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl transition flex flex-col justify-between">
                <div>
                    <div class="h-60 rounded-2xl overflow-hidden mb-5 bg-slate-100 dark:bg-slate-800">
                        <img src="<?= htmlspecialchars($design['image_url']) ?>" alt="<?= htmlspecialchars($design['title']) ?>" class="w-full h-full object-cover">
                    </div>
                    <span class="text-xs font-bold text-sky-600 dark:text-sky-400 bg-sky-50 dark:bg-sky-500/10 px-2.5 py-1 rounded-lg"><?= htmlspecialchars($design['category']) ?></span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-2 mb-2"><?= htmlspecialchars($design['title']) ?></h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4 line-clamp-2"><?= htmlspecialchars($design['description'] ?? '') ?></p>
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 block">السعر الأساسي</span>
                        <span class="text-xl font-black text-slate-900 dark:text-white"><?= format_price($design['base_price']) ?></span>
                    </div>
                    <a href="/designs/<?= $design['id'] ?>" class="bg-slate-900 hover:bg-slate-800 dark:bg-sky-600 dark:hover:bg-sky-500 text-white text-xs font-bold px-5 py-3 rounded-xl transition shadow-sm">
                        عرض وتخصيص
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
