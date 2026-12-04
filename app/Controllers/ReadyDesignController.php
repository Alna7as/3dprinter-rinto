<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\ReadyDesign;
use App\Models\Material;

class ReadyDesignController extends BaseController
{
    public function index(Request $request): string
    {
        $designs = ReadyDesign::getActive(30);
        return $this->render('public.ready-designs.index', [
            'title' => 'التصاميم الجاهزة للطلب الفوري | Printova',
            'designs' => $designs,
        ]);
    }

    public function show(Request $request): string
    {
        $idOrSlug = $request->param('id');
        $design = is_numeric($idOrSlug) ? ReadyDesign::find((int)$idOrSlug) : ReadyDesign::whereFirst('slug', $idOrSlug);

        if (!$design) {
            $this->redirect('/designs');
        }

        $materials = Material::getActive();

        return $this->render('public.ready-designs.show', [
            'title' => $design['title'] . ' | تصميم جاهز للطباعة',
            'design' => $design,
            'materials' => $materials,
        ]);
    }
}
