<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Session;
use App\Models\Material;

class MaterialController extends BaseController
{
    public function index(): string
    {
        $materials = Material::all('id ASC');
        return $this->render('super-admin.materials.index', [
            'title' => 'إدارة الخامات والأسعار | Printova Super Admin',
            'materials' => $materials,
        ], 'layouts/admin');
    }

    public function store(Request $request): void
    {
        $validated = $this->validate($request, [
            'name' => 'required|min:2|max:100',
            'type' => 'required',
            'color' => 'required',
            'density' => 'required|numeric',
            'cost_per_gram' => 'required|numeric',
            'stock_grams' => 'required|numeric',
            'low_stock_threshold' => 'required|numeric',
        ]);

        $colorHex = $request->input('color_hex', '#1e293b');

        $matId = Material::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'color' => $validated['color'],
            'color_hex' => $colorHex,
            'density' => (float)$validated['density'],
            'cost_per_gram' => (float)$validated['cost_per_gram'],
            'stock_grams' => (float)$validated['stock_grams'],
            'low_stock_threshold' => (float)$validated['low_stock_threshold'],
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        if ((float)$validated['stock_grams'] > 0) {
            \App\Models\InventoryLog::create([
                'material_id' => $matId,
                'change_grams' => (float)$validated['stock_grams'],
                'action_type' => 'RESTOCK',
                'reason' => 'رصيد افتتاحي عند إضافة الخامة',
                'created_by' => auth_id(),
            ]);
        }

        Session::flash('success', 'تمت إضافة الخامة الجديدة بنجاح.');
        $this->redirect('/super-admin/materials');
    }

    public function update(Request $request): void
    {
        $id = (int)$request->param('id');
        $material = Material::find($id);

        if (!$material) {
            Session::flash('error', 'الخامة غير موجودة.');
            $this->redirect('/super-admin/materials');
        }

        $validated = $this->validate($request, [
            'name' => 'required|min:2|max:100',
            'type' => 'required',
            'color' => 'required',
            'density' => 'required|numeric',
            'cost_per_gram' => 'required|numeric',
            'low_stock_threshold' => 'required|numeric',
        ]);

        Material::update($id, [
            'name' => $validated['name'],
            'type' => $validated['type'],
            'color' => $validated['color'],
            'color_hex' => $request->input('color_hex', $material['color_hex']),
            'density' => (float)$validated['density'],
            'cost_per_gram' => (float)$validated['cost_per_gram'],
            'low_stock_threshold' => (float)$validated['low_stock_threshold'],
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        Session::flash('success', 'تم تحديث بيانات الخامة بنجاح.');
        $this->redirect('/super-admin/materials');
    }

    public function delete(Request $request): void
    {
        $id = (int)$request->param('id');
        Material::delete($id);
        Session::flash('success', 'تم حذف الخامة بنجاح.');
        $this->redirect('/super-admin/materials');
    }
}
