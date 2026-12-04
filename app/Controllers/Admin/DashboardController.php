<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Order;
use App\Models\Material;
use App\Models\User;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $statusCounts = Order::getStatusCounts();
        $recentOrders = Order::getAllWithDetails(null, 10);
        $lowStockMaterials = Material::getLowStock();

        return $this->render('admin.dashboard', [
            'title' => 'لوحة تشغيل وإدارة الإنتاج | Printova',
            'statusCounts' => $statusCounts,
            'recentOrders' => $recentOrders,
            'lowStockMaterials' => $lowStockMaterials,
        ], 'layouts/admin');
    }
}
