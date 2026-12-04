<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Session;
use App\Models\Material;
use App\Models\InventoryLog;

class InventoryController extends BaseController
{
    public function index(): string
    {
        $materials = Material::all('stock_grams ASC');
        $logs = InventoryLog::getWithDetails(100);

        return $this->render('super-admin.inventory.index', [
            'title' => 'إدارة وحركة المخزون | Printova Super Admin',
            'materials' => $materials,
            'logs' => $logs,
        ], 'layouts/admin');
    }

    public function adjustStock(Request $request): void
    {
        $materialId = (int)$request->input('material_id');
        $actionType = $request->input('action_type', 'RESTOCK');
        $grams = (float)$request->input('grams', 0);
        $reason = trim((string)$request->input('reason', ''));

        if ($materialId <= 0 || $grams <= 0) {
            Session::flash('error', 'يرجى تحديد خامة وكمية صالحة بالجرام.');
            back();
        }

        if (empty($reason)) {
            $reason = ($actionType === 'RESTOCK') ? 'توريد كمية جديدة' : 'تعديل يدوي للمخزون';
        }

        $delta = ($actionType === 'CONSUMPTION') ? -$grams : $grams;

        $success = Material::updateStock($materialId, $delta, $actionType, $reason, auth_id());

        if ($success) {
            Session::flash('success', 'تم تسجيل حركة المخزون وتحديث الرصيد بنجاح.');
        } else {
            Session::flash('error', 'حدث خطأ أثناء تحديث المخزون.');
        }

        $this->redirect('/super-admin/inventory');
    }
}
