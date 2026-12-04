<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Session;
use App\Services\AuthService;

class AuthController extends BaseController
{
    public function showLogin(): string
    {
        return $this->render('public.auth.login', ['title' => 'تسجيل الدخول | Printova'], 'layouts/auth');
    }

    public function login(Request $request): void
    {
        $email = $request->input('email');
        $password = $request->input('password');

        if (empty($email) || empty($password)) {
            Session::flash('error', 'يرجى إدخال البريد الإلكتروني وكلمة المرور.');
            Session::flash('_old_inputs', ['email' => $email]);
            back();
        }

        $result = AuthService::attempt($email, $password);
        if (!$result['success']) {
            Session::flash('error', $result['message']);
            Session::flash('_old_inputs', ['email' => $email]);
            back();
        }

        $user = $result['user'];
        Session::flash('success', "أهلاً بك مجدداً يا {$user['name']}!");

        $intended = Session::get('intended_url');
        Session::remove('intended_url');

        if ($intended) {
            $this->redirect($intended);
        }

        // Role based redirect
        if ($user['role'] === 'SUPER_ADMIN') {
            $this->redirect('/super-admin/dashboard');
        } elseif ($user['role'] === 'ADMIN') {
            $this->redirect('/admin/dashboard');
        } else {
            $this->redirect('/customer/dashboard');
        }
    }

    public function showRegister(): string
    {
        return $this->render('public.auth.register', ['title' => 'إنشاء حساب جديد | Printova'], 'layouts/auth');
    }

    public function register(Request $request): void
    {
        $validated = $this->validate($request, [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|max:150',
            'password' => 'required|min:6|max:100',
            'phone' => 'max:30',
        ]);

        $result = AuthService::register($validated);
        if (!$result['success']) {
            Session::flash('error', $result['message']);
            back();
        }

        Session::flash('success', 'تم إنشاء حسابك بنجاح! مرحباً بك في Printova.');
        $this->redirect('/customer/dashboard');
    }

    public function logout(): void
    {
        AuthService::logout();
        Session::flash('success', 'تم تسجيل الخروج بنجاح.');
        $this->redirect('/login');
    }
}
