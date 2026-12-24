<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $events = PortalSampleData::publishedReligiousEvents();

        return view('public.home', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'home',
            'featuredEvent' => collect($events)->first(fn (array $event): bool => PortalSampleData::eventStatus($event) === 'upcoming') ?? ($events[0] ?? null),
            'events' => array_slice($events, 0, 3),
            'news' => array_slice(PortalSampleData::news(), 0, 2),
            'announcements' => PortalSampleData::announcements(),
            'leader' => PortalSampleData::leaderWelcome(),
            'visionMission' => PortalSampleData::visionMission(),
            'programs' => PortalSampleData::programs(),
            'facilities' => PortalSampleData::facilities(),
        ]);
    }
}
