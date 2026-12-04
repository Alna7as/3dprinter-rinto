<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-black text-white">إدارة خدمات المنصة (Services CMS)</h1>
        <p class="text-xs text-slate-400 mt-1">تعديل الخدمات المعروضة بالموقع وشرح قدرات التصنيع والطباعة</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Add Service Form -->
        <div class="lg:col-span-4 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60">
                إضافة خدمة جديدة
            </h3>

            <form action="/super-admin/cms/services" method="POST" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">اسم الخدمة</label>
                    <input type="text" name="title" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="الطباعة بالريزن فائق الدقة (SLA)">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">أيقونة الخدمة</label>
                    <input type="text" name="icon" value="cube" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الوصف المختصر</label>
                    <textarea name="short_description" rows="2" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الوصف الكامل والتفاصيل</label>
                    <textarea name="full_description" rows="4" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white"></textarea>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-4 rounded-xl transition text-xs shadow-md shadow-indigo-600/20">
                    حفظ ونشر الخدمة
                </button>
            </form>
        </div>

        <!-- Services List -->
        <div class="lg:col-span-8 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm">
            <h3 class="text-base font-bold text-white mb-4">الخدمات النشطة (<?= count($services) ?>)</h3>

            <div class="space-y-3">
                <?php foreach ($services as $srv): ?>
                    <div class="bg-slate-900 p-4 rounded-2xl border border-slate-700/60 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-white mb-1"><?= htmlspecialchars($srv['title']) ?></h4>
                            <p class="text-xs text-slate-400 line-clamp-1"><?= htmlspecialchars($srv['short_description']) ?></p>
                        </div>
                        <form action="/super-admin/cms/services/<?= $srv['id'] ?>/delete" method="POST" onsubmit="return confirm('حذف هذه الخدمة؟');">
                            <?= csrf_field() ?>
                            <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs font-bold px-3 py-1.5 rounded-lg bg-rose-950/40 border border-rose-900/60 transition">
                                حذف
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
