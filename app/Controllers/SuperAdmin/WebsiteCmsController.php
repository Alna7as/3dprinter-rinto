<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Session;
use App\Models\PortfolioItem;
use App\Models\ReadyDesign;
use App\Models\Service;
use App\Services\FileUploadService;

class WebsiteCmsController extends BaseController
{
    // Portfolio
    public function portfolioIndex(): string
    {
        $items = PortfolioItem::all('sort_order ASC, id DESC');
        return $this->render('super-admin.cms.portfolio', [
            'title' => 'إدارة معرض الأعمال (Portfolio) | Printova',
            'items' => $items,
        ], 'layouts/admin');
    }

    public function portfolioStore(Request $request): void
    {
        $validated = $this->validate($request, [
            'title' => 'required|min:3',
            'category' => 'required',
        ]);

        $imageUrl = $request->input('image_url', '');
        if ($request->hasFile('image_file')) {
            $up = FileUploadService::uploadImage($request->file('image_file'));
            if ($up['success']) {
                $imageUrl = $up['url'];
            }
        }

        if (empty($imageUrl)) {
            $imageUrl = 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80';
        }

        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($validated['title'])) . '-' . time();

        PortfolioItem::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'description' => $request->input('description', ''),
            'material_used' => $request->input('material_used', 'PLA'),
            'print_time' => $request->input('print_time', ''),
            'dimensions' => $request->input('dimensions', ''),
            'image_url' => $imageUrl,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
            'is_published' => 1,
            'sort_order' => (int)$request->input('sort_order', 0),
        ]);

        Session::flash('success', 'تمت إضافة المشروع إلى المعرض بنجاح.');
        $this->redirect('/super-admin/cms/portfolio');
    }

    public function portfolioDelete(Request $request): void
    {
        $id = (int)$request->param('id');
        PortfolioItem::delete($id);
        Session::flash('success', 'تم حذف المشروع من المعرض بنجاح.');
        $this->redirect('/super-admin/cms/portfolio');
    }

    // Ready Designs
    public function readyDesignsIndex(): string
    {
        $designs = ReadyDesign::all('sort_order ASC, id DESC');
        return $this->render('super-admin.cms.ready-designs', [
            'title' => 'إدارة التصاميم الجاهزة | Printova',
            'designs' => $designs,
        ], 'layouts/admin');
    }

    public function readyDesignsStore(Request $request): void
    {
        $validated = $this->validate($request, [
            'title' => 'required|min:3',
            'category' => 'required',
            'base_price' => 'required|numeric',
        ]);

        $imageUrl = $request->input('image_url', '');
        if ($request->hasFile('image_file')) {
            $up = FileUploadService::uploadImage($request->file('image_file'));
            if ($up['success']) {
                $imageUrl = $up['url'];
            }
        }

        if (empty($imageUrl)) {
            $imageUrl = 'https://images.unsplash.com/photo-1586775490184-b79f0621891f?auto=format&fit=crop&w=800&q=80';
        }

        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($validated['title'])) . '-' . time();

        ReadyDesign::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'description' => $request->input('description', ''),
            'base_price' => (float)$validated['base_price'],
            'image_url' => $imageUrl,
            'dimensions' => $request->input('dimensions', ''),
            'default_material' => $request->input('default_material', 'PLA'),
            'is_active' => 1,
            'sort_order' => (int)$request->input('sort_order', 0),
        ]);

        Session::flash('success', 'تمت إضافة التصميم الجاهز بنجاح.');
        $this->redirect('/super-admin/cms/ready-designs');
    }

    public function readyDesignsDelete(Request $request): void
    {
        $id = (int)$request->param('id');
        ReadyDesign::delete($id);
        Session::flash('success', 'تم حذف التصميم بنجاح.');
        $this->redirect('/super-admin/cms/ready-designs');
    }

    // Services
    public function servicesIndex(): string
    {
        $services = Service::all('sort_order ASC, id ASC');
        return $this->render('super-admin.cms.services', [
            'title' => 'إدارة خدمات المنصة | Printova',
            'services' => $services,
        ], 'layouts/admin');
    }

    public function servicesStore(Request $request): void
    {
        $validated = $this->validate($request, [
            'title' => 'required|min:3',
            'short_description' => 'required',
        ]);

        Service::create([
            'title' => $validated['title'],
            'icon' => $request->input('icon', 'cube'),
            'short_description' => $validated['short_description'],
            'full_description' => $request->input('full_description', ''),
            'sort_order' => (int)$request->input('sort_order', 0),
            'is_active' => 1,
        ]);

        Session::flash('success', 'تمت إضافة الخدمة بنجاح.');
        $this->redirect('/super-admin/cms/services');
    }

    public function servicesDelete(Request $request): void
    {
        $id = (int)$request->param('id');
        Service::delete($id);
        Session::flash('success', 'تم حذف الخدمة بنجاح.');
        $this->redirect('/super-admin/cms/services');
    }
}
