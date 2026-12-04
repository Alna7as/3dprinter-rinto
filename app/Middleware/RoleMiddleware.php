<?php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

class RoleMiddleware
{
    private string $requiredRole;

    public function __construct(string $requiredRole = '')
    {
        $this->requiredRole = $requiredRole;
    }

    public function handle(Request $request): ?Response
    {
        if (!auth_check()) {
            Session::flash('error', 'يجب عليك تسجيل الدخول أولاً.');
            Response::redirect('/login');
            return new Response();
        }

        $user = auth();
        $userRole = $user['role'] ?? '';

        // Role hierarchy: SUPER_ADMIN has access to SUPER_ADMIN, ADMIN, and CUSTOMER routes
        if ($this->requiredRole === 'SUPER_ADMIN') {
            if ($userRole !== 'SUPER_ADMIN') {
                http_response_code(403);
                echo view('public.403', ['title' => 'غير مصرح لك بالوصول (403)', 'message' => 'عذراً، هذه الصفحة مخصصة لمدير النظام العام فقط.']);
                exit;
            }
        } elseif ($this->requiredRole === 'ADMIN') {
            if (!in_array($userRole, ['SUPER_ADMIN', 'ADMIN'], true)) {
                http_response_code(403);
                echo view('public.403', ['title' => 'غير مصرح لك بالوصول (403)', 'message' => 'عذراً، هذه الصفحة مخصصة لفريق الإدارة فقط.']);
                exit;
            }
        } elseif ($this->requiredRole === 'CUSTOMER') {
            // All logged in users can access customer features if desired or customers only
            if (!in_array($userRole, ['SUPER_ADMIN', 'ADMIN', 'CUSTOMER'], true)) {
                http_response_code(403);
                echo view('public.403', ['title' => 'غير مصرح لك بالوصول (403)', 'message' => 'عذراً، غير مصرح لك بالوصول.']);
                exit;
            }
        }

        return null;
    }
}
