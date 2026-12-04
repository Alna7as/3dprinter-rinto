<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-black text-white">إدارة المستخدمين والمسؤولين</h1>
        <p class="text-xs text-slate-400 mt-1">إنشاء حسابات المشغلين (Admins) وإدارة حالة حسابات العملاء</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Add Admin Form -->
        <div class="lg:col-span-4 bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                <span>إنشاء حساب مسؤول جديد</span>
            </h3>

            <form action="/super-admin/users/admins" method="POST" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الاسم</label>
                    <input type="text" name="name" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:ring-2 focus:ring-indigo-500" placeholder="م. حسام الدين">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">البريد الإلكتروني</label>
                    <input type="email" name="email" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:ring-2 focus:ring-indigo-500" placeholder="admin2@printova.com">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">رقم الهاتف</label>
                    <input type="text" name="phone" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="01012345678">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">كلمة المرور</label>
                    <input type="password" name="password" required class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white" placeholder="••••••••">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5">الصلاحية (Role)</label>
                    <select name="role" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-xs text-white focus:ring-2 focus:ring-indigo-500">
                        <option value="ADMIN">Operation Admin (مراجعة وتشغيل الطلبات)</option>
                        <option value="SUPER_ADMIN">Super Admin (إدارة كاملة للنظام)</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-4 rounded-xl transition text-xs shadow-md shadow-indigo-600/20">
                    إنشاء الحساب
                </button>
            </form>
        </div>

        <!-- Users List -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Admins Table -->
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm overflow-hidden">
                <h3 class="text-base font-bold text-white mb-4">طاقم الإدارة والتشغيل (Admins)</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-right text-xs">
                        <thead>
                            <tr class="text-slate-400 border-b border-slate-700/60 pb-3">
                                <th class="py-3 px-3">الاسم</th>
                                <th class="py-3 px-3">البريد الإلكتروني</th>
                                <th class="py-3 px-3">الرتبة</th>
                                <th class="py-3 px-3">الحالة</th>
                                <th class="py-3 px-3">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/40 text-slate-300">
                            <?php foreach ($admins as $adm): ?>
                                <tr>
                                    <td class="py-3.5 px-3 font-bold text-white"><?= htmlspecialchars($adm['name']) ?></td>
                                    <td class="py-3.5 px-3 font-mono text-slate-400"><?= htmlspecialchars($adm['email']) ?></td>
                                    <td class="py-3.5 px-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold <?= $adm['role'] === 'SUPER_ADMIN' ? 'bg-amber-500/20 text-amber-400' : 'bg-sky-500/20 text-sky-400' ?>">
                                            <?= $adm['role'] ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $adm['is_active'] ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' ?>">
                                            <?= $adm['is_active'] ? 'مفعل' : 'معطل' ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3">
                                        <?php if ($adm['id'] != auth_id()): ?>
                                            <form action="/super-admin/users/<?= $adm['id'] ?>/toggle" method="POST" class="inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="text-xs font-bold <?= $adm['is_active'] ? 'text-rose-400 hover:text-rose-300' : 'text-emerald-400 hover:text-emerald-300' ?>">
                                                    <?= $adm['is_active'] ? 'تعطيل' : 'تفعيل' ?>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-[10px] text-slate-500">حسابك الحالي</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Customers Table -->
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 shadow-sm overflow-hidden">
                <h3 class="text-base font-bold text-white mb-4">قائمة العملاء المسجلين (<?= count($customers) ?>)</h3>
                <div class="overflow-x-auto max-h-[350px]">
                    <table class="w-full text-right text-xs">
                        <thead>
                            <tr class="text-slate-400 border-b border-slate-700/60 pb-3">
                                <th class="py-3 px-3">الاسم</th>
                                <th class="py-3 px-3">البريد الإلكتروني</th>
                                <th class="py-3 px-3">الهاتف</th>
                                <th class="py-3 px-3">تاريخ التسجيل</th>
                                <th class="py-3 px-3">الحالة</th>
                                <th class="py-3 px-3">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/40 text-slate-300">
                            <?php foreach ($customers as $cust): ?>
                                <tr>
                                    <td class="py-3 px-3 font-semibold text-white"><?= htmlspecialchars($cust['name']) ?></td>
                                    <td class="py-3 px-3 text-slate-400"><?= htmlspecialchars($cust['email']) ?></td>
                                    <td class="py-3 px-3 text-slate-400"><?= htmlspecialchars($cust['phone'] ?: '-') ?></td>
                                    <td class="py-3 px-3 text-slate-500 font-mono"><?= date('d/m/Y', strtotime($cust['created_at'])) ?></td>
                                    <td class="py-3 px-3">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $cust['is_active'] ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' ?>">
                                            <?= $cust['is_active'] ? 'نشط' : 'معطل' ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <form action="/super-admin/users/<?= $cust['id'] ?>/toggle" method="POST" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="text-xs font-bold <?= $cust['is_active'] ? 'text-rose-400 hover:text-rose-300' : 'text-emerald-400 hover:text-emerald-300' ?>">
                                                <?= $cust['is_active'] ? 'تعطيل' : 'تفعيل' ?>
                                            </button>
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
</div>
