<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="/designs" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-sky-600 mb-8 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        العودة لقائمة التصاميم
    </a>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 gap-8">
        <div class="md:col-span-6 bg-slate-100 flex items-center justify-center overflow-hidden min-h-[350px]">
            <img src="<?= htmlspecialchars($design['image_url']) ?>" alt="<?= htmlspecialchars($design['title']) ?>" class="w-full h-full object-cover">
        </div>

        <div class="md:col-span-6 p-8 flex flex-col justify-between">
            <form action="/customer/orders" method="POST" class="space-y-6">
                <?= csrf_field() ?>
                <input type="hidden" name="ready_design_id" value="<?= $design['id'] ?>">

                <div>
                    <span class="inline-block bg-sky-100 text-sky-800 text-xs font-bold px-3 py-1 rounded-full mb-3">
                        <?= htmlspecialchars($design['category']) ?>
                    </span>
                    <h1 class="text-2xl font-black text-slate-900 mb-2"><?= htmlspecialchars($design['title']) ?></h1>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        <?= nl2br(htmlspecialchars($design['description'] ?? '')) ?>
                    </p>
                </div>

                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">اختر نوع ولون الخامة</label>
                        <select name="material_id" class="w-full p-3 bg-slate-50 border border-slate-300 rounded-xl text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-sky-500">
                            <?php foreach ($materials as $m): ?>
                                <option value="<?= $m['id'] ?>">
                                    <?= htmlspecialchars($m['name']) ?> (<?= htmlspecialchars($m['color']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">الجودة المطلوبة</label>
                            <select name="quality" class="w-full p-3 bg-slate-50 border border-slate-300 rounded-xl text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-sky-500">
                                <option value="standard">قياسية (Standard - 0.2mm)</option>
                                <option value="high">عالية الدقة (High - 0.12mm)</option>
                                <option value="draft">سريعة (Draft - 0.28mm)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">الكمية</label>
                            <input type="number" name="quantity" value="1" min="1" max="100" class="w-full p-3 bg-slate-50 border border-slate-300 rounded-xl text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-sky-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">ملاحظات إضافية</label>
                        <textarea name="customer_notes" rows="2" class="w-full p-3 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:ring-2 focus:ring-sky-500" placeholder="أي تفاصيل ترغب بإخبارنا بها بخصوص الطلب..."></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 block">السعر المبدئي</span>
                        <span class="text-2xl font-black text-slate-900"><?= format_price($design['base_price']) ?></span>
                    </div>

                    <?php if (auth_check()): ?>
                        <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 px-8 rounded-xl transition shadow-md shadow-sky-600/20">
                            تأكيد الطلب الآن
                        </button>
                    <?php else: ?>
                        <a href="/login" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-6 rounded-xl transition text-xs">
                            سجل دخول لتأكيد الطلب
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
