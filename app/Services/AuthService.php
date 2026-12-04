<?php

namespace App\Services;

use App\Models\User;
use App\Core\Session;

class AuthService
{
    public static function attempt(string $email, string $password): array
    {
        $user = User::findByEmail($email);
        if (!$user) {
            return ['success' => false, 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'];
        }

        if (empty($user['is_active'])) {
            return ['success' => false, 'message' => 'تم تعطيل هذا الحساب. يرجى التواصل مع الإدارة.'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'];
        }

        // Login success - regenerate session to prevent fixation
        Session::regenerate();
        
        // Remove password hash before saving to session
        unset($user['password']);
        Session::set('user', $user);

        return ['success' => true, 'user' => $user];
    }

    public static function register(array $data): array
    {
        $email = strtolower(trim($data['email'] ?? ''));
        if (User::findByEmail($email)) {
            return ['success' => false, 'message' => 'هذا البريد الإلكتروني مسجل بالفعل.'];
        }

        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        $userId = User::create([
            'name' => trim($data['name']),
            'email' => $email,
            'phone' => trim($data['phone'] ?? ''),
            'password' => $passwordHash,
            'role' => 'CUSTOMER',
            'is_active' => 1,
        ]);

        $user = User::find($userId);
        unset($user['password']);
        Session::regenerate();
        Session::set('user', $user);

        return ['success' => true, 'user' => $user];
    }

    public static function logout(): void
    {
        Session::destroy();
    }
}
