<?php

namespace App\Models;

use App\Core\Database;

class Design extends BaseModel
{
    protected static string $table = 'designs';

    public static function getByUser(int $userId): array
    {
        return Database::query("SELECT * FROM designs WHERE user_id = ? AND status = 'active' ORDER BY id DESC", [$userId]);
    }
}
