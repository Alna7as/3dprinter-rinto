<div class="space-y-8">
    
    <!-- Header Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Super Admin Control Center</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">نظرة عامة وإحصائيات النظام</h1>
            <p class="text-xs text-slate-400 mt-1">التحكم الكامل في الخامات، المخزون، المستخدمين، الأسعار، وإعدادات الموقع.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/super-admin/settings" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl border border-slate-700 transition">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                <span>إعدادات التسعير</span>
            </a>
            <a href="/super-admin/materials" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs px-4 py-2.5 rounded-xl transition shadow-md shadow-amber-500/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                <span>إدارة الخامات</span>
            </a>
        </div>
    </div>

    <!-- Financial & High-Level KPIs -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-emerald-950/40 to-slate-800 border border-emerald-800/40 rounded-3xl p-6 shadow-sm">
            <span class="text-xs font-bold text-emerald-400 block mb-1">إجمالي الإيرادات المؤكدة</span>
            <p class="text-3xl font-black text-white font-mono"><?= format_price($totalRevenue) ?></p>
        </div>

        <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm">
            <span class="text-xs font-bold text-sky-400 block mb-1">إجمالي الطلبات الكلية</span>
            <p class="text-3xl font-black text-white font-mono"><?= $statusCounts['ALL'] ?? 0 ?></p>
        </div>

        <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm">
            <span class="text-xs font-bold text-amber-400 block mb-1">العملاء المسجلين</span>
            <p class="text-3xl font-black text-white font-mono"><?= $totalCustomers ?></p>
        </div>

        <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm">
            <span class="text-xs font-bold text-indigo-400 block mb-1">الخامات النشطة</span>
            <p class="text-3xl font-black text-white font-mono"><?= $materialsCount ?></p>
        </div>
    </div>

    <!-- Quick Management Shortcut Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="/super-admin/materials" class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 hover:border-amber-500/50 transition group flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">الخامات والتسعير</h3>
                <p class="text-xs text-slate-400">إضافة خامات جديدة وتحديد أسعار الجرام والكثافة.</p>
            </div>
            <span class="text-xs font-bold text-amber-400 mt-4 block">إدارة الخامات ←</span>
        </a>

        <a href="/super-admin/inventory" class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 hover:border-sky-500/50 transition group flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-sky-500/10 text-sky-400 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">حركة المخزون</h3>
                <p class="text-xs text-slate-400">توريد خامات، خصم استهلاك، وسجل التدقيق التاريخي.</p>
            </div>
            <span class="text-xs font-bold text-sky-400 mt-4 block">سجل المخزون ←</span>
        </a>

        <a href="/super-admin/users" class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 hover:border-indigo-500/50 transition group flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">المستخدمين والمدراء</h3>
                <p class="text-xs text-slate-400">إنشاء حسابات مهندسين، وإدارة صلاحيات النظام.</p>
            </div>
            <span class="text-xs font-bold text-indigo-400 mt-4 block">إدارة المستخدمين ←</span>
        </a>

        <a href="/super-admin/cms/portfolio" class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 hover:border-teal-500/50 transition group flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-2xl bg-teal-500/10 text-teal-400 flex items-center justify-center mb-4 group-hover:scale-110 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">محتوى الموقع CMS</h3>
                <p class="text-xs text-slate-400">تعديل المشاريع، المنتجات الجاهزة، والخدمات.</p>
            </div>
            <span class="text-xs font-bold text-teal-400 mt-4 block">التحكم بالمحتوى ←</span>
        </a>
    </div>

    <!-- Recent Orders Snapshot -->
    <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-white">أحدث طلبات خط الإنتاج والمراجعة</h3>
                <p class="text-xs text-slate-400">متابعة فورية للطلبات الواردة من العملاء وفحص ملفات النماذج</p>
            </div>
            <a href="/admin/orders" class="text-xs font-bold text-sky-400 hover:text-sky-300">
                عرض كافة الطلبات (<?= $statusCounts['ALL'] ?? 0 ?>) ←
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">
                <thead>
                    <tr class="text-slate-400 text-xs border-b border-slate-700/60 pb-3 bg-slate-900/40">
                        <th class="py-3.5 px-4">رقم الطلب</th>
                        <th class="py-3.5 px-4">العميل</th>
                        <th class="py-3.5 px-4">الخامة</th>
                        <th class="py-3.5 px-4">الكمية</th>
                        <th class="py-3.5 px-4">التكلفة</th>
                        <th class="py-3.5 px-4">الحالة</th>
                        <th class="py-3.5 px-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/40 text-slate-300">
                    <?php foreach ($recentOrders as $order): ?>
                        <tr class="hover:bg-slate-750 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-sky-400">
                                <a href="/admin/orders/<?= $order['id'] ?>" class="hover:underline"><?= htmlspecialchars($order['order_number']) ?></a>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-white"><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-slate-300"><?= htmlspecialchars($order['material_name'] ?? 'PLA') ?></td>
                            <td class="py-3.5 px-4 font-mono text-xs"><?= $order['quantity'] ?> قطع</td>
                            <td class="py-3.5 px-4 font-bold text-emerald-400 font-mono"><?= format_price($order['total_price']) ?></td>
                            <td class="py-3.5 px-4"><?= component('status-badge', ['status' => $order['status']]) ?></td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="/admin/orders/<?= $order['id'] ?>" class="text-xs bg-sky-600 hover:bg-sky-500 text-white font-bold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        <span>فحص 3D</span>
                                    </a>
                                    <?php if (!empty($order['design_file_path'])): ?>
                                        <a href="/admin/orders/<?= $order['id'] ?>/download" class="text-xs bg-slate-700 hover:bg-slate-600 text-slate-200 font-bold px-2.5 py-1.5 rounded-lg transition" title="تحميل الملف الأصلي">
                                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
