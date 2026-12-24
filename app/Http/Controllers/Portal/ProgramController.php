<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Support\PortalSampleData;
use Illuminate\Contracts\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('public.programs.index', [
            'site' => PortalSampleData::siteInfo(),
            'activeNav' => 'programs',
            'programs' => PortalSampleData::programs(),
        ]);
    }
}
