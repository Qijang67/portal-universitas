<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('public.news.index', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'news',
            'news' => PortalSampleData::news(),
        ]);
    }

    public function show(string $slug): View
    {
        $item = PortalSampleData::findNews($slug);

        if ($item === null) {
            abort(404);
        }

        return view('public.news.show', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'news',
            'item' => $item,
            'relatedNews' => array_values(array_filter(
                PortalSampleData::news(),
                fn (array $news): bool => $news['slug'] !== $slug
            )),
        ]);
    }
}
