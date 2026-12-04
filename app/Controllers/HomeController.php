<?php

namespace App\Controllers;

use App\Models\PortfolioItem;
use App\Models\ReadyDesign;
use App\Models\Service;
use App\Models\Material;

class HomeController extends BaseController
{
    public function index(): string
    {
        $featuredPortfolio = PortfolioItem::getFeatured(6);
        $readyDesigns = ReadyDesign::getActive(4);
        $services = Service::getActive();
        $materials = Material::getActive();

        return $this->render('public.home', [
            'title' => 'Printova — منصة الطباعة ثلاثية الأبعاد الاحترافية',
            'featuredPortfolio' => $featuredPortfolio,
            'readyDesigns' => $readyDesigns,
            'services' => $services,
            'materials' => $materials,
        ]);
    }
}
