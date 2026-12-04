<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\PortfolioItem;

class PortfolioController extends BaseController
{
    public function index(Request $request): string
    {
        $items = PortfolioItem::getPublished(30);
        return $this->render('public.portfolio.index', [
            'title' => 'معرض الأعمال والمشاريع | Printova',
            'items' => $items,
        ]);
    }

    public function show(Request $request): string
    {
        $idOrSlug = $request->param('id');
        $item = is_numeric($idOrSlug) ? PortfolioItem::find((int)$idOrSlug) : PortfolioItem::whereFirst('slug', $idOrSlug);

        if (!$item) {
            $this->redirect('/portfolio');
        }

        return $this->render('public.portfolio.show', [
            'title' => $item['title'] . ' | معرض أعمال Printova',
            'item' => $item,
        ]);
    }
}
