<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\booking;
use App\Models\car_image;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\cars;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function Dashboard()
    {
        $staff = User::all()->count();
        $cars = cars::select('id','regNo')->where('bookFlag', '!=', 2)->where('status', '=', 1)->count();
        $soldCarQty = booking::all()->count();
        $currentSoldCarQty = booking::whereMonth('bookDate',date('m'))->count();
        $agent = Agent::orderBy('id', 'desc')->take(5)->get();
        $latestCar = cars::orderBy('id', 'desc')->take(4)->get();
        $image = car_image::where('main_image', 1)->get();
        $lastMonthCar = DB::table('cars');
        $lastMonthCar = $lastMonthCar->where('created_at', '<=', Carbon::now()->subDays(30)->toDateString());
        $lastMonthCar = $lastMonthCar->where('bookFlag', '=', 1)->get();
        $totSoldAmt = booking::sum('amountPaid');
        return view('admin.dashboard', compact('staff', 'cars', 'agent', 'latestCar', 'image', 'lastMonthCar', 'totSoldAmt', 'soldCarQty', 'currentSoldCarQty'));
    }
}
