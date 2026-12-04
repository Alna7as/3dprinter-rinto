<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Printova — منصة خدمات الطباعة ثلاثية الأبعاد') ?></title>
    
    <!-- Anti-flicker Theme Initialization -->
    <script>
        (function() {
            const stored = localStorage.getItem('printova_theme');
            if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Tailwind CSS CDN with Dark Mode Class -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            950: '#082f49',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- JSZip for 3MF Support -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <!-- Three.js + Loaders CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/STLLoader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/OBJLoader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/PLYLoader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/3MFLoader.js"></script>

    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 antialiased flex flex-col min-h-screen selection:bg-sky-500 selection:text-white transition-colors duration-200">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-50 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Logo & Brand -->
                <div class="flex items-center gap-8">
                    <a href="/" class="flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-sky-600 to-indigo-600 flex items-center justify-center text-white shadow-md shadow-sky-500/20 group-hover:scale-105 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div>
                            <span class="text-2xl font-black tracking-tight text-slate-900 dark:text-white flex items-center gap-1">
                                PRINTOVA
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                            </span>
                            <span class="text-[10px] font-semibold text-sky-600 dark:text-sky-400 tracking-wider block -mt-1 uppercase">3D Manufacturing</span>
                        </div>
                    </a>

                    <!-- Nav Links -->
                    <nav class="hidden md:flex items-center gap-1">
                        <a href="/" class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-sky-50 dark:hover:bg-slate-800 transition">الرئيسية</a>
                        <a href="/portfolio" class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-sky-50 dark:hover:bg-slate-800 transition">معرض الأعمال</a>
                        <a href="/designs" class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-sky-50 dark:hover:bg-slate-800 transition">تصاميم جاهزة</a>
                        <a href="/services" class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-sky-50 dark:hover:bg-slate-800 transition">خدماتنا</a>
                        <a href="/about" class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-sky-50 dark:hover:bg-slate-800 transition">عن Printova</a>
                        <a href="/contact" class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-sky-50 dark:hover:bg-slate-800 transition">تواصل معنا</a>
                    </nav>
                </div>

                <!-- Right Action Buttons -->
                <div class="flex items-center gap-3">
                    
                    <!-- Theme Toggle Button (Light/Dark Mode) -->
                    <button type="button" class="theme-toggle-btn p-2.5 rounded-xl text-slate-600 dark:text-slate-300 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 shadow-sm transition" title="تبديل الوضع الليلي / النهاري" aria-label="تبديل وضع الألوان">
                        <!-- Sun Icon (Shown in Dark Mode) -->
                        <svg class="theme-icon-dark hidden w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <!-- Moon Icon (Shown in Light Mode) -->
                        <svg class="theme-icon-light w-5 h-5 text-slate-600 dark:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>

                    <div class="hidden sm:flex items-center gap-3">
                        <?php if (auth_check()): ?>
                            <?php $user = auth(); ?>
                            <div class="flex items-center gap-2">
                                <a href="<?= $user['role'] === 'SUPER_ADMIN' ? '/super-admin/dashboard' : ($user['role'] === 'ADMIN' ? '/admin/dashboard' : '/customer/dashboard') ?>" 
                                   class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 dark:bg-sky-600 dark:hover:bg-sky-500 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition shadow-sm">
                                    <svg class="w-4 h-4 text-sky-400 dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                    <span>لوحة التحكم (<?= htmlspecialchars($user['name']) ?>)</span>
                                </a>
                                <a href="/logout" class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-xl transition" title="تسجيل الخروج">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </a>
                            </div>
                        <?php else: ?>
                            <a href="/login" class="text-sm font-semibold text-slate-700 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 px-3.5 py-2.5 transition">تسجيل الدخول</a>
                            <a href="/customer/upload" class="inline-flex items-center gap-2 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-700 hover:to-blue-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition shadow-md shadow-sky-600/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                <span>ارفع تصميمك الآن</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="flex items-center md:hidden">
                        <button id="mobile-menu-btn" class="p-2 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white rounded-lg focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 pt-2 pb-6 space-y-2">
            <a href="/" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 dark:text-slate-300 hover:bg-sky-50 dark:hover:bg-slate-800">الرئيسية</a>
            <a href="/portfolio" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 dark:text-slate-300 hover:bg-sky-50 dark:hover:bg-slate-800">معرض الأعمال</a>
            <a href="/designs" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 dark:text-slate-300 hover:bg-sky-50 dark:hover:bg-slate-800">تصاميم جاهزة</a>
            <a href="/services" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 dark:text-slate-300 hover:bg-sky-50 dark:hover:bg-slate-800">خدماتنا</a>
            <a href="/about" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 dark:text-slate-300 hover:bg-sky-50 dark:hover:bg-slate-800">عن Printova</a>
            <a href="/contact" class="block px-3 py-2 rounded-lg text-base font-semibold text-slate-700 dark:text-slate-300 hover:bg-sky-50 dark:hover:bg-slate-800">تواصل معنا</a>
            
            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-col gap-2">
                <?php if (auth_check()): ?>
                    <a href="/customer/dashboard" class="w-full text-center bg-slate-900 dark:bg-sky-600 text-white py-2.5 rounded-xl font-bold">لوحة التحكم</a>
                    <a href="/logout" class="w-full text-center text-rose-600 dark:text-rose-400 py-2 font-bold">تسجيل الخروج</a>
                <?php else: ?>
                    <a href="/login" class="w-full text-center border border-slate-300 dark:border-slate-700 py-2.5 rounded-xl font-bold text-slate-700 dark:text-slate-300">تسجيل الدخول</a>
                    <a href="/customer/upload" class="w-full text-center bg-sky-600 text-white py-2.5 rounded-xl font-bold">ارفع تصميمك الآن</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <?= component('flash') ?>
        </div>
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 border-t border-slate-800 dark:border-slate-900 mt-20 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                
                <!-- Col 1: About -->
                <div class="md:col-span-1 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-sky-500 flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <span class="text-2xl font-black text-white tracking-tight">PRINTOVA</span>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-400">
                        المنصة الرقمية المتكاملة لطلب وتنفيذ خدمات الطباعة ثلاثية الأبعاد، وتصنيع النماذج الأولية والإنتاج المخصص بأعلى معايير الجودة.
                    </p>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4">روابط سريعة</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="/portfolio" class="hover:text-sky-400 transition">معرض الأعمال والمشاريع</a></li>
                        <li><a href="/designs" class="hover:text-sky-400 transition">التصاميم الجاهزة للطلب</a></li>
                        <li><a href="/customer/upload" class="hover:text-sky-400 transition">رفع وتحليل ملف 3D</a></li>
                        <li><a href="/services" class="hover:text-sky-400 transition">خدمات التصنيع والطباعة</a></li>
                    </ul>
                </div>

                <!-- Col 3: Materials & Services -->
                <div>
                    <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4">الخامات والتقنيات</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><span class="text-slate-300">PLA & PLA+</span> (دقة عالية وألوان متعددة)</li>
                        <li><span class="text-slate-300">PETG</span> (متانة ومقاومة حرارية)</li>
                        <li><span class="text-slate-300">ABS</span> (قطع ميكانيكية قوية)</li>
                        <li><span class="text-slate-300">Resin SLA</span> (تفاصيل فائقة الدقة)</li>
                    </ul>
                </div>

                <!-- Col 4: Contact -->
                <div>
                    <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4">تواصل معنا</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span><?= htmlspecialchars(get_setting('contact_phone', '+20 100 123 4567')) ?></span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span><?= htmlspecialchars(get_setting('contact_email', 'info@printova.com')) ?></span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <span><?= htmlspecialchars(get_setting('contact_address', 'القاهرة، مصر')) ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-900 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>© <?= date('Y') ?> Printova. جميع الحقوق محفوظة.</p>
                <p class="text-slate-400">بُنيت المنصة بأحدث تقنيات الـ 3D والـ WebGL</p>
            </div>
        </div>
    </footer>

    <!-- Global App JS -->
    <script src="<?= asset('js/app.js') ?>"></script>
    <script src="<?= asset('js/viewer3d.js') ?>"></script>
</body>
</html>
