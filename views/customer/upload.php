<div class="space-y-8" id="upload-studio-root">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">استوديو رفع وتحليل ملفات 3D</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">ارفع نموذجك بأي صيغة ثلاثية الأبعاد لتحليله هندسياً، حساب حجمه ووزنه، ومعاينته فوراً بتقنية WebGL.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs bg-sky-50 dark:bg-sky-500/10 border border-sky-200 dark:border-sky-500/30 text-sky-700 dark:text-sky-400 px-3 py-1.5 rounded-xl font-mono font-bold shadow-sm">
                صيغ مدعومة: STL, OBJ, 3MF, STEP, STP, PLY, GLTF, GLB, GCODE
            </span>
        </div>
    </div>

    <!-- Upload Dropzone (Visible before upload) -->
    <div id="dropzone-area" class="bg-white dark:bg-slate-900/80 border-2 border-dashed border-slate-300 dark:border-slate-700 hover:border-sky-500 rounded-3xl p-8 sm:p-12 text-center transition cursor-pointer relative group shadow-sm dark:shadow-none <?= $activeDesign ? 'hidden' : '' ?>">
        <input type="file" id="file-input" accept=".stl,.obj,.3mf,.step,.stp,.ply,.gltf,.glb,.gcode,.iges,.igs,.fbx,.dae,.amf,.wrl" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
        
        <div class="max-w-xl mx-auto space-y-4">
            <div class="w-16 h-16 bg-sky-50 dark:bg-sky-500/10 border border-sky-200 dark:border-sky-500/20 text-sky-600 dark:text-sky-400 rounded-2xl flex items-center justify-center mx-auto group-hover:scale-110 transition duration-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">اسحب وأفلت ملف التصميم ثلاثي الأبعاد هنا</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">أو اضغط لتصفح الملفات من جهازك (يدعم STL, OBJ, STEP, 3MF, PLY, GLTF والمزيد — حتى 50 ميجابايت)</p>
            </div>
            <div class="inline-flex items-center gap-2 text-xs font-semibold text-sky-700 dark:text-sky-400 bg-sky-50 dark:bg-sky-950/60 px-4 py-2 rounded-xl border border-sky-200 dark:border-sky-900/60">
                <svg class="w-4 h-4 animate-spin hidden" id="upload-spinner" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span id="upload-status-text">جاهز للرفع والمعالجة الفورية</span>
            </div>
        </div>

        <!-- Progress Bar Overlay -->
        <div id="upload-progress-container" class="hidden mt-6 max-w-sm mx-auto">
            <div class="w-full bg-slate-200 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                <div id="upload-progress-bar" class="bg-sky-500 h-full w-0 transition-all duration-200"></div>
            </div>
            <p id="upload-progress-text" class="text-xs font-mono text-slate-500 dark:text-slate-400 mt-2">0%</p>
        </div>
    </div>

    <!-- 3D Studio Workspace (WebGL Viewer + Configuration Form) -->
    <div id="studio-workspace" class="grid grid-cols-1 lg:grid-cols-12 gap-8 <?= $activeDesign ? '' : 'hidden' ?>">
        
        <!-- Left: 3D WebGL Viewer & Dimensions Panel -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Three.js Canvas Container -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-4 shadow-xl relative">
                
                <!-- Viewer Top Controls -->
                <div class="flex items-center justify-between pb-3 px-2 border-b border-slate-100 dark:border-slate-800/80 mb-2 gap-2 flex-wrap">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span id="viewer-filename" class="text-xs font-bold text-slate-800 dark:text-white truncate max-w-[220px]">
                            <?= htmlspecialchars($activeDesign['original_filename'] ?? 'model.stl') ?>
                        </span>
                        <span id="viewer-format-badge" class="text-[10px] bg-sky-100 dark:bg-sky-500/20 text-sky-700 dark:text-sky-300 font-mono font-bold px-2 py-0.5 rounded uppercase">
                            <?= htmlspecialchars($activeDesign['file_extension'] ?? '3D') ?>
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" id="btn-wireframe" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition" title="تبديل الشبكة">
                            Wireframe
                        </button>
                        <button type="button" id="btn-reset-cam" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition" title="إعادة ضبط الكاميرا">
                            Reset View
                        </button>
                        <button type="button" id="btn-reupload" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/60 dark:hover:bg-rose-900/80 text-rose-600 dark:text-rose-300 border border-rose-200 dark:border-rose-800/40 transition">
                            رفع ملف آخر
                        </button>
                    </div>
                </div>

                <!-- 3D Canvas -->
                <div id="three-canvas-container" class="viewer-3d-canvas rounded-2xl relative flex items-center justify-center">
                    <!-- WebGL Canvas injected here by Three.js -->
                </div>

                <!-- Viewer Hint Footer -->
                <div class="mt-3 px-2 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                    <span>💡 انقر مع السحب للتدوير | عجلة الماوس للتقريب | انقر بزر الماوس الأيمن للتحريك (Pan)</span>
                </div>
            </div>

            <!-- Extracted Geometry Metrics -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span>الخصائص والأبعاد المستخرجة (3D Geometry Analysis)</span>
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                    <div class="bg-slate-50 dark:bg-slate-800/80 p-3.5 rounded-2xl border border-slate-200 dark:border-slate-700/60">
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block mb-1">العرض (X)</span>
                        <span id="metric-width" class="text-base font-black text-slate-900 dark:text-white font-mono"><?= $activeDesign['width_mm'] ?? 0 ?> mm</span>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-800/80 p-3.5 rounded-2xl border border-slate-200 dark:border-slate-700/60">
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block mb-1">الارتفاع (Y)</span>
                        <span id="metric-height" class="text-base font-black text-slate-900 dark:text-white font-mono"><?= $activeDesign['height_mm'] ?? 0 ?> mm</span>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-800/80 p-3.5 rounded-2xl border border-slate-200 dark:border-slate-700/60">
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block mb-1">العمق (Z)</span>
                        <span id="metric-depth" class="text-base font-black text-slate-900 dark:text-white font-mono"><?= $activeDesign['depth_mm'] ?? 0 ?> mm</span>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-800/80 p-3.5 rounded-2xl border border-slate-200 dark:border-slate-700/60">
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block mb-1">الحجم الصافي</span>
                        <span id="metric-volume" class="text-base font-black text-sky-600 dark:text-sky-400 font-mono"><?= $activeDesign['volume_cm3'] ?? 0 ?> cm³</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Print Configuration & Live Pricing Engine Form -->
        <div class="lg:col-span-5 space-y-6">
            <form id="print-config-form" action="/customer/orders" method="POST" class="space-y-6">
                <?= csrf_field() ?>

                <input type="hidden" id="hidden-design-id" name="design_id" value="<?= $activeDesign['id'] ?? 0 ?>">
                <input type="hidden" id="hidden-volume" value="<?= $activeDesign['volume_cm3'] ?? 0 ?>">
                <input type="hidden" id="hidden-weight" value="<?= $activeDesign['estimated_weight_g'] ?? 0 ?>">
                <input type="hidden" id="hidden-hours" value="1.5">

                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm space-y-5">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white pb-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <span>إعدادات وتخصيص الطباعة</span>
                        <span class="text-xs font-semibold text-sky-600 dark:text-sky-400">Step 2 / 2</span>
                    </h3>

                    <!-- Material Selector -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">نوع ولون الخامة (Material & Color)</label>
                        <select id="material-select" name="material_id" class="w-full p-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-semibold text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:outline-none transition">
                            <?php foreach ($materials as $m): ?>
                                <option value="<?= $m['id'] ?>" 
                                        data-color-hex="<?= htmlspecialchars($m['color_hex']) ?>"
                                        data-density="<?= $m['density'] ?>"
                                        data-cost="<?= $m['cost_per_gram'] ?>">
                                    <?= htmlspecialchars($m['name']) ?> (<?= htmlspecialchars($m['color']) ?>) — <?= $m['cost_per_gram'] ?> ج.م/جم
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Quality Selector -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">جودة الطباعة وسماكة الطبقات (Layer Height)</label>
                        <select id="quality-select" name="quality" class="w-full p-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-semibold text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:outline-none transition">
                            <option value="standard" selected>قياسية (Standard - 0.20mm) — التوازن المثالي</option>
                            <option value="high">عالية الدقة (High Quality - 0.12mm) — تفاصيل ناعمة جداً</option>
                            <option value="draft">سريعة (Draft - 0.28mm) — للنماذج التجريبية الأولية</option>
                        </select>
                    </div>

                    <!-- Infill Density Slider -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-slate-700 dark:text-slate-300">نسبة الملء الداخلي (Infill Density)</label>
                            <span id="infill-val-display" class="text-xs font-black text-sky-600 dark:text-sky-400 font-mono">20%</span>
                        </div>
                        <input type="range" id="infill-input" name="infill_percent" min="10" max="100" step="5" value="20" class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-lg appearance-none cursor-pointer accent-sky-500">
                        <div class="flex justify-between text-[10px] text-slate-500 dark:text-slate-400 mt-1">
                            <span>10% (خفيف واقتصادي)</span>
                            <span>50% (قوي)</span>
                            <span>100% (صلب تماماً)</span>
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">الكمية المطلوبة (Quantity)</label>
                        <div class="flex items-center gap-3">
                            <input type="number" id="quantity-input" name="quantity" min="1" max="500" value="1" class="w-32 p-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-base font-bold text-slate-900 dark:text-white text-center focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <span class="text-xs text-slate-500 dark:text-slate-400">قطعة (خصم 5% عند 5+ و 10% عند 10+)</span>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">ملاحظات أو تعليمات خاصة للمهندس</label>
                        <textarea name="customer_notes" rows="2" class="w-full p-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-sky-500 focus:outline-none" placeholder="أي تفاصيل خاصة باتجاه الطباعة، تركيب براغي، أو تشطيب..."></textarea>
                    </div>
                </div>

                <!-- Pricing & Summary Card -->
                <div class="bg-gradient-to-br from-slate-900 to-slate-950 text-white border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
                    <h3 class="text-base font-bold text-white pb-3 border-b border-slate-800">
                        ملخص التكلفة والوقت التقديري
                    </h3>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-slate-400">
                            <span>الوزن التقديري للقطعة:</span>
                            <strong id="stat-weight" class="text-white font-mono">0 جم</strong>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>وقت التشغيل التقديري:</span>
                            <strong id="stat-hours" class="text-white font-mono">-</strong>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>سعر القطعة الواحدة:</span>
                            <strong id="price-unit" class="text-white font-mono font-bold">0.00 ج.م</strong>
                        </div>
                        <div id="price-discount" class="text-emerald-400 font-bold text-[11px] hidden">
                            خصم الكمية
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block">إجمالي التكلفة التقديرية:</span>
                            <span id="price-total" class="text-2xl sm:text-3xl font-black text-emerald-400 font-mono">0.00 ج.م</span>
                        </div>

                        <button type="submit" id="btn-submit-order" class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-black text-sm px-6 py-3.5 rounded-2xl shadow-lg shadow-emerald-600/20 transition hover:scale-105">
                            إرسال الطلب للمراجعة
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let viewer = null;
    const dropzone = document.getElementById('dropzone-area');
    const fileInput = document.getElementById('file-input');
    const workspace = document.getElementById('studio-workspace');
    const spinner = document.getElementById('upload-spinner');
    const statusText = document.getElementById('upload-status-text');
    const progressBar = document.getElementById('upload-progress-bar');
    const progressContainer = document.getElementById('upload-progress-container');
    const progressText = document.getElementById('upload-progress-text');

    function getViewer() {
        if (!viewer) {
            const matSelect = document.getElementById('material-select');
            const initialHex = matSelect ? matSelect.options[matSelect.selectedIndex]?.getAttribute('data-color-hex') : '#38bdf8';
            viewer = new Printova3DViewer('three-canvas-container', {
                defaultColor: initialHex || '#38bdf8',
                backgroundColor: '#090d16',
                onModelLoaded: function(metrics) {
                    if (metrics) {
                        if (metrics.width !== undefined) document.getElementById('metric-width').textContent = metrics.width + ' mm';
                        if (metrics.height !== undefined) document.getElementById('metric-height').textContent = metrics.height + ' mm';
                        if (metrics.depth !== undefined) document.getElementById('metric-depth').textContent = metrics.depth + ' mm';
                        if (metrics.volume !== undefined) {
                            document.getElementById('metric-volume').textContent = metrics.volume + ' cm³';
                            document.getElementById('hidden-volume').value = metrics.volume;
                        }
                        if (metrics.weight !== undefined) {
                            document.getElementById('hidden-weight').value = metrics.weight;
                        }
                        if (window.PricingEngine && typeof window.PricingEngine.recalculate === 'function') {
                            window.PricingEngine.recalculate();
                        }
                    }
                }
            });
            window.active3DViewer = viewer;
        }
        return viewer;
    }

    // Initialize 3D viewer if active design already passed from server
    <?php if ($activeDesign): ?>
        requestAnimationFrame(() => {
            const v = getViewer();
            v.onWindowResize();
            v.loadModel('/customer/models/<?= $activeDesign['id'] ?>/stream', '<?= $activeDesign['file_extension'] ?? 'stl' ?>', '<?= $materials[0]['color_hex'] ?? '#38bdf8' ?>');
        });
    <?php endif; ?>

    // Dropzone Drag & Drop Events
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            dropzone.classList.add('dropzone-active');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            dropzone.classList.remove('dropzone-active');
        }, false);
    });

    dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            handleFileUpload(files[0]);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileUpload(e.target.files[0]);
        }
    });

    function handleFileUpload(file) {
        const allowedExtensions = ['stl', 'obj', '3mf', 'step', 'stp', 'ply', 'gltf', 'glb', 'gcode', 'iges', 'igs', 'fbx', 'dae', 'amf', 'wrl'];
        const ext = file.name.split('.').pop().toLowerCase();
        
        if (!allowedExtensions.includes(ext)) {
            alert('صيغة الملف غير مدعومة. يرجى اختيار ملف ثلاثي الأبعاد صالح.');
            return;
        }

        if (file.size > 50 * 1024 * 1024) {
            alert('حجم الملف يتجاوز الحد المسموح به (50 ميجابايت).');
            return;
        }

        // Show UI Loading
        spinner.classList.remove('hidden');
        statusText.textContent = `جاري قراءة ومعالجة نموذج الـ 3D (${ext.toUpperCase()})...`;
        progressContainer.classList.remove('hidden');
        progressBar.style.width = '0%';
        progressText.textContent = '0%';

        // INSTANT CLIENT-SIDE PREVIEW: Read file as ArrayBuffer and render in WebGL instantly
        const reader = new FileReader();
        reader.onload = function(ev) {
            const buffer = ev.target.result;
            const matSelect = document.getElementById('material-select');
            const colorHex = matSelect ? matSelect.options[matSelect.selectedIndex]?.getAttribute('data-color-hex') : '#38bdf8';
            
            // Switch to studio workspace immediately
            dropzone.classList.add('hidden');
            workspace.classList.remove('hidden');

            document.getElementById('viewer-filename').textContent = file.name;
            const formatBadge = document.getElementById('viewer-format-badge');
            if (formatBadge) formatBadge.textContent = ext.toUpperCase();

            // Allow DOM to compute clientWidth/clientHeight then render model
            requestAnimationFrame(() => {
                const v = getViewer();
                v.onWindowResize();
                v.loadModel(buffer, ext, colorHex);
            });
        };
        reader.readAsArrayBuffer(file);

        const btnSubmit = document.getElementById('btn-submit-order');
        if (btnSubmit) {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="inline-flex items-center gap-2"><svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> جاري رفع وحفظ النموذج...</span>';
            btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
        }

        // Upload to server in background for server-side geometry analysis & DB saving
        const formData = new FormData();
        formData.append('model_file', file);
        formData.append('_csrf_token', '<?= csrf_token() ?>');
        formData.append('csrf_token', '<?= csrf_token() ?>');

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/customer/upload/ajax', true);
        xhr.setRequestHeader('X-CSRF-TOKEN', '<?= csrf_token() ?>');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.upload.onprogress = (e) => {
            if (e.lengthComputable) {
                const percentComplete = Math.round((e.loaded / e.total) * 100);
                progressBar.style.width = percentComplete + '%';
                progressText.textContent = percentComplete + '%';
            }
        };

        xhr.onload = function() {
            spinner.classList.add('hidden');
            if (xhr.status === 200) {
                try {
                    const res = JSON.parse(xhr.responseText);
                    if (res.success) {
                        applyServerAnalysis(res.data || res.design || res);
                        if (btnSubmit) {
                            btnSubmit.disabled = false;
                            btnSubmit.textContent = 'إرسال الطلب للمراجعة';
                            btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
                        }
                    } else {
                        alert(res.message || 'حدث خطأ أثناء معالجة الملف.');
                        statusText.textContent = 'فشلت المعالجة.';
                        if (btnSubmit) {
                            btnSubmit.disabled = false;
                            btnSubmit.textContent = 'إرسال الطلب للمراجعة';
                            btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
                        }
                    }
                } catch (err) {
                    console.error('JSON parse error:', err);
                }
            } else {
                alert('فشل الرفع. كود الخطأ: ' + xhr.status + ' ' + xhr.responseText);
                statusText.textContent = 'فشل الرفع.';
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.textContent = 'إرسال الطلب للمراجعة';
                    btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
                }
            }
        };

        xhr.onerror = function() {
            spinner.classList.add('hidden');
            alert('حدث خطأ في الاتصال بالشبكة.');
            statusText.textContent = 'خطأ في الشبكة.';
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'إرسال الطلب للمراجعة';
                btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
            }
        };

        xhr.send(formData);
    }

    function applyServerAnalysis(data) {
        if (!data) return;

        // Populate hidden design ID
        const designId = data.id || (data.design && data.design.id);
        if (designId) {
            document.getElementById('hidden-design-id').value = designId;
        }
        if (data.original_filename) document.getElementById('viewer-filename').textContent = data.original_filename;
        
        if (data.width_mm !== undefined && parseFloat(data.width_mm) > 0) document.getElementById('metric-width').textContent = data.width_mm + ' mm';
        if (data.height_mm !== undefined && parseFloat(data.height_mm) > 0) document.getElementById('metric-height').textContent = data.height_mm + ' mm';
        if (data.depth_mm !== undefined && parseFloat(data.depth_mm) > 0) document.getElementById('metric-depth').textContent = data.depth_mm + ' mm';
        if (data.volume_cm3 !== undefined && parseFloat(data.volume_cm3) > 0) {
            document.getElementById('metric-volume').textContent = data.volume_cm3 + ' cm³';
            document.getElementById('hidden-volume').value = data.volume_cm3;
        }
        if (data.estimated_weight_g !== undefined && parseFloat(data.estimated_weight_g) > 0) {
            document.getElementById('hidden-weight').value = data.estimated_weight_g;
        }

        // Recalculate Live Pricing
        if (window.PricingEngine && typeof window.PricingEngine.recalculate === 'function') {
            window.PricingEngine.recalculate();
        }
    }

    // Form submit validation to guarantee design_id is set
    const printForm = document.getElementById('print-config-form');
    if (printForm) {
        printForm.addEventListener('submit', (e) => {
            const designIdVal = parseInt(document.getElementById('hidden-design-id').value || '0');
            if (designIdVal <= 0) {
                e.preventDefault();
                alert('يرجى الانتظار حتى يكتمل رفع وحفظ ملف النموذج 3D قبل إرسال الطلب.');
            }
        });
    }

    // Viewer Toolbar Buttons
    const btnWireframe = document.getElementById('btn-wireframe');
    if (btnWireframe) {
        btnWireframe.addEventListener('click', () => {
            const v = getViewer();
            if (v) v.toggleWireframe();
        });
    }

    const btnResetCam = document.getElementById('btn-reset-cam');
    if (btnResetCam) {
        btnResetCam.addEventListener('click', () => {
            const v = getViewer();
            if (v) v.resetCamera();
        });
    }

    const btnReupload = document.getElementById('btn-reupload');
    if (btnReupload) {
        btnReupload.addEventListener('click', () => {
            if (confirm('هل تريد رفع ملف آخر؟ سيتم إلغاء التخصيص الحالي.')) {
                workspace.classList.add('hidden');
                dropzone.classList.remove('hidden');
                fileInput.value = '';
                progressContainer.classList.add('hidden');
                statusText.textContent = 'جاهز للرفع والمعالجة الفورية';
            }
        });
    }

    // Color change on material select
    const matSelect = document.getElementById('material-select');
    if (matSelect) {
        matSelect.addEventListener('change', () => {
            const opt = matSelect.options[matSelect.selectedIndex];
            const hex = opt.getAttribute('data-color-hex');
            const v = getViewer();
            if (v && hex) {
                v.setModelColor(hex);
            }
        });
    }

    // Infill slider live text update
    const infillInput = document.getElementById('infill-input');
    const infillDisplay = document.getElementById('infill-val-display');
    if (infillInput && infillDisplay) {
        infillInput.addEventListener('input', () => {
            infillDisplay.textContent = infillInput.value + '%';
        });
    }
});
</script>
