<?php

namespace App\Models;

use App\Core\Database;

class OrderStatusHistory extends BaseModel
{
    protected static string $table = 'order_status_histories';

    public static function getByOrder(int $orderId): array
    {
        return Database::query("
            SELECT osh.*, u.name as changer_name, u.role as changer_role
            FROM order_status_histories osh
            LEFT JOIN users u ON osh.changed_by = u.id
            WHERE osh.order_id = ?
            ORDER BY osh.id ASC
        ", [$orderId]);
    }
}
