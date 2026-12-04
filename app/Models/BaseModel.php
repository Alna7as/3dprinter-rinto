<?php

namespace App\Models;

use App\Core\Database;
use PDO;

abstract class BaseModel
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';

    public static function all(string $orderBy = 'id DESC'): array
    {
        $table = static::$table;
        return Database::query("SELECT * FROM {$table} ORDER BY {$orderBy}");
    }

    public static function find(int|string $id): ?array
    {
        $table = static::$table;
        $pk = static::$primaryKey;
        return Database::fetch("SELECT * FROM {$table} WHERE {$pk} = ? LIMIT 1", [$id]);
    }

    public static function where(string $column, mixed $value, string $operator = '='): array
    {
        $table = static::$table;
        return Database::query("SELECT * FROM {$table} WHERE {$column} {$operator} ?", [$value]);
    }

    public static function whereFirst(string $column, mixed $value, string $operator = '='): ?array
    {
        $table = static::$table;
        return Database::fetch("SELECT * FROM {$table} WHERE {$column} {$operator} ? LIMIT 1", [$value]);
    }

    public static function count(string $where = '', array $params = []): int
    {
        $table = static::$table;
        $sql = "SELECT COUNT(*) as cnt FROM {$table}";
        if (!empty($where)) {
            $sql .= " WHERE {$where}";
        }
        $res = Database::fetch($sql, $params);
        return (int)($res['cnt'] ?? 0);
    }

    public static function create(array $data): int
    {
        $table = static::$table;
        
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        // Tables with created_at only (no updated_at)
        $singleTimestampTables = ['inventory_logs', 'order_status_histories'];
        if (!in_array($table, $singleTimestampTables, true) && !isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        Database::execute($sql, array_values($data));
        return (int)Database::lastInsertId();
    }

    public static function update(int|string $id, array $data): bool
    {
        $table = static::$table;
        $pk = static::$primaryKey;

        $data['updated_at'] = date('Y-m-d H:i:s');

        $setParts = [];
        $values = [];
        foreach ($data as $column => $value) {
            $setParts[] = "{$column} = ?";
            $values[] = $value;
        }
        $values[] = $id;

        $setClause = implode(', ', $setParts);
        $sql = "UPDATE {$table} SET {$setClause} WHERE {$pk} = ?";
        return Database::execute($sql, $values);
    }

    public static function delete(int|string $id): bool
    {
        $table = static::$table;
        $pk = static::$primaryKey;
        return Database::execute("DELETE FROM {$table} WHERE {$pk} = ?", [$id]);
    }

    public static function paginate(int $page = 1, int $perPage = 15, string $where = '', array $params = [], string $orderBy = 'id DESC'): array
    {
        $table = static::$table;
        $offset = max(0, ($page - 1) * $perPage);

        $countSql = "SELECT COUNT(*) as cnt FROM {$table}";
        if (!empty($where)) {
            $countSql .= " WHERE {$where}";
        }
        $total = (int)(Database::fetch($countSql, $params)['cnt'] ?? 0);

        $sql = "SELECT * FROM {$table}";
        if (!empty($where)) {
            $sql .= " WHERE {$where}";
        }
        $sql .= " ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}";

        $items = Database::query($sql, $params);

        return [
            'data' => $items,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => max(1, (int)ceil($total / $perPage)),
        ];
    }
}
