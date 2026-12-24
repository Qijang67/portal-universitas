<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ReligiousEvent;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $events = ReligiousEvent::publicListing();
        $featuredEvent = $events->first(fn (ReligiousEvent $event): bool => $event->display_status === 'upcoming')
            ?? $events->first();

        return view('public.home', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'home',
            'featuredEvent' => $featuredEvent,
            'events' => $events->take(3),
            'news' => array_slice(PortalSampleData::news(), 0, 2),
            'announcements' => PortalSampleData::announcements(),
            'leader' => PortalSampleData::leaderWelcome(),
            'visionMission' => PortalSampleData::visionMission(),
            'programs' => PortalSampleData::programs(),
            'facilities' => PortalSampleData::facilities(),
        ]);
    }
}
