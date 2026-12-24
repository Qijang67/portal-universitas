<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('public.announcements.index', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'announcements',
            'announcements' => PortalSampleData::announcements(),
        ]);
    }
}
