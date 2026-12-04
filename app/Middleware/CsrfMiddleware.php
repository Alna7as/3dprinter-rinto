<?php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

class CsrfMiddleware
{
    public function handle(Request $request): ?Response
    {
        $method = $request->method();
        if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
            $token = $request->input('_csrf_token') 
                  ?? $request->input('csrf_token') 
                  ?? $request->header('X-CSRF-TOKEN') 
                  ?? $request->header('X-Csrf-Token');

            if (!Session::validateCsrf($token)) {
                if ($request->isAjax() || str_contains($request->header('Accept') ?? '', 'application/json')) {
                    Response::json(['success' => false, 'message' => 'انتهت صلاحية الجلسة أو رمز الحماية غير صالح (CSRF Error). يرجى تحديث الصفحة.'], 419);
                } else {
                    Session::flash('error', 'انتهت صلاحية الجلسة أو رمز الحماية غير صالح. يرجى إعادة المحاولة.');
                    back();
                }
                return new Response();
            }
        }
        return null;
    }
}
