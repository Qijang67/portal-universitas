<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class AgendaController extends Controller
{
    public function index(): View
    {
        return view('public.agenda.index', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'agenda',
            'events' => PortalSampleData::publishedReligiousEvents(),
            'categories' => PortalSampleData::eventCategories(),
        ]);
    }

    public function show(string $slug): View
    {
        $event = PortalSampleData::findPublishedEvent($slug);

        if ($event === null) {
            abort(404);
        }

        return view('public.agenda.show', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'agenda',
            'event' => $event,
            'otherEvents' => array_values(array_filter(
                PortalSampleData::publishedReligiousEvents(),
                fn (array $item): bool => $item['slug'] !== $slug
            )),
        ]);
    }
}
