<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-black text-white">إدارة معرض الأعمال (Portfolio CMS)</h1>
        <p class="text-xs text-slate-400 mt-1">إضافة مشاريع جديدة للمعرض وتحديث التفاصيل والصور المنشورة</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Add Portfolio Item Form -->
        <div class="lg:col-span-4 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60">
                إضافة مشروع جديد للمعرض
            </h3>

            <form action="/super-admin/cms/portfolio" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">عنوان المشروع</label>
                    <input type="text" name="title" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="مجسم هندسي لمبنى تجاري">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">التصنيف (Category)</label>
                    <input type="text" name="category" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="Engineering, Art, Prototyping...">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">رابط الصورة (Image URL) أو رفع ملف</label>
                    <input type="url" name="image_url" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white mb-2" placeholder="https://images.unsplash.com/...">
                    <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-400">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">الخامة المستخدمة</label>
                        <input type="text" name="material_used" value="PLA Black" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">وقت الطباعة</label>
                        <input type="text" name="print_time" value="6 ساعات" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الأبعاد</label>
                    <input type="text" name="dimensions" value="120 × 80 × 50 مم" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">وصف المشروع</label>
                    <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white"></textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" checked class="w-4 h-4 accent-amber-500 rounded">
                    <label for="is_featured" class="text-xs text-slate-300 font-bold">عرض في الصفحة الرئيسية (Featured)</label>
                </div>

                <button type="submit" class="w-full bg-teal-600 hover:bg-teal-500 text-white font-bold py-3 px-4 rounded-xl transition text-xs shadow-md shadow-teal-600/20">
                    نشر في المعرض
                </button>
            </form>
        </div>

        <!-- Portfolio Items Grid -->
        <div class="lg:col-span-8 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm">
            <h3 class="text-base font-bold text-white mb-4">المشاريع المنشورة حالياً (<?= count($items) ?>)</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($items as $item): ?>
                    <div class="bg-slate-900 rounded-2xl overflow-hidden border border-slate-700/60 p-4 flex flex-col justify-between">
                        <div>
                            <div class="h-36 rounded-xl overflow-hidden mb-3 bg-slate-950">
                                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="w-full h-full object-cover">
                            </div>
                            <span class="text-[10px] font-bold text-sky-400"><?= htmlspecialchars($item['category']) ?></span>
                            <h4 class="text-sm font-bold text-white mt-1 mb-1 truncate"><?= htmlspecialchars($item['title']) ?></h4>
                            <p class="text-xs text-slate-400 line-clamp-2"><?= htmlspecialchars($item['description'] ?? '') ?></p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-[10px] text-slate-500"><?= htmlspecialchars($item['material_used'] ?? 'PLA') ?></span>
                            <form action="/super-admin/cms/portfolio/<?= $item['id'] ?>/delete" method="POST" onsubmit="return confirm('حذف هذا المشروع؟');">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-rose-400 hover:text-rose-300 text-xs font-bold">حذف</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
