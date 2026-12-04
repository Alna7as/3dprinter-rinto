<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-black text-white">الملف الشخصي</h1>
        <p class="text-xs text-slate-400 mt-1">تحديث معلومات الاتصال وكلمة المرور الخاصة بحسابك</p>
    </div>

    <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 sm:p-8 shadow-sm">
        <form action="/customer/profile" method="POST" class="space-y-5">
            <?= csrf_field() ?>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5" for="name">الاسم الكامل</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required 
                       class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5" for="email">البريد الإلكتروني</label>
                <input type="email" id="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled 
                       class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-slate-500 text-sm cursor-not-allowed">
                <span class="text-[10px] text-slate-500 mt-1 block">لا يمكن تغيير البريد الإلكتروني الرئيسي للحساب.</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 mb-1.5" for="phone">رقم الهاتف / الواتساب</label>
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" 
                       class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <div class="pt-4 border-t border-slate-700/60">
                <label class="block text-xs font-bold text-slate-300 mb-1.5" for="new_password">كلمة المرور الجديدة (اختياري)</label>
                <input type="password" id="new_password" name="new_password" placeholder="اتركها فارغة إذا كنت لا تريد التغيير" 
                       class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3.5 px-6 rounded-xl transition shadow-md shadow-sky-600/20 text-sm">
                    حفظ التغييرات
                </button>
            </div>
        </form>
    </div>
</div>
