<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-3xl mx-auto mb-16">
        <h1 class="text-4xl font-black text-slate-900 dark:text-white mb-4">خدمات وحلول الطباعة ثلاثية الأبعاد</h1>
        <p class="text-base text-slate-600 dark:text-slate-400">
            نقدم منظومة تصنيع رقمي شاملة تلبي احتياجات الشركات الناشئة، المكاتب الهندسية، والعملاء الأفراد بأعلى معايير الدقة والسرعة.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <?php foreach ($services as $service): ?>
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl transition flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-3"><?= htmlspecialchars($service['title']) ?></h3>
                    <p class="text-base font-semibold text-slate-700 dark:text-slate-300 mb-4"><?= htmlspecialchars($service['short_description']) ?></p>
                    <?php if (!empty($service['full_description'])): ?>
                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mb-6"><?= nl2br(htmlspecialchars($service['full_description'])) ?></p>
                    <?php endif; ?>
                </div>

                <div class="pt-6 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <a href="/customer/upload" class="inline-flex items-center gap-2 text-sky-600 dark:text-sky-400 font-bold text-sm hover:text-sky-700 dark:hover:text-sky-300 transition">
                        <span>طلب هذه الخدمة الآن</span>
                        <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
