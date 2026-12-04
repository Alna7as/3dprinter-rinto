<?php

namespace App\Models;

use App\Core\Database;

class User extends BaseModel
{
    protected static string $table = 'users';

    public static function findByEmail(string $email): ?array
    {
        return static::whereFirst('email', strtolower(trim($email)));
    }

    public static function getCustomers(): array
    {
        return Database::query("SELECT id, name, email, phone, role, is_active, created_at FROM users WHERE role = 'CUSTOMER' ORDER BY id DESC");
    }

    public static function getAdmins(): array
    {
        return Database::query("SELECT id, name, email, phone, role, is_active, created_at FROM users WHERE role IN ('SUPER_ADMIN', 'ADMIN') ORDER BY id ASC");
    }
}
