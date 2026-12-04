<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-white">إدارة الخامات والأسعار</h1>
            <p class="text-xs text-slate-400 mt-1">تحديد الخامات المتاحة للطباعة وأسعار الجرام والكثافة والحد الأدنى للمخزون</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Add New Material Form -->
        <div class="lg:col-span-4 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60 flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>إضافة خامة جديدة</span>
            </h3>

            <form action="/super-admin/materials" method="POST" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">اسم الخامة التجاري</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="مثال: PLA Matte Black">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">النوع (Type)</label>
                        <select name="type" class="w-full px-3 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:ring-2 focus:ring-amber-500">
                            <option value="PLA">PLA</option>
                            <option value="PETG">PETG</option>
                            <option value="ABS">ABS</option>
                            <option value="Resin">Resin</option>
                            <option value="TPU">TPU (مرن)</option>
                            <option value="Nylon">Nylon</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">اسم اللون</label>
                        <input type="text" name="color" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="أسود، أبيض...">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">كود اللون (HEX Color)</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="color_hex" value="#1e293b" class="h-10 w-12 bg-slate-900 border border-slate-700 rounded-xl p-1 cursor-pointer">
                        <span class="text-xs text-slate-400">يستخدم لتلوين المجسم في عارض الـ 3D</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">الكثافة (g/cm³)</label>
                        <input type="number" step="0.01" name="density" value="1.24" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">السعر للجرام (ج.م)</label>
                        <input type="number" step="0.05" name="cost_per_gram" value="1.60" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">الرصيد الابتدائي (جرام)</label>
                        <input type="number" step="10" name="stock_grams" value="1000" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1.5">حد التنبيه (جرام)</label>
                        <input type="number" step="10" name="low_stock_threshold" value="500" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white">
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" id="is_active" name="is_active" value="1" checked class="w-4 h-4 accent-amber-500 rounded">
                    <label for="is_active" class="text-xs text-slate-300 font-bold">تفعيل الخامة وإتاحتها للعملاء فوراً</label>
                </div>

                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-3 px-4 rounded-xl transition text-xs shadow-md shadow-amber-500/20">
                    حفظ وإضافة الخامة
                </button>
            </form>
        </div>

        <!-- Materials List & Editing -->
        <div class="lg:col-span-8 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm overflow-hidden">
            <h3 class="text-base font-bold text-white mb-4">قائمة الخامات المسجلة بالنظام</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead>
                        <tr class="text-slate-400 border-b border-slate-700/60 pb-3">
                            <th class="py-3 px-3">الخامة</th>
                            <th class="py-3 px-3">النوع</th>
                            <th class="py-3 px-3">اللون</th>
                            <th class="py-3 px-3">الكثافة</th>
                            <th class="py-3 px-3">السعر/جرام</th>
                            <th class="py-3 px-3">المخزون الحالي</th>
                            <th class="py-3 px-3">الحالة</th>
                            <th class="py-3 px-3">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/40 text-slate-300">
                        <?php foreach ($materials as $m): ?>
                            <tr class="hover:bg-slate-750 transition">
                                <td class="py-3.5 px-3 font-bold text-white"><?= htmlspecialchars($m['name']) ?></td>
                                <td class="py-3.5 px-3 font-mono font-bold text-sky-400"><?= htmlspecialchars($m['type']) ?></td>
                                <td class="py-3.5 px-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-3 h-3 rounded-full border border-white/20" style="background-color: <?= $m['color_hex'] ?>"></span>
                                        <span><?= htmlspecialchars($m['color']) ?></span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-3 font-mono"><?= $m['density'] ?> g/cm³</td>
                                <td class="py-3.5 px-3 font-mono font-bold text-amber-400"><?= $m['cost_per_gram'] ?> ج.م</td>
                                <td class="py-3.5 px-3 font-mono <?= $m['stock_grams'] <= $m['low_stock_threshold'] ? 'text-rose-400 font-bold' : 'text-emerald-400' ?>">
                                    <?= format_weight($m['stock_grams']) ?>
                                </td>
                                <td class="py-3.5 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $m['is_active'] ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-700 text-slate-400' ?>">
                                        <?= $m['is_active'] ? 'نشط' : 'معطل' ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-3">
                                    <form action="/super-admin/materials/<?= $m['id'] ?>/delete" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الخامة؟');" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 text-[11px] font-bold p-1">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
