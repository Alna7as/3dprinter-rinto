<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Core\Database;
use App\Models\Order;
use App\Models\Material;
use App\Models\User;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $statusCounts = Order::getStatusCounts();
        $totalCustomers = User::count("role = 'CUSTOMER'");
        $totalAdmins = User::count("role IN ('SUPER_ADMIN', 'ADMIN')");
        $materials = Material::all();
        $lowStock = Material::getLowStock();

        // Calculate Revenue
        $revenueRow = Database::fetch("SELECT SUM(total_price) as total_rev FROM orders WHERE status IN ('APPROVED', 'PRINTING', 'COMPLETED', 'READY_FOR_DELIVERY', 'DELIVERED')");
        $totalRevenue = (float)($revenueRow['total_rev'] ?? 0);

        // Recent Orders
        $recentOrders = Order::getAllWithDetails(null, 8);

        return $this->render('super-admin.dashboard', [
            'title' => 'لوحة الإدارة العليا والتحكم الشامل | Printova',
            'statusCounts' => $statusCounts,
            'totalCustomers' => $totalCustomers,
            'totalAdmins' => $totalAdmins,
            'materialsCount' => count($materials),
            'lowStock' => $lowStock,
            'totalRevenue' => $totalRevenue,
            'recentOrders' => $recentOrders,
        ], 'layouts/admin');
    }
}
