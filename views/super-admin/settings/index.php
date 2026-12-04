<div class="space-y-8 max-w-4xl mx-auto">
    <div>
        <h1 class="text-2xl font-black text-white">إعدادات النظام ومعادلات التسعير</h1>
        <p class="text-xs text-slate-400 mt-1">تعديل بارامترات التسعير الديناميكي ومعلومات التواصل وإعدادات المنصة الأساسية</p>
    </div>

    <form action="/super-admin/settings" method="POST" class="space-y-8">
        <?= csrf_field() ?>

        <!-- Pricing Engine Parameters -->
        <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>معاملات محرك التسعير (Dynamic Pricing Engine Settings)</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs">
                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">سعر ساعة تشغيل الماكينة (ج.م / ساعة)</label>
                    <input type="number" step="1" name="machine_hour_rate" value="<?= htmlspecialchars($settings['pricing']['machine_hour_rate'] ?? '65.00') ?>" required 
                           class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white font-mono focus:ring-2 focus:ring-amber-500">
                    <span class="text-[10px] text-slate-400 mt-1 block">تغطي استهلاك الكهرباء وإهلاك الماكينة والصيانة.</span>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">رسوم الخدمة والتجهيز الأساسية (ج.م)</label>
                    <input type="number" step="1" name="base_service_fee" value="<?= htmlspecialchars($settings['pricing']['base_service_fee'] ?? '35.00') ?>" required 
                           class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white font-mono focus:ring-2 focus:ring-amber-500">
                    <span class="text-[10px] text-slate-400 mt-1 block">رسوم ثابتة لكل أمر شغل تغطي الإعداد والمعالجة الأولية.</span>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">نسبة هامش الربح الإجمالي (%)</label>
                    <input type="number" step="1" name="profit_margin_percent" value="<?= htmlspecialchars($settings['pricing']['profit_margin_percent'] ?? '30.00') ?>" required 
                           class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white font-mono focus:ring-2 focus:ring-amber-500">
                    <span class="text-[10px] text-slate-400 mt-1 block">تضاف فوق إجمالي التكلفة (خامات + تشغيل + إعداد).</span>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">الحد الأدنى لقيمة أي طلب (ج.م)</label>
                    <input type="number" step="1" name="minimum_order_price" value="<?= htmlspecialchars($settings['pricing']['minimum_order_price'] ?? '50.00') ?>" required 
                           class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white font-mono focus:ring-2 focus:ring-amber-500">
                    <span class="text-[10px] text-slate-400 mt-1 block">أقل سعر يمكن أن يظهر للعميل لأي قطعة.</span>
                </div>
            </div>
        </div>

        <!-- Contact & General Information -->
        <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="text-base font-bold text-white pb-3 border-b border-slate-700/60">
                بيانات التواصل والموقع العام
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs">
                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">عنوان المنصة الرئيسي</label>
                    <input type="text" name="site_title" value="<?= htmlspecialchars($settings['general']['site_title'] ?? 'Printova — منصة الطباعة ثلاثية الأبعاد') ?>" required 
                           class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white">
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">رقم هاتف التواصل والواتساب</label>
                    <input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact']['contact_phone'] ?? '+20 100 123 4567') ?>" required 
                           class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white">
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">البريد الإلكتروني الرسمي</label>
                    <input type="email" name="contact_email" value="<?= htmlspecialchars($settings['contact']['contact_email'] ?? 'info@printova.com') ?>" required 
                           class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white">
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1.5">عنوان المقر / الورشة</label>
                    <input type="text" name="contact_address" value="<?= htmlspecialchars($settings['contact']['contact_address'] ?? 'القاهرة، مصر') ?>" required 
                           class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white">
                </div>
            </div>

            <div class="text-xs">
                <label class="block font-bold text-slate-300 mb-1.5">عن المنصة (About Text)</label>
                <textarea name="site_about" rows="3" class="w-full px-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white"><?= htmlspecialchars($settings['website']['site_about'] ?? '') ?></textarea>
            </div>
        </div>

        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-black py-4 px-6 rounded-2xl transition shadow-lg shadow-amber-500/20 text-sm">
            حفظ وتحديث جميع الإعدادات فوراً
        </button>
    </form>
</div>
