<?php

namespace App\Models;

use App\Core\Database;

class PortfolioItem extends BaseModel
{
    protected static string $table = 'portfolio_items';

    public static function getPublished(int $limit = 20): array
    {
        return Database::query("SELECT * FROM portfolio_items WHERE is_published = 1 ORDER BY sort_order ASC, id DESC LIMIT {$limit}");
    }

    public static function getFeatured(int $limit = 6): array
    {
        return Database::query("SELECT * FROM portfolio_items WHERE is_published = 1 AND is_featured = 1 ORDER BY sort_order ASC, id DESC LIMIT {$limit}");
    }
}
