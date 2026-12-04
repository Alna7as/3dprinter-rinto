<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center max-w-3xl mx-auto mb-16">
        <h1 class="text-4xl font-black text-slate-900 dark:text-white mb-4">معرض الأعمال والمشاريع</h1>
        <p class="text-base text-slate-600 dark:text-slate-400">
            نماذج ومجسمات واقعية تم تصميمها وطباعتها بأعلى دقة لعملائنا في مختلف المجالات الصناعية، الطبية، والمعمارية.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php foreach ($items as $item): ?>
            <div class="bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl transition group">
                <div class="h-64 overflow-hidden relative bg-slate-100 dark:bg-slate-800">
                    <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-4 right-4 bg-slate-950/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                        <?= htmlspecialchars($item['category']) ?>
                    </span>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">
                        <a href="/portfolio/<?= $item['id'] ?>" class="hover:text-sky-600 dark:hover:text-sky-400 transition">
                            <?= htmlspecialchars($item['title']) ?>
                        </a>
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4 line-clamp-3 leading-relaxed">
                        <?= htmlspecialchars($item['description'] ?? '') ?>
                    </p>
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-2 text-xs text-slate-500 dark:text-slate-400">
                        <div>الخامة: <strong class="text-slate-800 dark:text-slate-200"><?= htmlspecialchars($item['material_used'] ?? 'PLA') ?></strong></div>
                        <div>الأبعاد: <strong class="text-slate-800 dark:text-slate-200"><?= htmlspecialchars($item['dimensions'] ?? '-') ?></strong></div>
                        <?php if (!empty($item['print_time'])): ?>
                            <div class="col-span-2 mt-1">وقت الطباعة: <strong class="text-slate-800 dark:text-slate-200"><?= htmlspecialchars($item['print_time']) ?></strong></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
