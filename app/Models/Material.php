<?php

namespace App\Models;

use App\Core\Database;

class Material extends BaseModel
{
    protected static string $table = 'materials';

    public static function getActive(): array
    {
        return static::where('is_active', 1);
    }

    public static function getLowStock(): array
    {
        return Database::query("SELECT * FROM materials WHERE stock_grams <= low_stock_threshold AND is_active = 1 ORDER BY stock_grams ASC");
    }

    public static function updateStock(int $materialId, float $deltaGrams, string $actionType, string $reason, ?int $userId = null): bool
    {
        Database::beginTransaction();
        try {
            $material = static::find($materialId);
            if (!$material) {
                Database::rollBack();
                return false;
            }

            $newStock = max(0, (float)$material['stock_grams'] + $deltaGrams);
            static::update($materialId, ['stock_grams' => $newStock]);

            InventoryLog::create([
                'material_id' => $materialId,
                'change_grams' => $deltaGrams,
                'action_type' => $actionType,
                'reason' => $reason,
                'created_by' => $userId,
            ]);

            Database::commit();
            return true;
        } catch (\Throwable $e) {
            Database::rollBack();
            return false;
        }
    }
}
