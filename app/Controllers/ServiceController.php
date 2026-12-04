<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Session;
use App\Models\Service;
use App\Models\Setting;

class ServiceController extends BaseController
{
    public function index(): string
    {
        $services = Service::getActive();
        return $this->render('public.services', [
            'title' => 'خدمات الطباعة والتصنيع الرقمي | Printova',
            'services' => $services,
        ]);
    }

    public function about(): string
    {
        return $this->render('public.about', [
            'title' => 'عن منصة Printova | رؤيتنا وإمكانياتنا',
            'aboutText' => Setting::getVal('site_about', ''),
        ]);
    }

    public function contact(): string
    {
        return $this->render('public.contact', [
            'title' => 'تواصل معنا | Printova',
            'phone' => Setting::getVal('contact_phone'),
            'email' => Setting::getVal('contact_email'),
            'address' => Setting::getVal('contact_address'),
            'whatsapp' => Setting::getVal('contact_whatsapp'),
        ]);
    }

    public function handleContact(Request $request): void
    {
        $validated = $this->validate($request, [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        // In production, send notification email or save to DB
        Session::flash('success', 'شكراً لتواصلك معنا يا ' . htmlspecialchars($validated['name']) . '! تم استلام رسالتك وسنقوم بالرد عليك في أقرب وقت.');
        $this->redirect('/contact');
    }
}
