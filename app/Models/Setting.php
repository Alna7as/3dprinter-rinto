<?php

namespace App\Models;

use App\Core\Database;

class Setting extends BaseModel
{
    protected static string $table = 'settings';
    private static array $cachedSettings = [];

    public static function getVal(string $key, mixed $default = null): mixed
    {
        if (isset(self::$cachedSettings[$key])) {
            return self::$cachedSettings[$key];
        }

        $row = Database::fetch("SELECT value FROM settings WHERE key_name = ? LIMIT 1", [$key]);
        if ($row && isset($row['value'])) {
            self::$cachedSettings[$key] = $row['value'];
            return $row['value'];
        }

        return $default;
    }

    public static function setVal(string $key, mixed $value, string $group = 'general'): bool
    {
        self::$cachedSettings[$key] = (string)$value;
        $existing = Database::fetch("SELECT id FROM settings WHERE key_name = ? LIMIT 1", [$key]);
        if ($existing) {
            return Database::execute("UPDATE settings SET value = ?, updated_at = datetime('now') WHERE key_name = ?", [(string)$value, $key]);
        } else {
            return Database::execute("INSERT INTO settings (key_name, value, group_name) VALUES (?, ?, ?)", [$key, (string)$value, $group]);
        }
    }

    public static function getAllGrouped(): array
    {
        $all = static::all('group_name ASC, id ASC');
        $grouped = [];
        foreach ($all as $item) {
            $grouped[$item['group_name']][$item['key_name']] = $item['value'];
        }
        return $grouped;
    }
}
