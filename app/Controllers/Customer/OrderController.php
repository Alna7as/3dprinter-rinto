<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Session;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Design;
use App\Models\ReadyDesign;
use App\Models\Material;
use App\Services\PricingEngineService;

class OrderController extends BaseController
{
    public function index(): string
    {
        $orders = Order::getByUser(auth_id());
        return $this->render('customer.orders.index', [
            'title' => 'طلباتي | Printova',
            'orders' => $orders,
        ], 'layouts/customer');
    }

    public function show(Request $request): string
    {
        $orderId = (int)$request->param('id');
        $order = Order::getDetails($orderId);

        if (!$order) {
            Session::flash('error', 'الطلب غير موجود.');
            $this->redirect('/customer/orders');
        }

        if ($order['user_id'] != auth_id() && !is_admin()) {
            Session::flash('error', 'غير مصرح لك باستعراض هذا الطلب.');
            $this->redirect('/customer/orders');
        }

        $history = OrderStatusHistory::getByOrder($orderId);

        return $this->render('customer.orders.show', [
            'title' => "تفاصيل الطلب {$order['order_number']} | Printova",
            'order' => $order,
            'history' => $history,
        ], 'layouts/customer');
    }

    public function store(Request $request): void
    {
        $userId = auth_id();
        $designId = (int)$request->input('design_id');
        $readyDesignId = (int)$request->input('ready_design_id');
        $materialId = (int)$request->input('material_id');
        $color = trim((string)$request->input('color', 'Default'));
        $quality = (string)$request->input('quality', 'standard');
        $infillPercent = (int)$request->input('infill_percent', 20);
        $quantity = max(1, (int)$request->input('quantity', 1));
        $customerNotes = trim((string)$request->input('customer_notes', ''));

        $material = Material::find($materialId);
        if (!$material) {
            Session::flash('error', 'يرجى اختيار خامة صالحة.');
            back();
        }

        $widthMm = 0; $heightMm = 0; $depthMm = 0;
        $volumeCm3 = 0; $estimatedWeightG = 0;
        $printHours = 1.0;

        if ($designId <= 0 && $readyDesignId <= 0) {
            $latest = \App\Core\Database::fetch("SELECT * FROM designs WHERE user_id = ? ORDER BY id DESC LIMIT 1", [$userId]);
            if ($latest) {
                $designId = (int)$latest['id'];
            } else {
                Session::flash('error', 'يرجى رفع ملف التصميم ثلاثي الأبعاد أولاً قبل إرسال الطلب للمراجعة.');
                back();
                return;
            }
        }

        if ($designId > 0) {
            $design = Design::find($designId);
            if (!$design || ($design['user_id'] != $userId && !is_admin())) {
                Session::flash('error', 'التصميم غير صالح.');
                back();
                return;
            }
            $widthMm = (float)$design['width_mm'];
            $heightMm = (float)$design['height_mm'];
            $depthMm = (float)$design['depth_mm'];
            $volumeCm3 = (float)$design['volume_cm3'];
            
            // Recalculate based on chosen material density & infill
            $density = (float)$material['density'];
            $infillFraction = max(0.05, min(1.0, $infillPercent / 100.0));
            $effectiveSolidity = 0.25 + (0.75 * $infillFraction);
            $estimatedWeightG = round($volumeCm3 * $density * $effectiveSolidity, 1);
            if ($estimatedWeightG < 1.0) $estimatedWeightG = (float)($design['estimated_weight_g'] ?: 10.0);
            $printHours = round(($estimatedWeightG / 12.0) + ($heightMm / 150.0), 2);
        } elseif ($readyDesignId > 0) {
            $readyDesign = ReadyDesign::find($readyDesignId);
            if (!$readyDesign) {
                Session::flash('error', 'المنتج الجاهز غير موجود.');
                back();
                return;
            }
            $estimatedWeightG = 40.0;
            $printHours = 2.0;
        }

        // Calculate Pricing Snapshot
        $pricing = PricingEngineService::calculate(
            $materialId,
            $estimatedWeightG,
            $printHours,
            $quantity,
            $quality
        );

        $orderNumber = Order::generateOrderNumber();

        $orderId = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $userId,
            'design_id' => $designId > 0 ? $designId : null,
            'ready_design_id' => $readyDesignId > 0 ? $readyDesignId : null,
            'material_id' => $materialId,
            'color' => $color,
            'quality' => $quality,
            'infill_percent' => $infillPercent,
            'quantity' => $quantity,
            'width_mm' => $widthMm,
            'height_mm' => $heightMm,
            'depth_mm' => $depthMm,
            'volume_cm3' => $volumeCm3,
            'estimated_weight_g' => $estimatedWeightG,
            'estimated_print_hours' => $pricing['print_hours'],
            'material_cost' => $pricing['material_cost'],
            'machine_cost' => $pricing['machine_cost'],
            'base_fee' => $pricing['base_fee'],
            'profit_margin_amount' => $pricing['profit_margin_amount'],
            'total_price' => $pricing['total_price'],
            'customer_notes' => $customerNotes,
            'status' => 'PENDING_REVIEW',
        ]);

        // Create initial history log
        OrderStatusHistory::create([
            'order_id' => $orderId,
            'status' => 'PENDING_REVIEW',
            'comment' => 'تم إنشاء الطلب بنجاح وهو قيد المراجعة الفنية من فريق Printova.',
            'changed_by' => $userId,
        ]);

        Session::flash('success', "تم إرسال طلبك بنجاح برقم: {$orderNumber}! سيقوم فريقنا بمراجعته والتواصل معك قريباً.");
        $this->redirect("/customer/orders/{$orderId}");
    }

    public function cancel(Request $request): void
    {
        $orderId = (int)$request->param('id');
        $order = Order::find($orderId);

        if (!$order || $order['user_id'] != auth_id()) {
            Session::flash('error', 'الطلب غير موجود.');
            back();
        }

        if ($order['status'] !== 'PENDING_REVIEW') {
            Session::flash('error', 'لا يمكن إلغاء الطلب بعد بدء مراجعته أو تنفيذه.');
            back();
        }

        Order::update($orderId, ['status' => 'CANCELLED']);
        OrderStatusHistory::create([
            'order_id' => $orderId,
            'status' => 'CANCELLED',
            'comment' => 'قام العميل بإلغاء الطلب.',
            'changed_by' => auth_id(),
        ]);

        Session::flash('success', 'تم إلغاء الطلب بنجاح.');
        $this->redirect('/customer/orders');
    }
}
