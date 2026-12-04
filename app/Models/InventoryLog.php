<?php

namespace App\Models;

use App\Core\Database;

class InventoryLog extends BaseModel
{
    protected static string $table = 'inventory_logs';

    public static function getWithDetails(int $limit = 50): array
    {
        return Database::query("
            SELECT il.*, m.name as material_name, m.color as material_color, u.name as user_name
            FROM inventory_logs il
            LEFT JOIN materials m ON il.material_id = m.id
            LEFT JOIN users u ON il.created_by = u.id
            ORDER BY il.id DESC
            LIMIT {$limit}
        ");
    }
}
