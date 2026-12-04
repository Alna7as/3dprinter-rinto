<?php

namespace App\Models;

use App\Core\Database;

class Service extends BaseModel
{
    protected static string $table = 'services';

    public static function getActive(): array
    {
        return Database::query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    }
}
