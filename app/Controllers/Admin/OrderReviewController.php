<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Session;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Material;

class OrderReviewController extends BaseController
{
    public function index(Request $request): string
    {
        $status = $request->input('status', 'ALL');
        $orders = Order::getAllWithDetails($status, 100);
        $statusCounts = Order::getStatusCounts();

        return $this->render('admin.orders.index', [
            'title' => 'إدارة ومراجعة الطلبات | Printova',
            'orders' => $orders,
            'currentStatus' => $status,
            'statusCounts' => $statusCounts,
        ], 'layouts/admin');
    }

    public function show(Request $request): string
    {
        $orderId = (int)$request->param('id');
        $order = Order::getDetails($orderId);

        if (!$order) {
            Session::flash('error', 'الطلب غير موجود.');
            $this->redirect('/admin/orders');
        }

        $history = OrderStatusHistory::getByOrder($orderId);
        $materials = Material::getActive();

        return $this->render('admin.orders.show', [
            'title' => "مراجعة الطلب {$order['order_number']} | Printova Admin",
            'order' => $order,
            'history' => $history,
            'materials' => $materials,
        ], 'layouts/admin');
    }

    public function updateStatus(Request $request): void
    {
        $orderId = (int)$request->param('id');
        $order = Order::find($orderId);

        if (!$order) {
            Session::flash('error', 'الطلب غير موجود.');
            $this->redirect('/admin/orders');
        }

        $newStatus = trim((string)$request->input('status'));
        $comment = trim((string)$request->input('comment', ''));
        $adminNotes = trim((string)$request->input('admin_notes', ''));
        $assignedPrinter = trim((string)$request->input('assigned_printer', ''));

        if (!empty($assignedPrinter)) {
            $printerNote = "الماكينة المعينة: {$assignedPrinter}";
            $adminNotes = !empty($adminNotes) ? "{$printerNote} | {$adminNotes}" : $printerNote;
            $comment = !empty($comment) ? "{$comment} (تم التوجيه لماكينة: {$assignedPrinter})" : "تم التوجيه لماكينة: {$assignedPrinter}";
        }

        $allowedStatuses = [
            'PENDING_REVIEW', 'APPROVED', 'PRINTING', 'COMPLETED',
            'READY_FOR_DELIVERY', 'DELIVERED', 'REQUIRES_MODIFICATION', 'REJECTED', 'CANCELLED'
        ];

        if (!in_array($newStatus, $allowedStatuses, true)) {
            Session::flash('error', 'الحالة المحددة غير صالحة.');
            back();
        }

        $updateData = [
            'status' => $newStatus,
            'reviewed_by' => auth_id(),
            'reviewed_at' => date('Y-m-d H:i:s'),
        ];

        if (!empty($adminNotes)) {
            $updateData['admin_notes'] = $adminNotes;
        }

        // Automatic Inventory Consumption when moving to APPROVED or PRINTING (if not previously deducted)
        if (($newStatus === 'APPROVED' || $newStatus === 'PRINTING') && !in_array($order['status'], ['APPROVED', 'PRINTING', 'COMPLETED', 'READY_FOR_DELIVERY', 'DELIVERED'], true)) {
            $totalWeightNeeded = (float)$order['estimated_weight_g'] * (int)$order['quantity'];
            if ($totalWeightNeeded > 0 && !empty($order['material_id'])) {
                Material::updateStock(
                    (int)$order['material_id'],
                    -$totalWeightNeeded,
                    'CONSUMPTION',
                    "استهلاك طلب رقم {$order['order_number']}",
                    auth_id()
                );
            }
        }

        Order::update($orderId, $updateData);

        // Record history
        $statusLabels = [
            'APPROVED' => 'تمت الموافقة الفنية على الطلب وهو جاهز للبدء في الطباعة.',
            'PRINTING' => 'تم وضع الطلب على خط الطباعة والتشغيل حالياً.',
            'COMPLETED' => 'اكتملت عملية الطباعة والمعالجة اليدوية بنجاح.',
            'READY_FOR_DELIVERY' => 'الطلب جاهز للتسليم / الشحن.',
            'DELIVERED' => 'تم تسليم الطلب للعميل بنجاح.',
            'REQUIRES_MODIFICATION' => 'يحتاج الطلب إلى توضيح أو تعديل في الملف من العميل.',
            'REJECTED' => 'تم رفض الطلب لعدم إمكانية التنفيذ الفني.',
            'CANCELLED' => 'تم إلغاء الطلب.',
        ];

        $defaultComment = $statusLabels[$newStatus] ?? "تم تغيير الحالة إلى {$newStatus}";
        $finalComment = !empty($comment) ? $comment : $defaultComment;

        OrderStatusHistory::create([
            'order_id' => $orderId,
            'status' => $newStatus,
            'comment' => $finalComment,
            'changed_by' => auth_id(),
        ]);

        Session::flash('success', "تم تحديث حالة الطلب {$order['order_number']} إلى {$newStatus} بنجاح.");
        $this->redirect("/admin/orders/{$orderId}");
    }

    public function downloadModel(Request $request): void
    {
        $orderId = (int)$request->param('id');
        $order = Order::getDetails($orderId);

        if (!$order || empty($order['design_file_path'])) {
            Session::flash('error', 'ملف النموذج غير متوفر.');
            back();
        }

        $basePath = dirname(__DIR__, 2);
        $filePath = $basePath . '/' . $order['design_file_path'];

        if (!file_exists($filePath)) {
            Session::flash('error', 'الملف غير موجود على السيرفر.');
            back();
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $order['design_filename'] . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}
