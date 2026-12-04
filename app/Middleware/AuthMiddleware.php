<?php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

class AuthMiddleware
{
    public function handle(Request $request): ?Response
    {
        if (!auth_check()) {
            Session::flash('error', 'يجب عليك تسجيل الدخول أولاً للوصول إلى هذه الصفحة.');
            Session::set('intended_url', $request->path());
            Response::redirect('/login');
            return new Response();
        }
        return null;
    }
}
