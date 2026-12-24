<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReligiousEvent;
use App\Support\PortalSampleData;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => ReligiousEvent::count(),
            'published' => ReligiousEvent::published()->count(),
            'draft' => ReligiousEvent::where('status', ReligiousEvent::STATUS_DRAFT)->count(),
            'upcoming' => ReligiousEvent::published()
                ->whereDate('event_date', '>=', Carbon::today())
                ->count(),
        ];

        return view('admin.dashboard', [
            'site' => PortalSampleData::siteInfo(),
            'stats' => $stats,
            'recentEvents' => ReligiousEvent::orderByDesc('updated_at')->take(5)->get(),
        ]);
    }
}
