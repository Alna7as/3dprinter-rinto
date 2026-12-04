<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Session;
use App\Models\Setting;

class SettingsController extends BaseController
{
    public function index(): string
    {
        $settings = Setting::getAllGrouped();

        return $this->render('super-admin.settings.index', [
            'title' => 'إعدادات النظام والتسعير | Printova Super Admin',
            'settings' => $settings,
        ], 'layouts/admin');
    }

    public function update(Request $request): void
    {
        $all = $request->all();
        unset($all['_csrf_token'], $all['_method']);

        foreach ($all as $key => $val) {
            $group = 'general';
            if (str_contains($key, 'rate') || str_contains($key, 'fee') || str_contains($key, 'margin') || str_contains($key, 'price') || str_contains($key, 'speed')) {
                $group = 'pricing';
            } elseif (str_contains($key, 'contact') || str_contains($key, 'phone') || str_contains($key, 'email') || str_contains($key, 'address') || str_contains($key, 'whatsapp')) {
                $group = 'contact';
            } elseif (str_contains($key, 'about') || str_contains($key, 'tagline')) {
                $group = 'website';
            }

            Setting::setVal($key, $val, $group);
        }

        Session::flash('success', 'تم حفظ وتحديث إعدادات النظام بنجاح.');
        $this->redirect('/super-admin/settings');
    }
}
