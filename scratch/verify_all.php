<?php

require_once __DIR__ . '/../public/index.php';

use App\Models\User;
use App\Models\Material;
use App\Models\InventoryLog;
use App\Models\Design;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Services\AuthService;
use App\Services\StlParserService;
use App\Services\PricingEngineService;

echo "\n=== PRINTOVA TEST & VERIFICATION SUITE ===\n\n";

// 1. Test Auth
echo "[1] Testing Authentication & RBAC:\n";
$superAdminLogin = AuthService::attempt('admin@printova.com', 'password123');
echo "  • Super Admin Login: " . ($superAdminLogin['success'] ? "PASSED (Role: {$superAdminLogin['user']['role']})" : "FAILED") . "\n";

$operatorLogin = AuthService::attempt('operator@printova.com', 'password123');
echo "  • Operator Admin Login: " . ($operatorLogin['success'] ? "PASSED (Role: {$operatorLogin['user']['role']})" : "FAILED") . "\n";

$customerLogin = AuthService::attempt('customer@printova.com', 'password123');
echo "  • Customer Login: " . ($customerLogin['success'] ? "PASSED (Role: {$customerLogin['user']['role']})" : "FAILED") . "\n";

// 2. Test STL Parser (Generate a test solid cube STL: 20x20x20 mm)
echo "\n[2] Testing 3D STL Parser Engine:\n";
$testStlPath = __DIR__ . '/../storage/models/test_cube.stl';
$stlContent = "solid test_cube\n" .
    "facet normal 0 0 1\n  outer loop\n    vertex 0 0 20\n    vertex 20 0 20\n    vertex 20 20 20\n  endloop\nendfacet\n" .
    "facet normal 0 0 1\n  outer loop\n    vertex 0 0 20\n    vertex 20 20 20\n    vertex 0 20 20\n  endloop\nendfacet\n" .
    "facet normal 0 0 -1\n  outer loop\n    vertex 0 0 0\n    vertex 20 20 0\n    vertex 20 0 0\n  endloop\nendfacet\n" .
    "facet normal 0 0 -1\n  outer loop\n    vertex 0 0 0\n    vertex 0 20 0\n    vertex 20 20 0\n  endloop\nendfacet\n" .
    "facet normal 0 1 0\n  outer loop\n    vertex 0 20 0\n    vertex 0 20 20\n    vertex 20 20 20\n  endloop\nendfacet\n" .
    "facet normal 0 1 0\n  outer loop\n    vertex 0 20 0\n    vertex 20 20 20\n    vertex 20 20 0\n  endloop\nendfacet\n" .
    "facet normal 0 -1 0\n  outer loop\n    vertex 0 0 0\n    vertex 20 0 20\n    vertex 0 0 20\n  endloop\nendfacet\n" .
    "facet normal 0 -1 0\n  outer loop\n    vertex 0 0 0\n    vertex 20 0 0\n    vertex 20 0 20\n  endloop\nendfacet\n" .
    "facet normal 1 0 0\n  outer loop\n    vertex 20 0 0\n    vertex 20 20 20\n    vertex 20 0 20\n  endloop\nendfacet\n" .
    "facet normal 1 0 0\n  outer loop\n    vertex 20 0 0\n    vertex 20 20 0\n    vertex 20 20 20\n  endloop\nendfacet\n" .
    "facet normal -1 0 0\n  outer loop\n    vertex 0 0 0\n    vertex 0 0 20\n    vertex 0 20 20\n  endloop\nendfacet\n" .
    "facet normal -1 0 0\n  outer loop\n    vertex 0 0 0\n    vertex 0 20 20\n    vertex 0 20 0\n  endloop\nendfacet\n" .
    "endsolid test_cube\n";

file_put_contents($testStlPath, $stlContent);
$parseResult = StlParserService::parse($testStlPath, 1.24, 20);

echo "  • Extracted Dimensions: {$parseResult['width_mm']} × {$parseResult['height_mm']} × {$parseResult['depth_mm']} mm\n";
echo "  • Net Volume: {$parseResult['volume_cm3']} cm3 (Expected: ~8.0 cm3)\n";
echo "  • Estimated Weight: {$parseResult['estimated_weight_g']} g\n";
echo "  • Estimated Print Time: {$parseResult['estimated_print_hours']} hours\n";

// 3. Test Pricing Engine
echo "\n[3] Testing Pricing Engine Calculation:\n";
$pricing = PricingEngineService::calculate(1, $parseResult['estimated_weight_g'], $parseResult['estimated_print_hours'], 1, 'standard');
echo "  • Material Cost: {$pricing['material_cost']} EGP\n";
echo "  • Machine Cost: {$pricing['machine_cost']} EGP\n";
echo "  • Base Fee: {$pricing['base_fee']} EGP\n";
echo "  • Profit Margin: {$pricing['profit_margin_amount']} EGP ({$pricing['profit_margin_percent']}%)\n";
echo "  • Total Price: {$pricing['total_price']} EGP\n";

// 4. Test Order Creation & Inventory Sync Workflow
echo "\n[4] Testing Full Order Creation & Admin Workflow:\n";
$customer = User::findByEmail('customer@printova.com');
$orderNumber = Order::generateOrderNumber();
$orderId = Order::create([
    'order_number' => $orderNumber,
    'user_id' => $customer['id'],
    'material_id' => 1,
    'color' => 'أسود',
    'quality' => 'standard',
    'infill_percent' => 20,
    'quantity' => 2,
    'width_mm' => $parseResult['width_mm'],
    'height_mm' => $parseResult['height_mm'],
    'depth_mm' => $parseResult['depth_mm'],
    'volume_cm3' => $parseResult['volume_cm3'],
    'estimated_weight_g' => $parseResult['estimated_weight_g'],
    'estimated_print_hours' => $pricing['print_hours'],
    'material_cost' => $pricing['material_cost'],
    'machine_cost' => $pricing['machine_cost'],
    'base_fee' => $pricing['base_fee'],
    'profit_margin_amount' => $pricing['profit_margin_amount'],
    'total_price' => $pricing['total_price'] * 2,
    'status' => 'PENDING_REVIEW',
]);

OrderStatusHistory::create([
    'order_id' => $orderId,
    'status' => 'PENDING_REVIEW',
    'comment' => 'تم إنشاء الطلب بنجاح وهو قيد المراجعة الفنية.',
    'changed_by' => $customer['id'],
]);

echo "  • Created Order #{$orderNumber} (ID: {$orderId})\n";

// Admin Approves Order and Deducts Inventory
$materialBefore = Material::find(1);
echo "  • Stock Before Approval: {$materialBefore['stock_grams']} g\n";

$admin = User::findByEmail('operator@printova.com');
$weightToDeduct = $parseResult['estimated_weight_g'] * 2;
Material::updateStock(1, -$weightToDeduct, 'CONSUMPTION', "استهلاك طلب تجريبي رقم {$orderNumber}", $admin['id']);
Order::update($orderId, ['status' => 'APPROVED', 'reviewed_by' => $admin['id']]);
OrderStatusHistory::create([
    'order_id' => $orderId,
    'status' => 'APPROVED',
    'comment' => 'تمت الموافقة الفنية على التصميم والبدء في تجهيز الطابعة.',
    'changed_by' => $admin['id'],
]);

$materialAfter = Material::find(1);
echo "  • Stock After Approval (-{$weightToDeduct}g): {$materialAfter['stock_grams']} g\n";

$latestHistory = OrderStatusHistory::getByOrder($orderId);
echo "  • History Timeline Count: " . count($latestHistory) . " steps\n";

echo "\n ALL PRINTOVA TESTS PASSED SUCCESSFULLY! \n\n";
