<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Session;
use App\Models\User;

class UserController extends BaseController
{
    public function index(): string
    {
        $admins = User::getAdmins();
        $customers = User::getCustomers();

        return $this->render('super-admin.users.index', [
            'title' => 'إدارة المستخدمين والمسؤولين | Printova Super Admin',
            'admins' => $admins,
            'customers' => $customers,
        ], 'layouts/admin');
    }

    public function storeAdmin(Request $request): void
    {
        $validated = $this->validate($request, [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        if (User::findByEmail($validated['email'])) {
            Session::flash('error', 'هذا البريد الإلكتروني مسجل بالفعل.');
            back();
        }

        User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $request->input('phone', ''),
            'password' => password_hash($validated['password'], PASSWORD_DEFAULT),
            'role' => in_array($validated['role'], ['SUPER_ADMIN', 'ADMIN'], true) ? $validated['role'] : 'ADMIN',
            'is_active' => 1,
        ]);

        Session::flash('success', 'تم إنشاء حساب المسؤول بنجاح.');
        $this->redirect('/super-admin/users');
    }

    public function toggleStatus(Request $request): void
    {
        $id = (int)$request->param('id');
        $user = User::find($id);

        if (!$user) {
            Session::flash('error', 'المستخدم غير موجود.');
            $this->redirect('/super-admin/users');
        }

        // Prevent disabling self
        if ($user['id'] == auth_id()) {
            Session::flash('error', 'لا يمكنك تعطيل حسابك الحالي.');
            $this->redirect('/super-admin/users');
        }

        $newStatus = $user['is_active'] ? 0 : 1;
        User::update($id, ['is_active' => $newStatus]);

        $msg = $newStatus ? 'تم تفعيل الحساب بنجاح.' : 'تم تعطيل الحساب بنجاح.';
        Session::flash('success', $msg);
        $this->redirect('/super-admin/users');
    }
}
