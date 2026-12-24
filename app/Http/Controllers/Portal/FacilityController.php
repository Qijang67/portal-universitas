<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('public.facilities.index', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'facilities',
            'facilities' => PortalSampleData::facilities(),
        ]);
    }
}
