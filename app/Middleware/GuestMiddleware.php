<?php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;

class GuestMiddleware
{
    public function handle(Request $request): ?Response
    {
        if (auth_check()) {
            $role = auth()['role'] ?? 'CUSTOMER';
            if ($role === 'SUPER_ADMIN') {
                Response::redirect('/super-admin/dashboard');
            } elseif ($role === 'ADMIN') {
                Response::redirect('/admin/dashboard');
            } else {
                Response::redirect('/customer/dashboard');
            }
            return new Response();
        }
        return null;
    }
}
