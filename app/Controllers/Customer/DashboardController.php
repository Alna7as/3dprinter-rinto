<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Session;
use App\Models\Order;
use App\Models\Design;
use App\Models\User;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userId = auth_id();
        $orders = Order::getByUser($userId);
        $designs = Design::getByUser($userId);

        $pendingCount = 0;
        $activeCount = 0;
        $completedCount = 0;

        foreach ($orders as $o) {
            $st = $o['status'];
            if ($st === 'PENDING_REVIEW' || $st === 'REQUIRES_MODIFICATION') {
                $pendingCount++;
            } elseif (in_array($st, ['APPROVED', 'PRINTING', 'READY_FOR_DELIVERY'], true)) {
                $activeCount++;
            } elseif ($st === 'COMPLETED' || $st === 'DELIVERED') {
                $completedCount++;
            }
        }

        return $this->render('customer.dashboard', [
            'title' => 'لوحة تحكم العميل | Printova',
            'orders' => array_slice($orders, 0, 5),
            'totalOrders' => count($orders),
            'pendingCount' => $pendingCount,
            'activeCount' => $activeCount,
            'completedCount' => $completedCount,
            'totalDesigns' => count($designs),
        ], 'layouts/customer');
    }

    public function profile(): string
    {
        $user = User::find(auth_id());
        return $this->render('customer.profile', [
            'title' => 'الملف الشخصي | Printova',
            'user' => $user,
        ], 'layouts/customer');
    }

    public function updateProfile(Request $request): void
    {
        $userId = auth_id();
        $validated = $this->validate($request, [
            'name' => 'required|min:3',
            'phone' => 'max:30',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? '',
        ];

        $newPassword = $request->input('new_password');
        if (!empty($newPassword)) {
            if (strlen($newPassword) < 6) {
                Session::flash('error', 'يجب ألا تقل كلمة المرور الجديدة عن 6 أحرف.');
                back();
            }
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        User::update($userId, $updateData);

        $user = User::find($userId);
        unset($user['password']);
        Session::set('user', $user);

        Session::flash('success', 'تم تحديث بيانات حسابك بنجاح.');
        $this->redirect('/customer/profile');
    }
}
