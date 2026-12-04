<div class="text-center mb-6">
    <h2 class="text-2xl font-black text-slate-900 dark:text-white">إنشاء حساب جديد</h2>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">ابدأ بطباعة نماذجك وتصاميمك ثلاثية الأبعاد اليوم</p>
</div>

<form action="/register" method="POST" class="space-y-4">
    <?= csrf_field() ?>

    <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5" for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" value="<?= e(old('name')) ?>" required 
               class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm transition"
               placeholder="محمد أحمد">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5" for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required 
               class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm transition"
               placeholder="name@example.com">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5" for="phone">رقم الهاتف / الواتساب</label>
        <input type="text" id="phone" name="phone" value="<?= e(old('phone')) ?>" 
               class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm transition"
               placeholder="01012345678">
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5" for="password">كلمة المرور (6 أحرف على الأقل)</label>
        <input type="password" id="password" name="password" required 
               class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm transition"
               placeholder="••••••••">
    </div>

    <button type="submit" 
            class="w-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-sky-600/30 transition duration-200 mt-2">
        إنشاء الحساب والبدء
    </button>
</form>

<div class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700/60 text-center">
    <p class="text-sm text-slate-600 dark:text-slate-400">
        لديك حساب بالفعل؟ 
        <a href="/login" class="text-sky-600 dark:text-sky-400 hover:underline font-bold transition">تسجيل الدخول</a>
    </p>
</div>
