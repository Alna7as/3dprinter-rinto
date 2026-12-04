<?php
$success = get_flash('success');
$error = get_flash('error');
$errors = get_flash('errors');
?>

<?php if ($success): ?>
    <div class="alert-box alert-auto-dismiss mb-6 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-emerald-900 dark:text-emerald-200 flex items-center justify-between shadow-sm transition-all duration-300">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-medium text-sm"><?= htmlspecialchars($success) ?></span>
        </div>
        <button type="button" class="alert-dismiss-btn text-emerald-500 hover:text-emerald-700 dark:text-emerald-400 text-lg leading-none">&times;</button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert-box mb-6 p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-rose-900 dark:text-rose-200 flex items-center justify-between shadow-sm transition-all duration-300">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-medium text-sm"><?= htmlspecialchars($error) ?></span>
        </div>
        <button type="button" class="alert-dismiss-btn text-rose-500 hover:text-rose-700 dark:text-rose-400 text-lg leading-none">&times;</button>
    </div>
<?php endif; ?>

<?php if ($errors && is_array($errors)): ?>
    <div class="alert-box mb-6 p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 text-rose-900 dark:text-rose-200 shadow-sm transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-2 font-semibold text-sm">
                <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>يرجى تصحيح الأخطاء التالية:</span>
            </div>
            <button type="button" class="alert-dismiss-btn text-rose-500 hover:text-rose-700 dark:text-rose-400 text-lg leading-none">&times;</button>
        </div>
        <ul class="list-disc list-inside text-sm space-y-1 pr-4">
            <?php foreach ($errors as $field => $errList): ?>
                <?php foreach ((array)$errList as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
