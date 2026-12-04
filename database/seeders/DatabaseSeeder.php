<?php

namespace Database\Seeders;

use App\Core\Database;

class DatabaseSeeder
{
    public static function run(): void
    {
        $pdo = Database::getInstance();
        $isMysql = Database::getDriver() === 'mysql';

        // 1. Create Tables
        $schemaSql = file_get_contents(__DIR__ . '/../schema.sql');
        if ($isMysql) {
            $schemaSql = str_replace('INTEGER PRIMARY KEY AUTOINCREMENT', 'BIGINT PRIMARY KEY AUTO_INCREMENT', $schemaSql);
            $schemaSql = str_replace('REAL', 'DECIMAL(12, 4)', $schemaSql);
        }

        // Split queries by semicolon and execute
        $queries = array_filter(array_map('trim', explode(';', $schemaSql)));
        foreach ($queries as $query) {
            if (!empty($query)) {
                $pdo->exec($query);
            }
        }

        // 2. Seed Users
        $usersCount = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        if ($usersCount === 0) {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role, is_active, created_at) VALUES (?, ?, ?, ?, ?, 1, datetime('now'))");
            if ($isMysql) {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role, is_active, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW())");
            }

            $passwordHash = password_hash('password123', PASSWORD_DEFAULT);

            // Super Admin
            $stmt->execute(['مدير النظام الرئيسي', 'admin@printova.com', '01000000001', $passwordHash, 'SUPER_ADMIN']);
            $superAdminId = $pdo->lastInsertId();

            // Admin
            $stmt->execute(['مهندس الإنتاج والتشغيل', 'operator@printova.com', '01000000002', $passwordHash, 'ADMIN']);

            // Customer
            $stmt->execute(['أحمد المهندس', 'customer@printova.com', '01012345678', $passwordHash, 'CUSTOMER']);
        }

        // 3. Seed Materials
        $materialsCount = (int)$pdo->query("SELECT COUNT(*) FROM materials")->fetchColumn();
        if ($materialsCount === 0) {
            $stmt = $pdo->prepare("INSERT INTO materials (name, type, color, color_hex, density, cost_per_gram, stock_grams, low_stock_threshold, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
            $materials = [
                ['PLA Premium Black', 'PLA', 'أسود غير لامع', '#18181b', 1.24, 1.60, 5000, 1000],
                ['PLA Pure White', 'PLA', 'أبيض ناصع', '#f8fafc', 1.24, 1.60, 4500, 1000],
                ['PLA Signal Red', 'PLA', 'أحمر قرمزي', '#ef4444', 1.24, 1.70, 2500, 500],
                ['PLA Royal Blue', 'PLA', 'أزرق ملكي', '#2563eb', 1.24, 1.70, 3000, 500],
                ['PETG Ultra Black', 'PETG', 'أسود كربوني', '#0f172a', 1.27, 2.10, 3500, 800],
                ['PETG Translucent Clear', 'PETG', 'شفاف كرستالي', '#e2e8f0', 1.27, 2.20, 2000, 500],
                ['ABS Industrial Gray', 'ABS', 'رمادي صناعي', '#64748b', 1.04, 1.90, 1800, 500],
                ['Resin High Detail Gray', 'Resin', 'رمادي عالي الدقة', '#475569', 1.15, 3.80, 1200, 300],
            ];

            foreach ($materials as $m) {
                $stmt->execute($m);
                $matId = $pdo->lastInsertId();
                // Log initial stock
                $pdo->prepare("INSERT INTO inventory_logs (material_id, change_grams, action_type, reason, created_by) VALUES (?, ?, 'RESTOCK', 'رصيد افتتاحي أولي للمخزون', 1)")
                    ->execute([$matId, $m[6]]);
            }
        }

        // 4. Seed Settings
        $settingsCount = (int)$pdo->query("SELECT COUNT(*) FROM settings")->fetchColumn();
        if ($settingsCount === 0) {
            $settings = [
                ['machine_hour_rate', '65.00', 'pricing'],
                ['base_service_fee', '35.00', 'pricing'],
                ['profit_margin_percent', '30.00', 'pricing'],
                ['minimum_order_price', '50.00', 'pricing'],
                ['default_print_speed_mm_s', '60', 'pricing'],
                ['site_title', 'Printova — منصة الطباعة ثلاثية الأبعاد الاحترافية', 'general'],
                ['site_tagline', 'حوّل أفكارك وتصاميمك الرقمية إلى مجسمات واقعية بدقة فائقة وجودة استثنائية.', 'general'],
                ['site_about', 'Printova هي منصة رائدة متخصصة في خدمات الطباعة ثلاثية الأبعاد، وتصنيع النماذج الأولية الصناعية والقطع المخصصة بأحدث التقنيات وأفضل الخامات العالمية.', 'website'],
                ['contact_phone', '+20 100 123 4567', 'contact'],
                ['contact_email', 'info@printova.com', 'contact'],
                ['contact_address', 'القاهرة الجديدة، التجمع الخامس، مصر', 'contact'],
                ['contact_whatsapp', '+201001234567', 'contact'],
            ];

            $stmt = $pdo->prepare("INSERT INTO settings (key_name, value, group_name) VALUES (?, ?, ?)");
            foreach ($settings as $s) {
                $stmt->execute($s);
            }
        }

        // 5. Seed Services
        $servicesCount = (int)$pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
        if ($servicesCount === 0) {
            $services = [
                ['الطباعة ثلاثية الأبعاد المخصصة', 'cube', 'طباعة تصاميمك وملفات STL بدقة متناهية وخامات متعددة تناسب مختلف الاستخدامات.', 'خدمة شاملة تتيح لك رفع أي ملف ثلاثي الأبعاد واختيار نوع الخامة (PLA, PETG, ABS, Resin) مع معاينة مباشرة وتكلفة تقديرية فورية.', 1],
                ['النماذج الأولية السريعة (Rapid Prototyping)', 'lightning', 'تحويل أفكار المهندسين والمبتكرين إلى نماذج ملموسة لاختبار الملاءمة والوظيفة بأسرع وقت.', 'نساعد الشركات الناشئة والمكاتب الهندسية في تقليل وقت وتكلفة البحث والتطوير عبر إنتاج نماذج وظيفية سريعة.', 2],
                ['الإنتاج بالدفعات الصغيرة (Small Batch)', 'layers', 'إنتاج كميات محدودة من القطع البديلة أو المنتجات النهائية بجودة تصنيع متسقة.', 'حل اقتصادي ومرن يلغي الحاجة إلى قوالب الحقن باهظة الثمن في بدايات المنتجات أو عند طلب كميات محددة.', 3],
                ['النمذجة والتصميم الهندسي 3D CAD', 'pencil', 'فريق هندسي متخصص لتحويل أفكارك ورسوماتك إلى نماذج 3D احترافية قابلة للطباعة.', 'إذا لم يكن لديك ملف 3D جاهز، يقوم خبراؤنا بالرسم والتعديل والمعالجة لضمان أفضل نتيجة طباعة.', 4],
            ];

            $stmt = $pdo->prepare("INSERT INTO services (title, icon, short_description, full_description, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
            foreach ($services as $srv) {
                $stmt->execute($srv);
            }
        }

        // 6. Seed Portfolio
        $portfolioCount = (int)$pdo->query("SELECT COUNT(*) FROM portfolio_items")->fetchColumn();
        if ($portfolioCount === 0) {
            $portfolio = [
                ['نموذج أولي لجهاز قياس ذكي (IoT Case)', 'iot-smart-device-case', 'Engineering', 'تصنيع علبة خارجية متينة لجهاز إنترنت الأشياء بفتحات دقيقة للمنافذ والشاشات.', 'PETG Black', '6 ساعات', '140 × 90 × 45 مم', 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80', 1, 1, 1],
                ['مجسم معماري لبرج حديث مصغر', 'modern-architectural-tower', 'Architecture', 'طباعة تفاصيل دقيقة للغاية لمجسم هندسي معماري تم تسليمه لمكتب استشاري.', 'PLA Pure White', '14 ساعة', '120 × 120 × 280 مم', 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=800&q=80', 1, 1, 2],
                ['تروس ميكانيكية وقطع غيار صناعية', 'industrial-mechanical-gears', 'Custom Parts', 'قطع ميكانيكية بديلة مقاومة للاحتكاك والحرارة لخطوط التعبئة والتغليف.', 'ABS Industrial Gray', '4.5 ساعات', '85 × 85 × 30 مم', 'https://images.unsplash.com/photo-1537462715879-360eeb61a0ad?auto=format&fit=crop&w=800&q=80', 1, 1, 3],
                ['تحفة فنية ومجسم إضاءة ديكوري', 'geometric-art-lamp-shade', 'Art & Decor', 'غطاء إضاءة هندسي فني يسمح بتوزيع مذهل للضوء والظلال في الديكورات العصرية.', 'PLA Signal Red', '8 ساعات', '150 × 150 × 160 مم', 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=800&q=80', 0, 1, 4],
            ];

            $stmt = $pdo->prepare("INSERT INTO portfolio_items (title, slug, category, description, material_used, print_time, dimensions, image_url, is_featured, is_published, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($portfolio as $p) {
                $stmt->execute($p);
            }
        }

        // 7. Seed Ready Designs
        $readyDesignsCount = (int)$pdo->query("SELECT COUNT(*) FROM ready_designs")->fetchColumn();
        if ($readyDesignsCount === 0) {
            $readyDesigns = [
                ['حامل مكتب مريح للهاتف والتابلت', 'ergonomic-phone-tablet-stand', 'Desk Accessories', 'حامل قوي وثابت بزاوية رؤية مثالية وممرات لتمرير كابل الشحن بسهولة.', 95.00, 'https://images.unsplash.com/photo-1586775490184-b79f0621891f?auto=format&fit=crop&w=800&q=80', '110 × 75 × 90 مم', 'PLA', 1, 1],
                ['منظم كابلات وسماعات مكتبي ممغنط', 'magnetic-cable-organizer', 'Organization', 'حل عملي وأنيق لترتيب جميع أسلاك الشحن وتجنب الفوضى على مكتب العمل.', 65.00, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=800&q=80', '60 × 60 × 25 مم', 'PLA', 1, 2],
                ['طقم شطرنج هندسي مينيمالست', 'minimalist-geometric-chess-set', 'Games & Art', 'قطع شطرنج بتصميم عصري فائق الجمال يجمع بين بساطة الخطوط ودقة التفاصيل.', 320.00, 'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?auto=format&fit=crop&w=800&q=80', '250 × 250 × 60 مم', 'PLA Premium Black', 1, 3],
            ];

            $stmt = $pdo->prepare("INSERT INTO ready_designs (title, slug, category, description, base_price, image_url, dimensions, default_material, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($readyDesigns as $rd) {
                $stmt->execute($rd);
            }
        }
    }
}
