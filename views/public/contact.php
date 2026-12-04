<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-16">
        <h1 class="text-4xl font-black text-slate-900 dark:text-white mb-4">تواصل مع فريق Printova</h1>
        <p class="text-base text-slate-600 dark:text-slate-400">
            يسعدنا استقبال استفساراتكم ومناقشة مشاريعكم الخاصة والطلبات ذات الكميات الكبيرة.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-12 items-start">
        <!-- Contact Information -->
        <div class="md:col-span-5 bg-slate-900 dark:bg-slate-900/90 text-white rounded-3xl p-8 sm:p-10 space-y-8 shadow-xl border border-slate-800">
            <div>
                <h3 class="text-2xl font-black mb-2">معلومات الاتصال</h3>
                <p class="text-sm text-slate-400">فريقنا متاح للرد على جميع الاستفسارات الفنية والتجارية.</p>
            </div>

            <div class="space-y-6 text-sm">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-sky-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">الهاتف / الواتساب</p>
                        <p class="font-bold text-white text-base mt-0.5"><?= htmlspecialchars($phone ?? '+20 100 123 4567') ?></p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-sky-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">البريد الإلكتروني</p>
                        <p class="font-bold text-white text-base mt-0.5"><?= htmlspecialchars($email ?? 'info@printova.com') ?></p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-sky-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">المقر الرئيسي</p>
                        <p class="font-bold text-white text-base mt-0.5"><?= htmlspecialchars($address ?? 'القاهرة، مصر') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="md:col-span-7 bg-white dark:bg-slate-900 rounded-3xl p-8 sm:p-10 border border-slate-200 dark:border-slate-800 shadow-sm">
            <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-6">أرسل لنا رسالة</h3>

            <form action="/contact" method="POST" class="space-y-5">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5" for="name">الاسم</label>
                        <input type="text" id="name" name="name" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5" for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5" for="message">الرسالة أو تفاصيل المشروع</label>
                    <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-sky-500" placeholder="اكتب تفاصيل استفسارك أو طلبك هنا..."></textarea>
                </div>

                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3.5 px-6 rounded-xl transition shadow-md shadow-sky-600/20">
                    إرسال الرسالة
                </button>
            </form>
        </div>
    </div>
</div>
