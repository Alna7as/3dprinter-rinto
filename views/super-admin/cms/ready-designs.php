<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-black text-white">إدارة التصاميم الجاهزة (Ready Designs CMS)</h1>
        <p class="text-xs text-slate-400 mt-1">إضافة وتعديل التصاميم المعروضة للطلب المباشر في المتجر</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Add Ready Design Form -->
        <div class="lg:col-span-4 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60">
                إضافة تصميم جاهز جديد
            </h3>

            <form action="/super-admin/cms/ready-designs" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">اسم التصميم</label>
                    <input type="text" name="title" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="حامل هاتف بتصميم عصري">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">التصنيف</label>
                    <input type="text" name="category" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="Desk, Accessories, Gadgets...">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">السعر الأساسي (ج.م)</label>
                    <input type="number" step="1" name="base_price" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="120.00">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">رابط الصورة (Image URL) أو رفع ملف</label>
                    <input type="url" name="image_url" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white mb-2" placeholder="https://images.unsplash.com/...">
                    <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-400">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الأبعاد التقريبية</label>
                    <input type="text" name="dimensions" value="100 × 70 × 80 مم" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الوصف</label>
                    <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white"></textarea>
                </div>

                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-500 text-white font-bold py-3 px-4 rounded-xl transition text-xs shadow-md shadow-sky-600/20">
                    نشر التصميم الجاهز
                </button>
            </form>
        </div>

        <!-- Ready Designs Grid -->
        <div class="lg:col-span-8 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm">
            <h3 class="text-base font-bold text-white mb-4">التصاميم الجاهزة المتاحة للطلب (<?= count($designs) ?>)</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($designs as $design): ?>
                    <div class="bg-slate-900 rounded-2xl overflow-hidden border border-slate-700/60 p-4 flex flex-col justify-between">
                        <div>
                            <div class="h-36 rounded-xl overflow-hidden mb-3 bg-slate-950">
                                <img src="<?= htmlspecialchars($design['image_url']) ?>" alt="<?= htmlspecialchars($design['title']) ?>" class="w-full h-full object-cover">
                            </div>
                            <span class="text-[10px] font-bold text-sky-400"><?= htmlspecialchars($design['category']) ?></span>
                            <h4 class="text-sm font-bold text-white mt-1 mb-1 truncate"><?= htmlspecialchars($design['title']) ?></h4>
                            <p class="text-xs text-slate-400 line-clamp-2"><?= htmlspecialchars($design['description'] ?? '') ?></p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
                            <span class="text-sm font-black text-emerald-400 font-mono"><?= format_price($design['base_price']) ?></span>
                            <form action="/super-admin/cms/ready-designs/<?= $design['id'] ?>/delete" method="POST" onsubmit="return confirm('حذف هذا التصميم؟');">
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
