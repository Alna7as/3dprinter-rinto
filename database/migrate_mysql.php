<?php

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/Core/Dotenv.php';
\App\Core\Dotenv::load(BASE_PATH . '/.env');

$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$port = $_ENV['DB_PORT'] ?? '3306';
$database = $_ENV['DB_DATABASE'] ?? 'printova_db';
$username = $_ENV['DB_USERNAME'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? '';

echo "=== Printova MySQL Migration ===\n";
echo "Connecting to MySQL server at {$host}:{$port}...\n";

try {
    $serverPdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "✔ Connected to MySQL server successfully.\n";

    // 1. Create Database
    echo "Creating database `{$database}` if it does not exist...\n";
    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "✔ Database `{$database}` is ready.\n";

    // 2. Connect to the specific database
    $mysqlPdo = new PDO("mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // 3. Create Tables
    echo "Creating MySQL tables...\n";
    $tables = [
        "CREATE TABLE IF NOT EXISTS `users` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(150) NOT NULL,
            `email` VARCHAR(191) NOT NULL UNIQUE,
            `phone` VARCHAR(50) NULL,
            `password` VARCHAR(255) NOT NULL,
            `role` VARCHAR(50) NOT NULL DEFAULT 'CUSTOMER',
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `materials` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `type` VARCHAR(50) NOT NULL DEFAULT 'PLA',
            `color` VARCHAR(50) NOT NULL,
            `color_hex` VARCHAR(20) NOT NULL DEFAULT '#1e293b',
            `density` DECIMAL(12, 4) NOT NULL DEFAULT 1.2400,
            `cost_per_gram` DECIMAL(12, 4) NOT NULL DEFAULT 1.5000,
            `stock_grams` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `low_stock_threshold` DECIMAL(12, 4) NOT NULL DEFAULT 500.0000,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `inventory_logs` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `material_id` BIGINT NOT NULL,
            `change_grams` DECIMAL(12, 4) NOT NULL,
            `action_type` VARCHAR(50) NOT NULL,
            `reason` VARCHAR(255) NOT NULL,
            `created_by` BIGINT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
            FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `designs` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `user_id` BIGINT NOT NULL,
            `original_filename` VARCHAR(255) NOT NULL,
            `storage_filename` VARCHAR(255) NOT NULL,
            `file_path` VARCHAR(255) NOT NULL,
            `file_extension` VARCHAR(20) NOT NULL,
            `file_size_bytes` BIGINT NOT NULL DEFAULT 0,
            `width_mm` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `height_mm` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `depth_mm` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `volume_cm3` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `estimated_weight_g` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `status` VARCHAR(50) NOT NULL DEFAULT 'active',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `ready_designs` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(200) NOT NULL,
            `slug` VARCHAR(200) NOT NULL UNIQUE,
            `category` VARCHAR(100) NOT NULL,
            `description` TEXT NULL,
            `base_price` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `image_url` VARCHAR(255) NOT NULL,
            `model_file_path` VARCHAR(255) NULL,
            `dimensions` VARCHAR(100) NULL,
            `default_material` VARCHAR(100) NOT NULL DEFAULT 'PLA',
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `orders` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `order_number` VARCHAR(50) NOT NULL UNIQUE,
            `user_id` BIGINT NOT NULL,
            `design_id` BIGINT NULL,
            `ready_design_id` BIGINT NULL,
            `material_id` BIGINT NOT NULL,
            `color` VARCHAR(50) NOT NULL DEFAULT 'Default',
            `quality` VARCHAR(50) NOT NULL DEFAULT 'standard',
            `infill_percent` INT NOT NULL DEFAULT 20,
            `quantity` INT NOT NULL DEFAULT 1,
            `width_mm` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `height_mm` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `depth_mm` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `volume_cm3` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `estimated_weight_g` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `estimated_print_hours` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `material_cost` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `machine_cost` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `base_fee` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `profit_margin_amount` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `total_price` DECIMAL(12, 4) NOT NULL DEFAULT 0.0000,
            `customer_notes` TEXT NULL,
            `admin_notes` TEXT NULL,
            `status` VARCHAR(50) NOT NULL DEFAULT 'PENDING_REVIEW',
            `reviewed_by` BIGINT NULL,
            `reviewed_at` DATETIME NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`) ON DELETE SET NULL,
            FOREIGN KEY (`ready_design_id`) REFERENCES `ready_designs` (`id`) ON DELETE SET NULL,
            FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE RESTRICT,
            FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `order_status_histories` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `order_id` BIGINT NOT NULL,
            `status` VARCHAR(50) NOT NULL,
            `comment` TEXT NULL,
            `changed_by` BIGINT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
            FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `portfolio_items` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(200) NOT NULL,
            `slug` VARCHAR(200) NOT NULL UNIQUE,
            `category` VARCHAR(100) NOT NULL,
            `description` TEXT NULL,
            `material_used` VARCHAR(100) NULL,
            `print_time` VARCHAR(50) NULL,
            `dimensions` VARCHAR(100) NULL,
            `image_url` VARCHAR(255) NOT NULL,
            `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
            `is_published` TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `services` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(150) NOT NULL,
            `icon` VARCHAR(100) NOT NULL DEFAULT 'cube',
            `short_description` TEXT NOT NULL,
            `full_description` TEXT NULL,
            `sort_order` INT NOT NULL DEFAULT 0,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",

        "CREATE TABLE IF NOT EXISTS `settings` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `key_name` VARCHAR(100) NOT NULL UNIQUE,
            `value` TEXT NULL,
            `group_name` VARCHAR(50) NOT NULL DEFAULT 'general',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
    ];

    foreach ($tables as $sql) {
        $mysqlPdo->exec($sql);
    }
    echo "✔ All tables created successfully.\n";

    // 4. Data Migration from SQLite if exists
    $sqlitePath = BASE_PATH . '/' . ($_ENV['DB_SQLITE_PATH'] ?? 'storage/database/database.sqlite');
    if (file_exists($sqlitePath)) {
        echo "Found SQLite database. Migrating existing records to MySQL...\n";
        $sqlitePdo = new PDO('sqlite:' . $sqlitePath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $tablesToMigrate = [
            'users',
            'materials',
            'inventory_logs',
            'designs',
            'ready_designs',
            'orders',
            'order_status_histories',
            'portfolio_items',
            'services',
            'settings',
        ];

        $mysqlPdo->exec("SET FOREIGN_KEY_CHECKS=0;");

        foreach ($tablesToMigrate as $table) {
            $countMysql = (int)$mysqlPdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
            if ($countMysql === 0) {
                try {
                    $rows = $sqlitePdo->query("SELECT * FROM `{$table}`")->fetchAll();
                    if (!empty($rows)) {
                        $cols = array_keys($rows[0]);
                        $colNames = implode('`, `', $cols);
                        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
                        $insertStmt = $mysqlPdo->prepare("INSERT INTO `{$table}` (`{$colNames}`) VALUES ({$placeholders})");

                        foreach ($rows as $row) {
                            $insertStmt->execute(array_values($row));
                        }
                        echo "  - Migrated " . count($rows) . " rows for table `{$table}`.\n";
                    }
                } catch (Exception $ex) {
                    echo "  - Notice for table `{$table}`: " . $ex->getMessage() . "\n";
                }
            } else {
                echo "  - Table `{$table}` already contains {$countMysql} rows in MySQL. Skipped.\n";
            }
        }

        $mysqlPdo->exec("SET FOREIGN_KEY_CHECKS=1;");
    }

    // 5. Repair existing orders with designs if design_id was null
    $unlinkedOrders = $mysqlPdo->query("SELECT id, user_id FROM `orders` WHERE `design_id` IS NULL AND `ready_design_id` IS NULL")->fetchAll();
    foreach ($unlinkedOrders as $uo) {
        $stmt = $mysqlPdo->prepare("SELECT id, width_mm, height_mm, depth_mm, volume_cm3, estimated_weight_g FROM `designs` WHERE `user_id` = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$uo['user_id']]);
        $d = $stmt->fetch();
        if ($d) {
            $upStmt = $mysqlPdo->prepare("UPDATE `orders` SET `design_id` = ?, `width_mm` = ?, `height_mm` = ?, `depth_mm` = ?, `volume_cm3` = ?, `estimated_weight_g` = ? WHERE `id` = ?");
            $upStmt->execute([$d['id'], $d['width_mm'], $d['height_mm'], $d['depth_mm'], $d['volume_cm3'], $d['estimated_weight_g'], $uo['id']]);
            echo "✔ Linked order #{$uo['id']} to design #{$d['id']}.\n";
        }
    }

    // 6. Update .env to DB_CONNECTION=mysql
    $envPath = BASE_PATH . '/.env';
    $envContent = file_get_contents($envPath);
    $envContent = preg_replace('/^DB_CONNECTION=.*$/m', 'DB_CONNECTION=mysql', $envContent);
    file_put_contents($envPath, $envContent);
    echo "✔ Updated .env: DB_CONNECTION=mysql\n";

    echo "\n=== Migration to MySQL Completed Successfully! ===\n";

} catch (PDOException $e) {
    echo "\n❌ PDO Error: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
