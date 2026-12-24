<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ReligiousEvent;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class AgendaController extends Controller
{
    public function index(): View
    {
        return view('public.agenda.index', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'agenda',
            'events' => ReligiousEvent::publicListing(),
            'categories' => ReligiousEvent::publicCategories(),
        ]);
    }

    public function show(string $slug): View
    {
        $event = ReligiousEvent::published()->where('slug', $slug)->firstOrFail();

        return view('public.agenda.show', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'agenda',
            'event' => $event,
            'otherEvents' => ReligiousEvent::published()
                ->where('slug', '!=', $slug)
                ->orderBy('event_date')
                ->take(2)
                ->get(),
        ]);
    }
}
