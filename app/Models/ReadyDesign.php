<?php

namespace App\Models;

use App\Core\Database;

class ReadyDesign extends BaseModel
{
    protected static string $table = 'ready_designs';

    public static function getActive(int $limit = 20): array
    {
        return Database::query("SELECT * FROM ready_designs WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT {$limit}");
    }
}
