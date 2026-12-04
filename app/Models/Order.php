<?php

namespace App\Models;

use App\Core\Database;

class Order extends BaseModel
{
    protected static string $table = 'orders';

    public static function generateOrderNumber(): string
    {
        $year = date('Y');
        $count = static::count();
        $nextNum = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        return "PV-{$year}-{$nextNum}";
    }

    public static function getDetails(int $orderId): ?array
    {
        return Database::fetch("
            SELECT o.*, 
                   u.name as customer_name, u.email as customer_email, u.phone as customer_phone,
                   m.name as material_name, m.color as material_color_name, m.color_hex as material_color_hex,
                   d.original_filename as design_filename, d.file_path as design_file_path, d.file_extension as design_ext,
                   rd.title as ready_design_title, rd.image_url as ready_design_image,
                   rev.name as reviewer_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            LEFT JOIN materials m ON o.material_id = m.id
            LEFT JOIN designs d ON o.design_id = d.id
            LEFT JOIN ready_designs rd ON o.ready_design_id = rd.id
            LEFT JOIN users rev ON o.reviewed_by = rev.id
            WHERE o.id = ?
            LIMIT 1
        ", [$orderId]);
    }

    public static function getByUser(int $userId): array
    {
        return Database::query("
            SELECT o.*, m.name as material_name, m.color as material_color_name, m.color_hex as material_color_hex,
                   d.file_extension as design_ext, d.file_path as design_file_path, d.original_filename as original_design_filename,
                   COALESCE(d.original_filename, rd.title, 'تصميم مخصص') as design_title
            FROM orders o
            LEFT JOIN materials m ON o.material_id = m.id
            LEFT JOIN designs d ON o.design_id = d.id
            LEFT JOIN ready_designs rd ON o.ready_design_id = rd.id
            WHERE o.user_id = ?
            ORDER BY o.id DESC
        ", [$userId]);
    }

    public static function getAllWithDetails(?string $status = null, int $limit = 50): array
    {
        $sql = "
            SELECT o.*, 
                   u.name as customer_name, u.email as customer_email,
                   m.name as material_name, m.color as material_color_name,
                   d.file_extension as design_ext, d.file_path as design_file_path,
                   COALESCE(d.original_filename, rd.title, 'طلب مخصص') as item_title
            FROM orders o
            JOIN users u ON o.user_id = u.id
            LEFT JOIN materials m ON o.material_id = m.id
            LEFT JOIN designs d ON o.design_id = d.id
            LEFT JOIN ready_designs rd ON o.ready_design_id = rd.id
        ";
        $params = [];
        if ($status !== null && $status !== 'ALL') {
            $sql .= " WHERE o.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY o.id DESC LIMIT {$limit}";

        return Database::query($sql, $params);
    }

    public static function getStatusCounts(): array
    {
        $rows = Database::query("SELECT status, COUNT(*) as cnt FROM orders GROUP BY status");
        $counts = [
            'ALL' => 0,
            'PENDING_REVIEW' => 0,
            'APPROVED' => 0,
            'PRINTING' => 0,
            'COMPLETED' => 0,
            'READY_FOR_DELIVERY' => 0,
            'DELIVERED' => 0,
            'REQUIRES_MODIFICATION' => 0,
            'REJECTED' => 0,
            'CANCELLED' => 0,
        ];
        $total = 0;
        foreach ($rows as $r) {
            $st = $r['status'];
            $cnt = (int)$r['cnt'];
            $counts[$st] = $cnt;
            $total += $cnt;
        }
        $counts['ALL'] = $total;
        return $counts;
    }
}
