<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-black text-white">إدارة وحركة المخزون (Inventory Logs)</h1>
        <p class="text-xs text-slate-400 mt-1">تسجيل وتتبع توريد الخامات، خصم الاستهلاك التلقائي مع كل طلب، والتعديلات اليدوية.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Stock Adjustment Form -->
        <div class="lg:col-span-4 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60 flex items-center gap-2">
                <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>تسجيل حركة مخزون جديدة</span>
            </h3>

            <form action="/super-admin/inventory/adjust" method="POST" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الخامة المراد تعديلها</label>
                    <select name="material_id" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <?php foreach ($materials as $m): ?>
                            <option value="<?= $m['id'] ?>">
                                <?= htmlspecialchars($m['name']) ?> (الرصيد: <?= format_weight($m['stock_grams']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">نوع الحركة</label>
                    <select name="action_type" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="RESTOCK">توريد شحنة / إضافة رصيد (+)</option>
                        <option value="CONSUMPTION">خصم استهلاك / هدر (-)</option>
                        <option value="ADJUSTMENT">تسوية جردية (+)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الكمية بالجرام (Grams)</label>
                    <input type="number" step="1" name="grams" required min="1" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="مثال: 1000">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">سبب أو رقم إذن الحركة</label>
                    <input type="text" name="reason" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="مثال: شراء بكرة جديدة من المورد...">
                </div>

                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-500 text-white font-bold py-3 px-4 rounded-xl transition text-xs shadow-md shadow-sky-600/20">
                    تطبيق وتحديث رصيد المخزون
                </button>
            </form>
        </div>

        <!-- Inventory History Logs Table -->
        <div class="lg:col-span-8 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm overflow-hidden">
            <h3 class="text-base font-bold text-white mb-4">سجل حركة المخزون التاريخي (Audit Trail)</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead>
                        <tr class="text-slate-400 border-b border-slate-700/60 pb-3">
                            <th class="py-3 px-3">التاريخ والوقت</th>
                            <th class="py-3 px-3">الخامة</th>
                            <th class="py-3 px-3">نوع الحركة</th>
                            <th class="py-3 px-3">الكمية</th>
                            <th class="py-3 px-3">السبب / المرجع</th>
                            <th class="py-3 px-3">المستخدم</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/40 text-slate-300">
                        <?php foreach ($logs as $log): ?>
                            <tr class="hover:bg-slate-750 transition">
                                <td class="py-3 px-3 font-mono text-slate-400"><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                                <td class="py-3 px-3 font-bold text-white"><?= htmlspecialchars($log['material_name'] ?? 'خامة') ?></td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $log['change_grams'] > 0 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' ?>">
                                        <?= htmlspecialchars($log['action_type']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-mono font-bold <?= $log['change_grams'] > 0 ? 'text-emerald-400' : 'text-rose-400' ?>">
                                    <?= $log['change_grams'] > 0 ? '+' : '' ?><?= format_weight($log['change_grams']) ?>
                                </td>
                                <td class="py-3 px-3 max-w-[180px] truncate text-slate-300" title="<?= htmlspecialchars($log['reason']) ?>">
                                    <?= htmlspecialchars($log['reason']) ?>
                                </td>
                                <td class="py-3 px-3 text-slate-400"><?= htmlspecialchars($log['user_name'] ?? 'النظام') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
