<?php

namespace App\Http\Controllers\workshop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WorkshopdashboardController extends Controller
{
    public function dashboard()
    {
        return view('workshop.dashboard');
    }
}
