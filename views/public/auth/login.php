<div class="text-center mb-6">
    <h2 class="text-2xl font-black text-slate-900 dark:text-white">تسجيل الدخول</h2>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">مرحباً بك مجدداً في Printova</p>
</div>

<form action="/login" method="POST" class="space-y-4">
    <?= csrf_field() ?>

    <div>
        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5" for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required 
               class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm transition"
               placeholder="name@example.com">
    </div>

    <div>
        <div class="flex items-center justify-between mb-1.5">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300" for="password">كلمة المرور</label>
        </div>
        <input type="password" id="password" name="password" required 
               class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 text-sm transition"
               placeholder="••••••••">
    </div>

    <button type="submit" 
            class="w-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-sky-600/30 transition duration-200 mt-2">
        تسجيل الدخول
    </button>
</form>

<div class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700/60 text-center">
    <p class="text-sm text-slate-600 dark:text-slate-400">
        ليس لديك حساب بعد؟ 
        <a href="/register" class="text-sky-600 dark:text-sky-400 hover:underline font-bold transition">إنشاء حساب جديد</a>
    </p>

    <div class="mt-4 p-3 bg-slate-100 dark:bg-slate-900/60 rounded-xl border border-slate-200 dark:border-slate-700/50 text-xs text-slate-600 dark:text-slate-400 text-right">
        <p class="font-bold text-slate-700 dark:text-slate-300 mb-1">حسابات تجريبية سريعة:</p>
        <p>• Super Admin: <code class="text-amber-600 dark:text-amber-300">admin@printova.com</code> | <code>password123</code></p>
        <p>• Operation Admin: <code class="text-sky-600 dark:text-sky-300">operator@printova.com</code> | <code>password123</code></p>
        <p>• Customer: <code class="text-emerald-600 dark:text-emerald-300">customer@printova.com</code> | <code>password123</code></p>
    </div>
</div>
