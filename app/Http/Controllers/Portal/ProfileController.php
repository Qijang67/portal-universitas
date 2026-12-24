<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profile.index', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'profile',
            'leader' => PortalSampleData::leaderWelcome(),
            'visionMission' => PortalSampleData::visionMission(),
        ]);
    }
}
