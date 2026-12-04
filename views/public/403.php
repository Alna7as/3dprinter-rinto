<div class="min-h-[60vh] flex flex-col items-center justify-center text-center px-4 py-16">
    <div class="w-24 h-24 bg-rose-100 text-rose-600 rounded-3xl flex items-center justify-center text-4xl font-black mb-6 shadow-sm">
        403
    </div>
    <h1 class="text-3xl font-bold text-slate-900 mb-3"><?= htmlspecialchars($title ?? 'غير مصرح لك بالوصول') ?></h1>
    <p class="text-slate-600 max-w-md mb-8">
        <?= htmlspecialchars($message ?? 'ليس لديك الصلاحيات الكافية للوصول إلى هذا القسم.') ?>
    </p>
    <a href="/" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold px-6 py-3 rounded-xl transition shadow-sm">
        العودة للرئيسية
    </a>
</div>
