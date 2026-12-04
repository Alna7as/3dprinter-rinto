<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

abstract class BaseController
{
    protected function render(string $view, array $data = [], ?string $layout = 'layouts/public'): string
    {
        return view($view, $data, $layout);
    }

    protected function json(mixed $data, int $status = 200): void
    {
        Response::json($data, $status);
    }

    protected function redirect(string $url, int $status = 302): void
    {
        Response::redirect($url, $status);
    }

    protected function validate(Request $request, array $rules): array
    {
        $errors = [];
        $validated = [];

        foreach ($rules as $field => $ruleString) {
            $value = $request->input($field);
            $ruleList = explode('|', $ruleString);

            foreach ($ruleList as $rule) {
                if ($rule === 'required' && (empty($value) && $value !== '0')) {
                    $errors[$field][] = "حقل {$field} مطلوب.";
                } elseif (str_starts_with($rule, 'min:')) {
                    $min = (int)substr($rule, 4);
                    if (is_string($value) && mb_strlen($value) < $min) {
                        $errors[$field][] = "يجب ألا يقل حقل {$field} عن {$min} أحرف.";
                    }
                } elseif (str_starts_with($rule, 'max:')) {
                    $max = (int)substr($rule, 4);
                    if (is_string($value) && mb_strlen($value) > $max) {
                        $errors[$field][] = "يجب ألا يتجاوز حقل {$field} {$max} أحرف.";
                    }
                } elseif ($rule === 'email' && !empty($value)) {
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $errors[$field][] = "صيغة البريد الإلكتروني غير صحيحة.";
                    }
                } elseif ($rule === 'numeric' && !empty($value)) {
                    if (!is_numeric($value)) {
                        $errors[$field][] = "حقل {$field} يجب أن يكون قيمة رقمية.";
                    }
                }
            }

            if (!isset($errors[$field])) {
                $validated[$field] = is_string($value) ? trim($value) : $value;
            }
        }

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('_old_inputs', $request->all());
            back();
        }

        return $validated;
    }
}
