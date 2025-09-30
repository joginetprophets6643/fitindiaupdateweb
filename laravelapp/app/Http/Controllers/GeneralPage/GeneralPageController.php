<?php

namespace App\Http\Controllers\GeneralPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GeneralPageController extends Controller
{
    public function fit_india_cycling_drive()
    {
        return view('general_pages.fit_india_cycling_drive');
    }
    public function fit_india_namo_club()
    {
        return view('general_pages.namo_fit_india_cycling_club');
    }
}
